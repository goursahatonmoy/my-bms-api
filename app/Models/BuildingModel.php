<?php
namespace App\Models;
use CodeIgniter\Model;

class BuildingModel extends Model
{
    protected $table = 'iatl_building';
    protected $primarykey = 'id';
    protected $allowedFields = ['name','company_id','email', 'contact_no', 'security_mobile', 'secretary_mobile', 'moderator_mobile', 'construction_year', 'address', 'company_name', 'company_mobile', 'company_address', 'photo', 'building_rules', 'status'];


    public function getBuildingByCompany($companyID){
        $this->where('iatl_building.company_id', $companyID);
        $this->select('iatl_building.id as buildingId');
        $this->select('iatl_building.name as buildingName');
        $this->select('iatl_building.contact_no as buildingContact');
        $this->select('iatl_building.photo as buildingImage');
        $result = $this->first();
        return $result;

    }

    public function allBuilding($companyID,$buildingId)
    {
        $this->where('iatl_building.company_id', $companyID);
        // $this->where('iatl_building.building_id', $buildingId);
        $this->select('iatl_building.*');
        $result = $this->findAll();
        return $result;

    }

}