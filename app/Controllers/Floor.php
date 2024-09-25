<?php
namespace App\Controllers;
use CodeIgniter\Controller;
use \Firebase\JWT\JWT;
use App\Models\FloorModel;
use CodeIgniter\API\ResponseTrait;
header('Access-Control-Allow-Origin: *');

class Floor extends BaseController
{
    use ResponseTrait;
    public function createFloor()
    {
        $data = file_get_contents('php://input');
        $data = json_decode($data);
        $floorNo = $data->floor_no;

        $floorModel = new FloorModel();

        $data=[
            'floor_no'=>$floorNo
        ];
        
         $saveData = $floorModel->save($data);
         if($saveData){
            $response =
                [
                    'message' => 'Floor Created Succesful',
                    'floor_no' => $floorNo,
                    'status' =>201
                ];

         }else{
            $response =
                [
                    'message' => 'Faild!!',
                    'floor_no' => $floorNo,
                    'status' =>202
                ];
         }
        
        return $this->response->setJSON($response);
        }


    }




