<?php
namespace App\Models;
use CodeIgniter\Model;

class BuildingMantenceCostModel extends Model
{
    protected $table = 'iatl_building_mt_cost';
    protected $primarykey = 'id';

    protected $allowedFields = ['id','maintenance_title','maintanence_date','amount','month','year','details','building_id','company_id', 'created_at', 'updated_at'];



}