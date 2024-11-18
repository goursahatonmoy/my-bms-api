<?php
namespace App\Controllers;
use App\Models\BuildingDepositModel;
use App\Models\BuildingMaintenanceModel;
use App\Models\BuildingMantenceCostModel;
use App\Models\DashboardModel;
use App\Models\EmployeeModel;
use App\Models\EmployeeSalaryModel;
use App\Models\FloorModel;
use App\Models\LoginModel;
use App\Models\OwnerModel;
use App\Models\OwnerUnitFundModel;
use App\Models\OwnerUtilityModel;
use App\Models\TenantModel;
use App\Models\UnitComplainModel;
use App\Models\UnitModel;
use App\Models\UnitRentModel;
use CodeIgniter\Controller;
use \Firebase\JWT\JWT;
use CodeIgniter\API\ResponseTrait;

class Dashboard extends BaseController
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
    //Dashboard All Count
    public function index()
    {
        $dashboardModel = new DashboardModel();
        $floorMOdel = new FloorModel();
        $unitModel = new UnitModel();
        $ownerModel = new OwnerModel();
        $tenantModel = new TenantModel();
        $employeeMOdel = new EmployeeModel();
        $comiteeModel = new BuildingMaintenanceModel();
        $rentModel = new UnitRentModel();
        $maintenenceModel = new BuildingMantenceCostModel();
        $foundModel = new OwnerUnitFundModel();
        $ownerUtilityModel = new OwnerUtilityModel();
        $complainModel = new UnitComplainModel();
        // $employeeSalary =  new EmployeeSalaryModel();
        
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');

        $totalFloor = $floorMOdel->selectCount('id')->where('company_id',$companyID)->where('building_id',$buildingId)->first();
        
        $totalUnit = $unitModel->selectCount('id')->where('company_id',$companyID)->where('building_id',$buildingId)->first();

        $totalOwner = $ownerModel->selectCount('id')->where('company_id',$companyID)->where('building_id',$buildingId)->first();
        
        $totalTenant = $tenantModel->selectCount('id')->where('company_id',$companyID)->where('building_id',$buildingId)->first();

        $totalEmployee = $employeeMOdel->selectCount('id')->where('company_id',$companyID)->where('building_id',$buildingId)->first();
        
        $totalMember = $comiteeModel->selectCount('id')->where('company_id',$companyID)->where('building_id',$buildingId)->first();

        $totalRent = $rentModel->selectSum('total_rent')->where('company_id',$companyID)->where('building_id',$buildingId)->first();
        
        $totalMtCost = $maintenenceModel->selectSum('amount')->where('company_id',$companyID)->where('building_id',$buildingId)->first();

        $totalFound = $foundModel->selectSum('amount')->where('company_id',$companyID)->where('building_id',$buildingId)->first();
        
        $totalOwnerUtility = $ownerUtilityModel->selectSum('utility_bill')->where('company_id',$companyID)->where('building_id',$buildingId)->first();

        $totalEmployeeSalary = $employeeMOdel->selectSum('salary_per_month')->where('company_id',$companyID)->where('building_id',$buildingId)->first();
        
        $totalComplain = $complainModel->selectCount('id')->where('company_id',$companyID)->where('building_id',$buildingId)->first();

        // $totalFloor = $floorMOdel->selectCount('id')->where('company_id',$companyID)->where('building_id',$buildingId)->first();
        
        // $totalFloor = $floorMOdel->selectCount('id')->where('company_id',$companyID)->where('building_id',$buildingId)->first();
        // $resData = $dashboardModel->getBuildingDetails($companyID,$buildingId);

        $response =
        [
            'status' => 200,
            'data' =>[
                'totalFloor' => $totalFloor['id'],
                'totalUnit' => $totalUnit['id'],
                'totalOwner' => $totalOwner['id'],
                'totalTenant' => $totalTenant['id'],
                'totalEmployee' => $totalEmployee['id'],
                'totalMember' => $totalMember['id'],
                'totalRent' => $totalRent['total_rent'],
                'totalMtCost' => $totalMtCost['amount'],
                'totalFound' => $totalFound['amount'],
                'totalOwnerUtility' => $totalOwnerUtility['utility_bill'],
                'totalEmployeeSalary' => $totalEmployeeSalary['salary_per_month'],
                'totalComplain' => $totalComplain['id']
            ]
             
        ];
        return $this->response->setJSON($response);

    }

    //Dashboard monthly deposit graph
    public function getMonthlyDeposit(){
        $dashboardModel = new DashboardModel();
        $BuildingDepositModel = new BuildingDepositModel();
        $session = service('session');
        $companyID = $session->get('user_id');
        $buildingId = $session->get('buildingId');

        $curerentMonth = date("F");
        $getCurrentMonthDeposit = $BuildingDepositModel->select('bill_month,total_amount,payment_date')->where('company_id',$companyID)->where('building_id',$buildingId)->where('bill_month',$curerentMonth)->findAll();

        $response = [
            'status' => 200,
            'data'=> $getCurrentMonthDeposit

        ];
        return $this->response->setJSON($response);

    }




}