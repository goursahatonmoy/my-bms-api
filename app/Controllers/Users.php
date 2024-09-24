<?php
namespace App\Controllers;
use App\Models\LoginModel;
use CodeIgniter\Controller;
use \Firebase\JWT\JWT;
use CodeIgniter\API\ResponseTrait;
header('Access-Control-Allow-Origin: *');

class Users extends BaseController
{
    use ResponseTrait;
    public function index($companyId)
    {
        $users = new LoginModel();
        // $companyId = 1;
        $userList = $users->where('company_id', $companyId)->findAll();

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