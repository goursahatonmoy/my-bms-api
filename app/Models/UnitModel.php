<?php
namespace App\Models;
use CodeIgniter\Model;

class UnitModel extends Model
{
    protected $table = 'iatl_units';
    protected $primarykey = 'id';

    public $user_name = 'unit_name';
    protected $allowedFields = ['id', 'building_id', 'company_id','is_owner','is_tenant','floor_id', 'unit_name','owner_id', 'created_at', 'updated_at'];


    public function allUnits($companyID,$buildingId)
    {
        $this->join('iatl_floor', 'iatl_floor.id = iatl_units.floor_id', 'LEFT');
        $this->where('iatl_units.company_id', $companyID);
        $this->where('iatl_units.building_id', $buildingId);
        // $this->where('iatl_units.is_owner', 0);
        $this->select('iatl_units.building_id as buildingId');
        $this->select('iatl_units.id as unitId');
        $this->select('iatl_units.unit_name as unitNo');
        $this->select('iatl_units.is_owner as isOwner');
        $this->select('iatl_units.is_tenant as isTenant');
        $this->select('iatl_floor.id  as floorId');
        $this->select('iatl_floor.floor_no as floorNo');
        $result = $this->findAll();
        return $result;

    }


}