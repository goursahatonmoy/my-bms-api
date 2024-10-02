<?php
namespace App\Controllers;
use CodeIgniter\Controller;
use \Firebase\JWT\JWT;
use App\Models\BuildingModel;
use App\Models\UnitModel;
use App\Models\FloorModel;
use CodeIgniter\API\ResponseTrait;


class Building extends BaseController
{
    public function __construct()
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Content-Length, Accept-Encoding");
        header('Content-type: application/json');
    }
    use ResponseTrait;
    //Create Building
    public function createBuilding()
    {
        $data = file_get_contents('php://input');
        $data = json_decode($data);
        $name = $data->name;
        $email = $data->email;
        $contactNo = $data->contactNo;
        $securityGuardMobileNo = $data->securityGuardMobileNo;
        $secretaryMobileNo = $data->secretaryMobileNo;
        $moderatorMobileNo = $data->moderatorMobileNo;
        $buildingConstructionYear = $data->buildingConstructionYear;
        $address = $data->address;
        $companyName = $data->companyName;
        $companyPhoneNo = $data->companyPhoneNo;
        $companyAddress = $data->companyAddress;
        if ($data->photo == null) {
            $photo = '';
        } else {
            $photo = $data->photo;
        }
        $buildingRules = $data->buildingRules;
        $status = $data->status;
        $companyID = $this->session->get('company_id');

        $buildingModel = new BuildingModel();

        $data = [
            'name' => $name,
            'email' => $email,
            'contact_no' => $contactNo,
            'security_mobile' => $securityGuardMobileNo,
            'secretary_mobile' => $secretaryMobileNo,
            'moderator_mobile' => $moderatorMobileNo,
            'construction_year' => $buildingConstructionYear,
            'address' => $address,
            'company_name' => $companyName,
            'company_mobile' => $companyPhoneNo,
            'company_address' => $companyAddress,
            'photo' => $photo,
            'building_rules' => $buildingRules,
            'status' => $status,
            'company_id' => $companyID

        ];

        $saveData = $buildingModel->save($data);
        if ($saveData) {
            $response =
                [
                    'message' => 'Building Created Succesful',
                    'status' => 201,
                    'data' => [
                        $data
                    ]
                ];

        } else {
            $response =
                [
                    'message' => 'Faild!!',
                    'status' => 500
                ];
        }

        return $this->response->setJSON($response);
    }
    //Create Floor
    public function createFloor()
    {
        $data = file_get_contents('php://input');
        $data = json_decode($data);
        $floorNo = $data->floorNo;
        $buildingId = $data->buildingId;
        $companyID = $this->session->get('company_id');


        $floorModel = new FloorModel();

        $data = [
            'floor_no' => $floorNo,
            'building_id' => $buildingId,
            'company_id' => $companyID
        ];

        $saveData = $floorModel->save($data);
        if ($saveData) {
            $response =
                [
                    'message' => 'Floor Created Succesful',
                    'status' => 201,
                    'data' => [
                        $data
                    ]
                ];

        } else {
            $response =
                [
                    'message' => 'Faild!!',
                    'status' => 500
                ];
        }

        return $this->response->setJSON($response);
    }

    //Get All Floors
    public function getAllFloors()
    {
        $companyID = $this->session->get('company_id');
        $buildingModel = new FloorModel();
        $data = $buildingModel->allFloors($companyID);
        return $this->response->setJSON($data);
    }

    //Create Units
    public function createUnits()
    {
        $data = file_get_contents('php://input');
        $data_d = json_decode($data);
        $companyID = $this->session->get('company_id');


        $unitModel = new UnitModel();

        $data = [
            'floor_id' => $data_d->floorNo,
            'building_id' => $data_d->buildingId,
            'unit_name' => $data_d->unitNo,
            'company_id' => $companyID
        ];

        $saveData = $unitModel->save($data);
        if ($saveData) {
            $response =
                [
                    'message' => 'Unit Created Succesful',
                    'status' => 201,
                    'data' => [
                        $data
                    ]
                ];

        } else {
            $response =
                [
                    'message' => 'Faild!!',
                    'status' => 500
                ];
        }

        return $this->response->setJSON($response);
    }

    //Get All Units
    public function getAllunits()
    {
        $companyID = $this->session->get('company_id');
        $buildingModel = new UnitModel();
        $data = $buildingModel->allUnits($companyID);
        return $this->response->setJSON($data);
    }


}




