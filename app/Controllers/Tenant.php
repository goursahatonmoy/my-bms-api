<?php
namespace App\Controllers;
use App\Models\TenantModel;
use App\Models\UnitModel;
use CodeIgniter\Controller;
use \Firebase\JWT\JWT;
use CodeIgniter\API\ResponseTrait;

class Tenant extends BaseController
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

    public function addTenant()
    {
        $data = $this->request->getJSON();
        $companyID = $this->session->get('user_id');
        $buildingId = $this->session->get('buildingId');
        $get_current_datetime = date("Y-m-d h:i:s");

        $tenantModel = new TenantModel();
        $unitModel = new UnitModel();
        if ($data->photo == null) {
            $image = '';
        } else {
            $image = $data->photo;
        }

        $issueDate = date("Y-m-d", strtotime($data->issueDate));
        $unitData = $unitModel->where('id', $data->unitId)->where('floor_id', $data->floorId)->where('building_id', $buildingId)->where('company_id', $companyID)->first();

        $dataArr = [
            'tenant_name' => $data->tenantName,
            'email' => $data->email,
            'password' => $data->password,
            'contact_no' => $data->contactNo,
            'address' => $data->address,
            'nid_no' => $data->nidNo,
            'building_id' => $buildingId,
            'floor_id' => $data->floorId,
            'unit_id' => $data->unitId,
            'advance_rent' => $data->advanceRent,
            'rent_per_rent' => $data->rentPerRent,
            'issue_date' => $issueDate,
            'rent_month' => $data->rentMonth,
            'rent_year' => $data->rentYear,
            'tenant_status' => $data->tenantStatus,
            'photo' => $image,
            'company_id' => $companyID

        ];
        $saveData = $tenantModel->save($dataArr);

        $data = [
            'is_tenant' => '1',
            'updated_at' => $get_current_datetime

        ];
        $unitModel->update($unitData['id'], $data);

        if (isset($saveData)) {
            $response =
                [
                    'message' => 'Tenant Added Successfully!!',
                    'status' => 201,
                    'saveData' => [
                        $dataArr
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