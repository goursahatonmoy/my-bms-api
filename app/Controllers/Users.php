<?php
namespace App\Controllers;
use App\Models\LoginModel;
use CodeIgniter\Controller;
use \Firebase\JWT\JWT;
use CodeIgniter\API\ResponseTrait;
class Users extends BaseController
{
   
    use ResponseTrait;
    public function __construct()
    {
        header('Access-Control-Allow-Origin: http://localhost/Test_api/');
        header("Access-Control-Allow-Headers:X-API-KEY, Origin, X-Requested-With, Content-Type, Accept, Access-Control-Request-Method");
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
        header('Content-type: application/json,,text/*;q=0.99');
        header('Access-Control-Allow-Credentials: true');
        $method = $_SERVER['REQUEST_METHOD'];
        if($method == "OPTIONS") {
        die();
        }
    } 
    public function index()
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