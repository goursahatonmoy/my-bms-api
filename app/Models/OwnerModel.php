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

    public function findOwner($companyID,$ownerId)
    {
        $this->where('iatl_owner.company_id', $companyID);
        $this->where('iatl_owner.id', $ownerId);
        $this->select('iatl_owner.*');
        $result = $this->first();
        return $result;

    }

    public function ownerUnitDetails($companyID,$ownerId)
    {


        $this->select('iatl_units.id as unitID');
        $this->select('iatl_units.unit_name as unitName');
        $this->select('iatl_floor.id as floorID');
        $this->select('iatl_floor.floor_no as floorName');
        $this->select('iatl_building.id as buildinID');
        $this->select('iatl_building.name as buildingName');
        $this->join('iatl_owner_units','iatl_owner_units.owner_id=iatl_owner.id');
        $this->join('iatl_units','iatl_units.id=iatl_owner_units.unit_id');
        $this->join('iatl_floor','iatl_floor.id=iatl_owner_units.floor_id');
        $this->join('iatl_building','iatl_building.id=iatl_owner_units.building_id');
        $this->where('iatl_owner.company_id', $companyID);
        $this->where('iatl_owner.id', $ownerId);

        $result = $this->findAll();
        // echo $this->db->getLastQuery($result); 
        // die;
        return $result;

    }

}