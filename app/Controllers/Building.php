<?php
namespace App\Controllers;
use App\Models\BuildingDepositModel;
use App\Models\BuildingMaintenanceModel;
use App\Models\BuildingMantenceCostModel;
use App\Models\OwnerUnitFundModel;
use App\Models\TenantModel;
use App\Models\UnitComplainModel;
use App\Models\UnitRentModel;
use App\Models\UnitVisitorModel;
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
        // if ($data->photo == null) {
        //     $photo = '';
        // } else {
        //     $img = file_get_contents($data->photo);
        //     // Encode the image string data into base64
        //     $imgEncode = base64_encode($img);
        //     $photo = $imgEncode;
        // }
        $buildingRules = $data->buildingRules;
        $status = $data->status;
        $session = service('session');
        $companyID = $session->get('user_id');

        $buildingModel = new BuildingModel();
        $buildingInfo = $buildingModel->where('company_id', $companyID)->first();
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
            'photo' => $data->photo,
            'building_rules' => $buildingRules,
            'status' => $status,
            'company_id' => $companyID

        ];

        $saveData = $buildingModel->save($data);
        if ($saveData && $buildingInfo > 0) {
            $response =
                [
                    'message' => 'Building Created Successfully',
                    'status' => 200,
                    'data' => [
                        $data
                    ]
                ];

        } else if ($saveData && $buildingInfo == 0) {

            $response =
                [
                    'message' => 'First Building Created Successfully!!',
                    'status' => 201,
                    'data' => [
                        $data
                    ]
                ];
            // $this->response->redirect(site_url('/logout/4'));

        } else {
            $response =
                [
                    'message' => 'Faild!!',
                    'status' => 500
                ];
        }

        return $this->response->setJSON($response);
    }
    //all building
    public function allBuildingList()
    {
        $BuildingModel = new BuildingModel();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');

       $returnData = $BuildingModel->allBuilding($companyID,$buildingId);
       
        $response =
            [
                'status' => 200,
                'data' => $returnData
            ];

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
        $data = $buildingModel->allFloors($companyID, $buildingId);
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
        $data = $buildingModel->allUnits($companyID, $buildingId);
        return $this->response->setJSON($data);
    }

    //add unit fund by owner wise
    public function AddUnitFund()
    {

        $OwnerUnitFundModel = new OwnerUnitFundModel();
        $data = $this->request->getJSON();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');
        $date = date("Y-m-d", strtotime($data->date));


        $data = [
            'owner_id' => $data->ownerId,
            'month' => $data->month,
            'year' => $data->year,
            'date' => $date,
            'amount' => $data->amount,
            'purpose' => $data->purpose,
            'building_id' => $buildingId,
            'company_id' => $companyID
        ];

        $saveData = $OwnerUnitFundModel->save($data);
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

    //add unit complain
    public function AddUnitComplain(){
        //for super admin
        $UnitComplainModel = new UnitComplainModel();
        $data = $this->request->getJSON();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');
        $complain_date = date("Y-m-d", strtotime($data->date));


        $data = [
            'title' => $data->title,
            'description' => $data->description,
            'complain_date' => $complain_date,
            'building_id' => $buildingId,
            'company_id' => $companyID
        ];

        $saveData = $UnitComplainModel->save($data);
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

    //add unit vistior
    public function AddUnitVistor(){

        $UnitVisitorModel = new UnitVisitorModel();
        $data = $this->request->getJSON();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');
        $entryDate = date("Y-m-d", strtotime($data->entryDate));
        $inTime = date("Y-m-d h:i:s", strtotime($data->inTime));
        $outTime = date("Y-m-d h:i:s", strtotime($data->outTime));


        $data = [
            'building_id' => $buildingId,
            'floor_id' => $data->floorNo,
            'unit_id' => $data->unitNo,
            'entry_date' => $entryDate,
            'name' => $data->name,
            'mobile' => $data->mobile,
            'address' => $data->address,
            'in_time' => $inTime,
            'out_time' => $outTime,
            'company_id' => $companyID
        ];

        $saveData = $UnitVisitorModel->save($data);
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

    //add rent
    public function addRent()
    {
        $unitRentModel = new UnitRentModel();
        $data = $this->request->getJSON();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');
        $issueDate = date("Y-m-d", strtotime($data->issueDate));
        $paidDate = date("Y-m-d", strtotime($data->paidDate));



        $data = [
            'building_id' => $buildingId,
            'company_id' => $companyID,
            'floor_id' => $data->floorId,
            'unit_id' => $data->unitId,
            'renter_id' => $data->renterId,
            'type' => $data->type,
            'rent_month' => $data->rentMonth,
            'rent_year' => $data->rentYear,
            'bill_status' => $data->billStatus,
            'total_rent' => $data->totalRent,
            'water_bill' => $data->waterBill,
            'electric_bill' => $data->electricBill,
            'gas_bill' => $data->gasBill,
            'security_bill' => $data->securityBill,
            'utility_bill' => $data->utilityBill,
            'other_bill' => $data->otherBill,
            'rent' => $data->rent,
            'issue_date' => $issueDate,
            'paid_date' => $paidDate,


        ];

        $saveData = $unitRentModel->save($data);

        if ($saveData) {

            $response =
                [
                    'message' => 'Rent Added Successfully!!',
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

    //renter list
    public function renterList()
    {
        $TenantModel = new TenantModel();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');

       $returnData = $TenantModel->allTenant($companyID,$buildingId);
       

        // if ($saveData) {

        $response =
            [
                'status' => 200,
                'data' => $returnData
            ];

        // } else {
        //     $response =
        //         [
        //             'message' => 'Faild!!',
        //             'status' => 500
        //         ];
        // }

        return $this->response->setJSON($response);


    }

    //add building manitence cost
    public function maintenanceCost()
    {

        $BuildingMantenceCostModel = new BuildingMantenceCostModel();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');
        $data = $this->request->getJSON();
        $issueDate = date("Y-m-d", strtotime($data->date));


        $data = [
            'maintenance_title' => $data->maintenanceTitle,
            'amount' => $data->amount,
            'maintanence_date' => $issueDate,
            'month' => $data->month,
            'year' => $data->year,
            'details' => $data->details,
            'building_id' => $data->buildingId,
            'company_id' => $companyID

        ];

        $saveData = $BuildingMantenceCostModel->save($data);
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

    //add building management member
    public function ManagementMemberAdd()
    {

        $BuildingMaintenanceModel = new BuildingMaintenanceModel();
        $data = $this->request->getJSON();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');

        // if ($data->photo == null) {
        //     $photo = '';
        // } else {
        //     $img = file_get_contents($data->photo);
        //     // Encode the image string data into base64
        //     $imgEncode = base64_encode($img);
        //     $photo = $imgEncode;
        // }

        $joiningDate = date("Y-m-d", strtotime($data->joiningDate));
        $endingDate = date("Y-m-d", strtotime($data->endingDate));

        $data = [
            'building_id' => $buildingId,
            'name' => $data->name,
            'email' => $data->email,
            'contact' => $data->contact,
            'password' => md5($data->password),
            'present_address' => $data->presentAddress,
            'permanent_address' => $data->permanentAddress,
            'nid' => $data->nid,
            'member_type' => $data->memberType,
            'joining_date' => $joiningDate,
            'ending_date' => $endingDate,
            'status' => $data->status,
            'photo' => $data->photo,
            'company_id' => $companyID,


        ];

        $saveData = $BuildingMaintenanceModel->save($data);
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

    //building deposit money
    public function AddDepositBuilding(){
        $BuildingDepositModel = new BuildingDepositModel();
        $data = $this->request->getJSON();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');
        $date = date("Y-m-d", strtotime($data->paymentDate));


        $data = [
            'bill_type' => $data->billType,
            'bill_month' => $data->billMonth,
            'bill_year' => $data->billYear,
            'payment_date' => $date,
            'total_amount' => $data->totalAmount,
            'bank_name' => $data->bankName,
            'details' => $data->details,
            'building_id' => $buildingId,
            'company_id' => $companyID
        ];

        $saveData = $BuildingDepositModel->save($data);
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




