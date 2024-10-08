<?php
namespace App\Controllers;
use CodeIgniter\Controller;
use \Firebase\JWT\JWT;
use App\Models\FloorModel;
use CodeIgniter\API\ResponseTrait;

class Floor extends BaseController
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
    public function createFloor()
    {
        $data = file_get_contents('php://input');
        $data = json_decode($data);
        $floorNo = $data->floor_no;

        $floorModel = new FloorModel();

        $data = [
            'floor_no' => $floorNo
        ];

        $saveData = $floorModel->save($data);
        if ($saveData) {
            $response =
                [
                    'message' => 'Floor Created Succesful',
                    'floor_no' => $floorNo,
                    'status' => 201
                ];

        } else {
            $response =
                [
                    'message' => 'Faild!!',
                    'floor_no' => $floorNo,
                    'status' => 500
                ];
        }

        return $this->response->setJSON($response);
    }


}




