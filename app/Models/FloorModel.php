<?php
namespace App\Models;
use CodeIgniter\Model;

class FloorModel extends Model
{
    protected $table = 'iatl_floor';
    protected $primarykey = 'id';

    public $user_name = 'floor_no';
    protected $allowedFields = ['id','building_id','company_id', 'floor_no', 'created_at', 'updated_at'];

    public function allFloors($companyID,$buildingId)
    {
        $this->where('iatl_floor.company_id', $companyID);
        $this->where('iatl_floor.building_id', $buildingId);
        $this->select('iatl_floor.id  as floorId');
        $this->select('iatl_floor.building_id as buildingId');
        $this->select('iatl_floor.floor_no as floorNo');
        $result = $this->findAll();
        return $result;

    }



}