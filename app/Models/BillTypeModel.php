<?php
namespace App\Models;
use CodeIgniter\Model;

class BillTypeModel extends Model
{
    protected $table = 'iatl_bill_type';
    protected $primarykey = 'id';

    protected $allowedFields = ['id', 'bill_type','building_id','company_id','created_date','updated_at'];


    public function allBillType($companyID,$buildingId)
    {
        $this->where('iatl_bill_type.company_id', $companyID);
        // $this->where('iatl_bill_type.building_id', $buildingId);
        $this->select('iatl_bill_type.*');
        $result = $this->findAll();
        return $result;

    }


}