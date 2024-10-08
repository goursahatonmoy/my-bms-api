<?php
namespace App\Controllers;
use App\Models\BuildingEmployeeModel;
use CodeIgniter\Controller;
use \Firebase\JWT\JWT;
use CodeIgniter\API\ResponseTrait;

class BuildingEmployee extends BaseController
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
    public function addEmployee()
    {
        $data = $this->request->getJSON();

        $data = [
            
        ];
        

    }




}