<?php
namespace App\Controllers;
use App\Models\LoginModel;
use CodeIgniter\Controller;
use \Firebase\JWT\JWT;
use CodeIgniter\API\ResponseTrait;
header('Access-Control-Allow-Origin: *');

class Logout extends BaseController
{
    use ResponseTrait;
    public function index($userId){
            http_response_code(200);
            $resData = [
                'error' => false,
                'msg' => "Log-out successfully!!",
                'user_id' => $userId,
                'status' => http_response_code(200)
            ];
            return $this->response->setJSON($resData);

    }



    
}