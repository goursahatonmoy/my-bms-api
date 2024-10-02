<?php
namespace App\Controllers;
use CodeIgniter\Controller;
use \Firebase\JWT\JWT;
use CodeIgniter\API\ResponseTrait;
header('Access-Control-Allow-Origin: *');

class Owner extends BaseController
{
    use ResponseTrait;
    public function addOwner()
    {
        http_response_code(200);
        $resData = [
            'error' => false,
            'msg' => "Log-out successfully!!",
            // 'user_id' => $userId,
            'status' => http_response_code(200)
        ];
        return $this->response->setJSON($resData);

    }




}