<?php
namespace App\Controllers;
use App\Models\LoginModel;
use CodeIgniter\Controller;
use \Firebase\JWT\JWT;
use CodeIgniter\API\ResponseTrait;
class Users extends BaseController
{
    // public function __construct()
    // {
    //     header("Access-Control-Allow-Origin: *");
    //     header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
    //     header("Access-Control-Allow-Headers: Content-Type, Content-Length, Accept-Encoding");
    //     header("Access-Control-Allow-Credentials: true");
    //     header('Content-type: application/json,,text/*;q=0.99');
    // } 
    // use ResponseTrait;
    public function index($companyId=15)
    {
        $users = new LoginModel();
        // $companyId = 1;
        $userList = $users->where('company_id', 1)->findAll();

        if (isset($userList)) {
            return $this->response->setJSON($userList);
        } else {
            http_response_code(400);
            $resData = [
                'error' => true,
                'msg' => "Wrong user token!!",
                'status' => http_response_code(400)
            ];

            return $this->response->setJSON($resData);
        }


    }




}