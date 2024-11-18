<?php
namespace App\Controllers;
use App\Models\OwnerModel;
use App\Models\OwnerUtilityModel;
use App\Models\OwnerUnitsModel;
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
    //add owner
    public function addOwner()
    {

        $data = $this->request->getJSON();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');
        $get_current_datetime = date("Y-m-d h:i:s");
        $ownerModel = new OwnerModel();
        // if ($data->photo == null) {
        //     $image = '';
        // } else {
        //     $img = file_get_contents($data->photo);
        //     // Encode the image string data into base64
        //     $imgEncode = base64_encode($img);
        //     $image = $imgEncode;
        // }

        $datas = [
            'owner_name' => $data->ownerName,
            'email' => $data->email,
            'password' => $data->password,
            'contact_no' => $data->contactNo,
            'present_address' => $data->presentAddress,
            'permanent_address' => $data->permanantAddress,
            'photo' => $data->photo,
            'company_id' => $companyID,
            'building_id' => $buildingId

        ];

        $saveOwner = $ownerModel->save($datas);

        if ($saveOwner) {
            $insertedId = $ownerModel->getInsertID();
            $ownerUnits = $data->ownerUnit;
            // var_dump(sizeof($ownerUnits));
            // die();
            for ($i = 0; sizeof($ownerUnits) > $i; $i++) {
                $OwnerUnitsModel = new OwnerUnitsModel();
                $unitModel = new UnitModel();
                $unitData = $unitModel->where('id', $ownerUnits[$i]->unitId)->where('floor_id', $ownerUnits[$i]->floorId)->where('building_id', $buildingId)->where('company_id', $companyID)->first();

                $data = [
                    'owner_id' => $insertedId,
                    'building_id' => $buildingId,
                    'floor_id' => $ownerUnits[$i]->floorId,
                    'unit_id' => $ownerUnits[$i]->unitId,
                    'compnay_id' => $companyID,

                ];
                $OwnerUnitsModel->save($data);

                $data = [
                    'is_owner' => '1',
                    'updated_at' => $get_current_datetime

                ];
                $unitModel->update($unitData['id'], $data);

            }

            $response =
                [
                    // 'error' => false,
                    'message' => 'Owner Added Successfully Done',
                    'status' => 200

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
    //company all owner details
    public function allOwnerList()
    {
        $OwnerModel = new OwnerModel();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');

       $returnOwnerData = $OwnerModel->allOwner($companyID,$buildingId);
        // print_r(($returnOwnerData[1]['id']));
        // die();
     

        for($i = 0; sizeof($returnOwnerData) > $i; $i++){

        //    $ownerId =  82;
         $ownerId = $returnOwnerData[$i]['id'];
        //  var_dump($returnOwnerData[$i]['id']);
        //  die();
           $getOwnerDetails = $OwnerModel->findOwner($companyID,$ownerId);
           $returnOwnerDetails = $OwnerModel->ownerUnitDetails($companyID,$ownerId);

        //    $resultId[] = $getOwnerDetails['id'];
        //    $resultName[] = $getOwnerDetails['owner_name'];
        //    $result[] = $returnOwnerDatad;

        $storeData [] = ['ownerId' => $getOwnerDetails['id'],
                'ownerName' => $getOwnerDetails['owner_name'],
                'ownerEmail' => $getOwnerDetails['email'],
                'ownerContactNo' => $getOwnerDetails['contact_no'],
                'ownerPhoto' => $getOwnerDetails['photo'],
                'ownerBuildingId' => $getOwnerDetails['building_id'],
                'ownerCompanyNo' => $getOwnerDetails['company_id'],
                'ownerDetails' => $returnOwnerDetails
        ];
        // foreach($returnOwnerData as $data){
            $response =
           [
               'status' => 200,
               'data' =>
                $storeData
                
           ];

        //    continue;

        // }
           

        // var_dump($getOwnerDetails['owner_name']);
        // die();
           
            

        }

        
        return $this->response->setJSON($response);

        

        // print_r($getOwnerDetails);
        // die();

        

        
       
        // $response =
        //     [
        //         'status' => 200,
        //         'data' => $getOwnerDetails
                   
                        

                       
                 
        //     ];

        // return $this->response->setJSON($response);


    }

    public function ownerUtility()
    {
        $OwnerUtilityModel = new OwnerUtilityModel();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');
        $data = $this->request->getJSON();
        $issueDate = date("Y-m-d", strtotime($data->issueDate));

        $data = [
            'owner_id' => $data->ownerId,
            'floor_id' => $data->floorId,
            'unit_id' => $data->unitId,
            'month_name' => $data->monthName,
            'year' => $data->year,
            'water_bill' => $data->waterBill,
            'electricity_bill' => $data->electricBill,
            'gas_bill' => $data->gasBill,
            'security_bill' => $data->securityBill,
            'utility_bill' => $data->utilityBill,
            'other_bill' => $data->otherBill,
            'total_rent' => $data->totalRent,
            'issue_date' => $issueDate,
            'building_id' => $buildingId,
            'company_id' => $companyID
        ];

        $saveData = $OwnerUtilityModel->save($data);

        if ($saveData) {

            $response =
                [
                    'status' => 200,
                    'message' => "Added Sucessfully Done!!",
                    'error' => false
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