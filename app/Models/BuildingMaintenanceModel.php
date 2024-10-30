<?php
namespace App\Models;
use CodeIgniter\Model;

class BuildingMaintenanceModel extends Model
{
    protected $table = 'iatl_building_mt_memeber';
    protected $primarykey = 'id';

    protected $allowedFields = ['id','name','email','contact','password','present_address','permanent_address','nid','member_type','joining_date','ending_date','status','photo','building_id','company_id', 'created_at', 'updated_at'];

}