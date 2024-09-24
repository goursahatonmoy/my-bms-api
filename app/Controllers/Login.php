<?php
namespace App\Controllers;
use App\Models\LoginModel;
use CodeIgniter\Controller;

class Login extends BaseController
{
    public function index()
    {

        $data = file_get_contents('php://input'); //outputs nothing
        // echo $id = $this->input->post('productDetails');
        // $datad = json_encode($data);
        $data = json_decode($data);
        $userName =  $data->user_name;
        $userPass = $data->user_pass;

        // $user_name= $this->request->getPost($username);
        // $user_pass= $this->request->getPost($userpass);
        $loginModel = new LoginModel();
        // $data = $loginModel->findAll();
        $userInfo = $loginModel->where('user_name', $userName)->where('user_pass',md5($userPass))->first();

        // print_r($userInfo);
        if(isset($userInfo)){
            return $this->response->setJSON($userInfo);
        }else if((isset($userInfo)) == false){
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
