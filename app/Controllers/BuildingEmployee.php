<?php
namespace App\Controllers;
use App\Models\EmployeeModel;
use App\Models\EmployeeSalaryModel;
use CodeIgniter\Controller;
use \Firebase\JWT\JWT;
use CodeIgniter\API\ResponseTrait;

class BuildingEmployee extends BaseController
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
    //Add Employee
    public function addEmployee()
    {
        $employeeModel = new EmployeeModel();
        $data = $this->request->getJSON();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');

        // if ($data->photo == null) {
        //     $image = '';
        // } else {
        //     $img = file_get_contents($data->photo);
        //     // Encode the image string data into base64
        //     $imgEncode = base64_encode($img);
        //     $image = $imgEncode;
        // }

        $joinningDate = date("Y-m-d", strtotime($data->joinningDate));
        $endingDate = date("Y-m-d", strtotime($data->endingDate));

        $data = [

            'emplyee_name' => $data->emplyeeName,
            'email' => $data->email,
            'password' => md5($data->password),
            'contact_no' => $data->contactNo,
            'present_address' => $data->presentAddress,
            'permanant_address' => $data->permanantAddress,
            'nid_no' => $data->nidNo,
            'designation' => $data->designation,
            'joinning_date' => $joinningDate,
            'ending_date' => $endingDate,
            'salary_per_month' => $data->salaryPerMonth,
            'status' => $data->status,
            'photo' => $data->photo,
            'company_id' => $companyID,
            'building_id' => $buildingId

        ];

        $saveData = $employeeModel->save($data);
        if ($saveData) {

            $response =
                [
                    'message' => 'Employee Created Successfully!!',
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

    //Get All Employee
    public function buildingAllEmployee()
    {
        $buildingEmployeeModel = new EmployeeModel();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');

        $data = $buildingEmployeeModel->where('company_id', $companyID)->where('building_id', $buildingId)->findAll();
        // var_dump($buildingEmployeeModel->getLastQuery());
        // die();

        if (isset($data)) {
            $response = [
                'status' => 200,
                'message' => 'All employee',
                'data' => $data


            ];
        } else {
            $response = [
                'status' => 201,
                'message' => 'Employee list empty!!'
            ];
        }
        return $this->response->setJSON($response);

    }

    //Employee Salary Entry
    public function employeeSalaryEntry()
    {
        $employeeSalaryModel = new EmployeeSalaryModel();
        $data = $this->request->getJSON();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');
        $issueDate = date("Y-m-d", strtotime($data->issueDate));

        $data = [
            'employee_id' => $data->employeeInfo->id,
            'company_id' => $companyID,
            'building_id' => $buildingId,
            'salary_month' => $data->salaryMonth,
            'salary_year' => $data->salaryYear,
            'issue_date' => $issueDate,

        ];
        $saveData = $employeeSalaryModel->save($data);

        if ($saveData) {

            $response =
                [
                    'message' => 'Employee Salary Entry Successfully!!',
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


}