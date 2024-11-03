<?php
namespace App\Models;
use CodeIgniter\Model;

class OwnerModel extends Model
{
    protected $table = 'iatl_owner';
    protected $primarykey = 'id';

    protected $allowedFields = ['id', 'owner_name', 'email', 'password', 'contact_no', 'present_address', 'permanent_address', 'photo', 'photo', 'building_id','company_id', 'created_at', 'updated_at'];



    public function allOwner($companyID,$buildingId)
    {
        $this->where('iatl_owner.company_id', $companyID);
        // $this->where('iatl_owner.building_id', $buildingId);
        $this->select('iatl_owner.*');
        $result = $this->findAll();
        return $result;

    }

}