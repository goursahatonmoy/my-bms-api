<?php
namespace App\Controllers;
use App\Models\LoginModel;
use CodeIgniter\Controller;
use \Firebase\JWT\JWT;
use CodeIgniter\API\ResponseTrait;
header('Access-Control-Allow-Origin: *');

class Login extends BaseController
{
    use ResponseTrait;
    public function index()
    {

        $data = file_get_contents('php://input'); //outputs nothing
        // echo $id = $this->input->post('productDetails');
        // $datad = json_encode($data);
        $data = json_decode($data);
        $userName = $data->user_name;
        $userPass = $data->user_pass;

        // $user_name= $this->request->getPost($username);
        // $user_pass= $this->request->getPost($userpass);
        $loginModel = new LoginModel();
        // $data = $loginModel->findAll();
        $userInfo = $loginModel->where('user_name', $userName)->where('user_pass', md5($userPass))->first();

        // print_r($userInfo);
        if (isset($userInfo)) {

            $key = getenv('JWT_SECRET');
            $iat = time(); // current timestamp value
            $exp = $iat + 3600;

            $payload = array(
                "iss" => "Issuer of the JWT",
                "aud" => "Audience that the JWT",
                "sub" => "Subject of the JWT",
                "iat" => $iat, //Time the JWT issued at
                "exp" => $exp, // Expiration time of token
            );

            $token = JWT::encode($payload, $key, 'HS256');

            $response =
                [
                    'message' => 'Login Succesful',
                    'token' => $token,
                    'data' => [
                        $userInfo
                    ]
                ];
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

    //--------------------------------------------------------------------

}
