<?php
namespace App\Controllers;
use CodeIgniter\Controller;
use \Firebase\JWT\JWT;
use App\Models\LoginModel;
use CodeIgniter\API\ResponseTrait;
header('Access-Control-Allow-Origin: *');

class Registration extends BaseController
{
    use ResponseTrait;
    public function newRegistration()
    {
        $data = file_get_contents('php://input');
        $data = json_decode($data);
        $firstName = $data->firstName;
        $lastName = $data->lastName;
        $email = $data->email;
        $password = $data->password;
        $confirmPassword = $data->confirmPassword;
        $companyId = $data->companyId;
        $otp = $data->otp;
        $registrationNumber = $data->registrationNumber;
        $isAcceptTerms = $data->isAcceptTerms;

        $loginModel = new LoginModel();
        $userInfo = $loginModel->where('registration_number', $registrationNumber)->first();

        if (isset($userInfo)) {
            $response =
                [
                    'message' => 'Duplicate mobile number',
                    'status' => 500,
                    'data' => [
                        $data
                    ]
                ];
        } else {


            $data = [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $email,
                'user_pass' => md5($password),
                'confirm_password' => md5($confirmPassword),
                'company_id' => $companyId,
                'otp' => $otp,
                'registration_number' => $registrationNumber,
                'is_accept_terms' => $isAcceptTerms


            ];
            $saveData = $loginModel->save($data);
            if ($saveData == 1) {
                $response =
                    [
                        'message' => 'Registration Succesfully Done',
                        'status' => 201,
                        'data' => [
                            $data
                        ]
                    ];

            } else {
                $response =
                    [
                        'message' => 'Faild!!',
                        'status' => 500,
                        'data' => [
                            $data
                        ]
                    ];
            }
        }

        return $this->response->setJSON($response);
    }


}




