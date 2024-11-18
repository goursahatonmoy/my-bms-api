<?php
namespace App\Controllers;
use App\Models\BuildingModel;
use App\Models\LoginModel;
use CodeIgniter\Controller;
use \Firebase\JWT\JWT;
use CodeIgniter\API\ResponseTrait;

class Login extends BaseController
{
    use ResponseTrait;
    // public function __construct()
    // {
    //     header("Access-Control-Allow-Origin: *");
    //     header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
    //     header("Access-Control-Allow-Headers: Access-Control-Allow-Headers:X-API-KEY, Origin, X-Requested-With, Content-Type, Accept, Access-Control-Request-Method");
    //     header("Access-Control-Allow-Credentials: true");
    //     header('Content-type: application/json');
    // }

    //User login
    public function index()
    {

        // $data = file_get_contents('php://input'); //outputs nothing
        // echo $id = $this->input->post('productDetails');
        // $datad = json_encode($data);
        // $data = json_decode($data);
       // var_dump($data);
       // die();
        $data = $this->request->getJSON(); 
        $email = $data->email;
        $userPass = $data->user_pass;
        $loginModel = new LoginModel();
        $buildingModel = new BuildingModel();
        $session = service('session');
        // $data = $loginModel->findAll();
        $userInfo = $loginModel->where('email', $email)->where('user_pass', md5($userPass))->first();

        if (isset($userInfo)) {
            $buildingInfo = $buildingModel->getBuildingByCompany($userInfo['user_id']);
            $allBuildingInfo = $buildingModel->where('company_id', $userInfo['user_id'])->findAll();


            $key = getenv('JWT_SECRET');
            $iat = time(); // current timestamp value
            $exp = $iat + 3600000;

            $payload = array(
                "iss" => "Issuer of the JWT",
                "aud" => "Audience that the JWT",
                "sub" => "Subject of the JWT",
                "iat" => $iat, //Time the JWT issued at
                "exp" => $exp, // Expiration time of token
            );

            $token = JWT::encode($payload, $key, 'HS256');
            if (isset($buildingInfo)) {

                $response =
                    [
                        'message' => 'Login Succesful',
                        'status' => '200',
                        'token' => $token,
                        // 'userInfo' => [
                        //     $userInfo
                        // ],
                        // 'buildingInfo' => [
                        //     $buildingInfo
                        // ],
                        // 'allBuildingInfo' => [
                        //     $allBuildingInfo
                        // ]
                    ];

                $session->set($userInfo);
                $session->set($buildingInfo);

            } else {
                $response =
                    [
                        'message' => 'Login Succesful!! Please create a Building',
                        'status' => '201',
                        'token' => $token,
                        // 'userInfo' => [
                        //     $userInfo
                        // ]
                    ];
                $this->session->set($userInfo);

            }
            return $this->response->setJSON($response);

        } else if ((isset($userInfo)) == false) {
            http_response_code(401);
            $resData = [
                'error' => true,
                'msg' => "Username or Password wrong!!",
                'status' => http_response_code(401)
            ];

            return $this->response->setJSON($resData);
            // http_response_code(401); 
        }

        // return $data;
        // return $user_name;
    }

    //user login information using session
    public function userInfo()
    {
        $loginModel = new LoginModel();
        $session = service('session');
        $userId = $session->get('user_id');
        $userInfo = $loginModel->where('user_id', $userId)->first();
        $resData = [
            'error' => false,
            'msg' => "Login user details!!",
            'status' => http_response_code(200),
            'data' => [
                $userInfo
            ]
        ];
        return $this->response->setJSON($resData);

    }
    //user building information using session
    public function buildingInfo()
    {
        $buildingModel = new BuildingModel();
        $session = service('session');
        $companyID = $session->get('user_id');
        $allBuildingInfo = $buildingModel->where('company_id', $companyID)->findAll();
        $resData = [
            'error' => false,
            'msg' => "Login user building informaration!!",
            'status' => http_response_code(200),
            'data' => [
                $allBuildingInfo
            ]
        ];
        return $this->response->setJSON($resData);

    }

    //--------------------------------------------------------------------

}
