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
        $companyID = $this->session->get('user_id');
        $get_current_datetime = date("Y-m-d h:i:s");
        $ownerModel = new OwnerModel();
        if ($data->photo == null) {
            $image = '';
        } else {
            $image = $data->photo;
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

                    $unitData = $unitModel->where('id', $unit->unitId)->where('floor_id', $unit->floorId)->where('building_id', $unit->biuldingId)->where('company_id', $companyID)->first();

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