<?php
namespace App\Models;
use CodeIgniter\Model;

class UtilityBillSettingModel extends Model
{
    protected $table = 'iatl_utility_bill';
    protected $primarykey = 'id';

    protected $allowedFields = ['id', 'gas_bill','security_bill','building_id','company_id','created_date','updated_at'];


    public function allUtilityBill($companyID,$buildingId)
    {
        $this->where('iatl_utility_bill.company_id', $companyID);
        // $this->where('iatl_utility_bill.building_id', $buildingId);
        $this->select('iatl_utility_bill.*');
        $result = $this->findAll();
        return $result;

    }

}