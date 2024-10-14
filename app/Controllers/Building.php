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
        header("Access-Control-Allow-Origin: http://localhost:5173");
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Content-Length, Accept-Encoding");
        header('Content-type: application/json');
        header("Access-Control-Allow-Credentials: true"); // Allow credentials 
    }
    use ResponseTrait;
    //Create Building
    public function createBuilding()
    {
        $data = $this->request->getJSON();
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
            $img = file_get_contents($data->photo);
            // Encode the image string data into base64
            $imgEncode = base64_encode($img);
            $photo = $imgEncode;
        }
        $buildingRules = $data->buildingRules;
        $status = $data->status;
        $session = service('session');
        $companyID = $session->get('user_id');

        $buildingModel = new BuildingModel();
        $buildingInfo = $buildingModel->where('company_id',$companyID)->first();
        // $return = base_url("/logout/$companyID");
        // $this->response->redirect(site_url('/logout/4'));

        // return redirect(base_url("/logout/4"));
        // var_dump();
        // die();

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
        if ($saveData && $buildingInfo > 0) {
            $response =
                [
                    'message' => 'Building Created Succesfully',
                    'status' => 200,
                    'data' => [
                        $data
                    ]
                ];

        }else if($saveData && $buildingInfo == 0) {

            $response =
                [
                    'message' => 'First Building Created Succesfully!!',
                    'status' => 201,
                    'data' => [
                        $data
                    ]
                ];
            // $this->response->redirect(site_url('/logout/4'));

        }else {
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
        $data = $this->request->getJSON();
        $floorNo = $data->floorNo;
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');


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
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');

        $buildingModel = new FloorModel();
        $data = $buildingModel->allFloors($companyID,$buildingId);
        return $this->response->setJSON($data);
    }

    //Create Units
    public function createUnits()
    {
        $data_d = $this->request->getJSON();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');


        $unitModel = new UnitModel();

        $data = [
            'floor_id' => $data_d->floorNo,
            'building_id' => $buildingId,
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
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');

        $buildingModel = new UnitModel();
        $data = $buildingModel->allUnits($companyID,$buildingId);
        return $this->response->setJSON($data);
    }


}




