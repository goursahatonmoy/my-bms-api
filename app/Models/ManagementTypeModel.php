<?php
namespace App\Models;
use CodeIgniter\Model;

class ManagementTypeModel extends Model
{
    protected $table = 'iatl_management_type';
    protected $primarykey = 'id';

    protected $allowedFields = ['id', 'member_type','building_id','company_id','created_date','updated_at'];

    public function allMemberType($companyID,$buildingId)
    {
        $this->where('iatl_management_type.company_id', $companyID);
        // $this->where('iatl_management_type.building_id', $buildingId);
        $this->select('iatl_management_type.*');
        $result = $this->findAll();
        return $result;

    }

}