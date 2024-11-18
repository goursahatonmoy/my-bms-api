<?php
namespace App\Controllers;
use App\Models\BillTypeModel;
use App\Models\BuildingAssignAdminModel;
use App\Models\EmailModel;
use App\Models\EmployeeNoticeModel;
use App\Models\ManagementTypeModel;
use App\Models\MeetingModel;
use App\Models\OwnerNoticeModel;
use App\Models\SmsModel;
use App\Models\TenantNoticeModel;
use App\Models\UtilityBillSettingModel;
use CodeIgniter\Controller;
use \Firebase\JWT\JWT;
use CodeIgniter\API\ResponseTrait;

class OthersController extends BaseController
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
    //Add Building Meeting
    public function addMeeting()
    {
        $MeetingModel = new MeetingModel();
        $data = $this->request->getJSON();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');
        $meeting_date = date("Y-m-d", strtotime($data->date));


        $data = [
            'title' => $data->title,
            'description' => $data->description,
            'meeting_date' => $meeting_date,
            'building_id' => $buildingId,
            'company_id' => $companyID
        ];

        $saveData = $MeetingModel->save($data);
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
    //add tenant notice
    public function AddTenantNotice()
    {
        $TenantNoticeModel = new TenantNoticeModel();
        $data = $this->request->getJSON();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');
        $notice_date = date("Y-m-d", strtotime($data->date));


        $data = [
            'title' => $data->title,
            'description' => $data->description,
            'notice_date' => $notice_date,
            'status' => $data->status,
            'building_id' => $buildingId,
            'company_id' => $companyID
        ];

        $saveData = $TenantNoticeModel->save($data);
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
    //add employee notice
    public function AddEmployeeNotice()
    {
        $EmployeeNoticeModel = new EmployeeNoticeModel();
        $data = $this->request->getJSON();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');
        $notice_date = date("Y-m-d", strtotime($data->date));


        $data = [
            'title' => $data->title,
            'description' => $data->description,
            'notice_date' => $notice_date,
            'status' => $data->status,
            'building_id' => $buildingId,
            'company_id' => $companyID
        ];

        $saveData = $EmployeeNoticeModel->save($data);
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
    //add owner notice
    public function AddOwnerNotice()
    {
        $OwnerNoticeModel = new OwnerNoticeModel();
        $data = $this->request->getJSON();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');
        $notice_date = date("Y-m-d", strtotime($data->date));


        $data = [
            'title' => $data->title,
            'description' => $data->description,
            'notice_date' => $notice_date,
            'status' => $data->status,
            'building_id' => $buildingId,
            'company_id' => $companyID
        ];

        $saveData = $OwnerNoticeModel->save($data);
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
    //Assign Building
    public function AddBuildingAdmin()
    {
        $BuildingAssignAdminModel = new BuildingAssignAdminModel();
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

        $data = [
            'name' => $data->name,
            'email' => $data->email,
            'contact' => $data->contact,
            'password' => md5($data->password),
            'assign_bulding_id' => $data->buldingId,
            'photo' => $data->photo,
            'building_id' => $buildingId,
            'company_id' => $companyID,
        ];

        $saveData = $BuildingAssignAdminModel->save($data);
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

    //add bill type
    public function AddBillType()
    {
        $BillTypeModel = new BillTypeModel();
        $data = $this->request->getJSON();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');

        $data = [
            'bill_type' => $data->billType,
            'building_id' => $buildingId,
            'company_id' => $companyID,
        ];

        $saveData = $BillTypeModel->save($data);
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

    //all billt type
    public function allBillType()
    {
        $BillTypeModel = new BillTypeModel();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');

        $returnData = $BillTypeModel->allBillType($companyID, $buildingId);

        $response =
            [
                'status' => 200,
                'data' => $returnData
            ];

        return $this->response->setJSON($response);


    }

    //add utility bill
    public function AddUtilityBill()
    {
        $UtilityBillSettingModel = new UtilityBillSettingModel();
        $data = $this->request->getJSON();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');

        $data = [
            'gas_bill' => $data->gasBill,
            'security_bill' => $data->securityBill,
            'building_id' => $buildingId,
            'company_id' => $companyID,
        ];

        $saveData = $UtilityBillSettingModel->save($data);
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

    //all utility bill

    public function allUtilityBill()
    {
        $UtilityBillSettingModel = new UtilityBillSettingModel();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');

        $returnData = $UtilityBillSettingModel->allUtilityBill($companyID, $buildingId);

        $response =
            [
                'status' => 200,
                'data' => $returnData
            ];

        return $this->response->setJSON($response);


    }

    //add member type
    public function AddMemberType()
    {
        $ManagementTypeModel = new ManagementTypeModel();
        $data = $this->request->getJSON();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');

        $data = [
            'member_type' => $data->memberType,
            'building_id' => $buildingId,
            'company_id' => $companyID,
        ];

        $saveData = $ManagementTypeModel->save($data);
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
    //all member
    public function allMemberType()
    {
        $ManagementTypeModel = new ManagementTypeModel();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');

        $returnData = $ManagementTypeModel->allMemberType($companyID, $buildingId);

        $response =
            [
                'status' => 200,
                'data' => $returnData
            ];

        return $this->response->setJSON($response);


    }

    //add email setup
    public function EmailSetup()
    {
        $EmailModel = new EmailModel();
        $data = $this->request->getJSON();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');

        $data = [
            'mail_protocol' => $data->mailProtocol,
            'smtp_hostname' => $data->smtpHostName,
            'smtp_username' => $data->smtpUsername,
            'smtp_password' => $data->smtpPassword,
            'smtp_host' => $data->smtpHost,
            'smtp_secure' => $data->smtpSecure,
            'building_id' => $buildingId,
            'company_id' => $companyID,
        ];

        $saveData = $EmailModel->save($data);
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
    //add sms setup
    public function SmsSetup()
    {
        $EmailModel = new SmsModel();
        $data = $this->request->getJSON();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');

        $data = [
            'username' => $data->username,
            'password' => $data->password,
            'apiKey' => $data->apiKey,
            'building_id' => $buildingId,
            'company_id' => $companyID,
        ];

        $saveData = $EmailModel->save($data);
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