<?php
namespace App\Controllers;
use CodeIgniter\Controller;
use \Firebase\JWT\JWT;
use App\Models\LoginModel;
use App\Models\NumberVerificationModel;
use App\Models\AppOptionModel;
use CodeIgniter\API\ResponseTrait;

class Registration extends BaseController
{
    public function __construct()
    {
        header("Access-Control-Allow-Origin: http://localhost:5173");
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Content-Length, Accept-Encoding");
        header("Access-Control-Allow-Credentials: true");
        header('Content-type: application/json');
    }
    use ResponseTrait;
    // ******Number verification Api*******
    public function numberVerification()
    {
        // $data = file_get_contents('php://input');
        $data = $this->request->getJson();
        $number = $data->number;
        $captchaToken = $data->captchaToken;
        $get_current_datetime = date("Y-m-d h:i:s");
        $companyID = $this->session->get('user_id');

        $numberModel = new NumberVerificationModel();
        $loginModel = new LoginModel();
        $optionModel = new AppOptionModel();

        $numberInfo = $numberModel->where('msisdn', $number)->first();
        $userInfoByNumb = $loginModel->where('registration_number', $number)->first();



        if (isset($numberInfo)) {
            if (isset($userInfoByNumb) && isset($sendOTP)) {
                $response =
                    [
                        'error' => true,
                        'message' => 'Already used this number!!',
                        'status' => 200
                    ];
            } else {
                $otp = $numberModel->generate_otp();
                $appOption = $optionModel->orWhere('app_key', 'sms_api_url')->orWhere('app_key', 'sms_api_key')->orWhere('app_key', 'sms_api_sender')->orWhere('app_key', 'sms_company_name')->findAll();
                $sendOTP = $numberModel->send_otp($otp, $number, $appOption);
                $data = [
                    'captchaToken' => $captchaToken,
                    'otp' => $otp,
                    'updated_at' => $get_current_datetime
                ];

                $updateData = $numberModel->update($numberInfo['id'], $data);
                $response =
                    [
                        'message' => 'OTP Send Sucessfully!!',
                        'expiry_time' => 'Expired in 5 minutes!!',
                        'status' => 200,
                        'data' => [
                            $data
                        ]
                    ];
            }

        } else {

            $otp = $numberModel->generate_otp();
            $appOption = $optionModel->orWhere('app_key', 'sms_api_url')->orWhere('app_key', 'sms_api_key')->orWhere('app_key', 'sms_api_sender')->orWhere('app_key', 'sms_company_name')->findAll();
            $sendOTP = $numberModel->send_otp($otp, $number, $appOption);
            $data = [
                'msisdn' => $number,
                'captchaToken' => $captchaToken,
                'otp' => $otp
            ];
            $saveData = $numberModel->save($data);
            if ($saveData == 1 && isset($sendOTP)) {
                $response =
                    [
                        'message' => 'OTP Send Sucessfully!!',
                        'expiry_time' => 'Expired in 5 minutes!!',
                        'status' => 200,
                        'data' => [
                            $data
                        ]
                    ];

            } else {
                $response =
                    [
                        'error' => true,
                        'message' => 'Faild!!',
                        'status' => 500
                    ];
            }

        }
        return $this->response->setJSON($response);


    }

    // ******Registration Api********
    public function newRegistration()
    {
        $data = $this->request->getJson();
        $firstName = $data->firstName;
        $lastName = $data->lastName;
        $email = $data->email;
        $password = $data->password;
        $confirmPassword = $data->confirmPassword;
        // $companyId = $data->companyId;
        $otp = $data->otp;
        $registrationNumber = $data->registrationNumber;
        $isAcceptTerms = $data->isAcceptTerms;

        $get_current_datetime = date("Y-m-d h:i:s");

        $str_time_currrnt_date = date("i:s", strtotime($get_current_datetime));
        $str_time_currrnt_date = preg_replace("/^([\d]{1,2})\:([\d]{2})$/", "00:$1:$2", $str_time_currrnt_date);
        sscanf($str_time_currrnt_date, "%d:%d:%d", $hours, $minutes, $seconds);
        $get_current_minutes = $minutes * 60 + $seconds;



        $loginModel = new LoginModel();
        $numberModel = new NumberVerificationModel();

        $numberVrification = $numberModel->where('msisdn', $registrationNumber)->where('otp', $otp)->first();

        $userInfo = $loginModel->where('registration_number', $registrationNumber)->first();

        $str_time_update_at = date("i:s", strtotime($numberVrification['updated_at']));
        $str_time_update_at = preg_replace("/^([\d]{1,2})\:([\d]{2})$/", "00:$1:$2", $str_time_update_at);
        sscanf($str_time_update_at, "%d:%d:%d", $hours, $minutes, $seconds);
        $check_otp_insert_minutes = $minutes * 60 + $seconds;

        $total_otp_send_duration = $get_current_minutes - $check_otp_insert_minutes;

        if (isset($userInfo)) {
            $response =
                [
                    'error' => true,
                    'message' => 'Duplicate mobile number',
                    'status' => 500
                ];
        } else if (isset($numberVrification)) {

            if ($total_otp_send_duration < 300) {
                $data = [
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'email' => $email,
                    'user_pass' => md5($password),
                    'confirm_password' => md5($confirmPassword),
                    // 'company_id' => $companyId,
                    'otp' => $otp,
                    'registration_number' => $registrationNumber,
                    'is_accept_terms' => $isAcceptTerms


                ];
                $saveData = $loginModel->save($data);
                if ($saveData == 1) {
                    $response =
                        [
                            'message' => 'Registration Successfully Done',
                            'status' => 201,
                            'data' => [
                                $data
                            ]
                        ];

                } else {
                    $response =
                        [
                            'error' => true,
                            'message' => 'Faild!!',
                            'status' => 500
                        ];
                }
            } else {
                $response =
                    [
                        'error' => true,
                        'message' => 'OTP Expired!!',
                        'status' => 500
                    ];

            }
        } else {
            $response =
                [
                    'error' => true,
                    'message' => 'Number or OTP Wrong!!',
                    'status' => 500
                ];
        }

        return $this->response->setJSON($response);
    }


}




