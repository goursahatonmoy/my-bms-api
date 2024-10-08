<?php
namespace App\Controllers;
use App\Models\LoginModel;
use CodeIgniter\Controller;
use \Firebase\JWT\JWT;
use CodeIgniter\API\ResponseTrait;

class Logout extends BaseController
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
    public function index($userId)
    {
        http_response_code(200);
        $resData = [
            'error' => false,
            'msg' => "Log-out successfully!!",
            'user_id' => $userId,
            'status' => http_response_code(200)
        ];
        $this->session->destroy();
        return $this->response->setJSON($resData);

    }




}