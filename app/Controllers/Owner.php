<?php
namespace App\Controllers;
use App\Models\OwnerModel;
use App\Models\UnitModel;
use CodeIgniter\Controller;
use \Firebase\JWT\JWT;
use CodeIgniter\API\ResponseTrait;

class Owner extends BaseController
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
    public function addOwner()
    {

        $data = $this->request->getJSON();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');
        $get_current_datetime = date("Y-m-d h:i:s");
        $ownerModel = new OwnerModel();
        if ($data->photo == null) {
            $image = '';
        } else {
            $img = file_get_contents($data->photo);
            // Encode the image string data into base64
            $imgEncode = base64_encode($img);
            $image = $imgEncode;
        }

        $datas = [
            'owner_name' => $data->ownerName,
            'email' => $data->email,
            'password' => $data->password,
            'contact_no' => $data->contactNo,
            'present_address' => $data->presentAddress,
            'permanent_address' => $data->permanantAddress,
            'photo' => $image,
            'company_id' => $companyID
        ];

        $saveOwner = $ownerModel->save($datas);

        if ($saveOwner) {
            $insertedId = $ownerModel->getInsertID();
            $ownerUnits = $data->ownerUnit;
            for ($i = 0; sizeof($ownerUnits) >= $i; $i++) {
                $unitModel = new UnitModel();

                foreach ($ownerUnits as $unit) {

                    $unitData = $unitModel->where('id', $unit->unitId)->where('floor_id', $unit->floorId)->where('building_id', $buildingId)->where('company_id', $companyID)->first();

                    // var_dump($unitModel->getLastQuery());
                    // die();

                    $data = [
                        'owner_id' => $insertedId,
                        'updated_at' => $get_current_datetime

                    ];
                    $unitModel->update($unitData['id'], $data);

                }
            }
            $response =
                [
                    'message' => 'Owner Added Succesfully Done',
                    'status' => 201,
                    'unitData' => [
                        $data
                    ],
                    'Owner' => [
                        $datas
                    ]
                ];
        } else {
            $response =
                [
                    'error' => true,
                    'message' => 'Faild!!',
                    'status' => 500
                ];
        }
        return $this->response->setJSON($response);


    }




}