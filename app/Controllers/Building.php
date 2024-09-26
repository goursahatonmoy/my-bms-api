<?php
namespace App\Controllers;
use CodeIgniter\Controller;
use \Firebase\JWT\JWT;
use App\Models\BuildingModel;
use CodeIgniter\API\ResponseTrait;
use App\Models\FloorModel;
header('Access-Control-Allow-Origin: *');

class Building extends BaseController
{
    use ResponseTrait;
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
        if($data->photo == null){
            $photo = '';
        }else{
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
                    'data' =>[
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


}




