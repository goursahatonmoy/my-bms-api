<?php
namespace App\Models;
use CodeIgniter\Model;

class BuildingAssignAdminModel extends Model
{
    protected $table = 'iatl_building_admin_setup';
    protected $primarykey = 'id';

    protected $allowedFields = ['id', 'name', 'email', 'contact','photo','password','assign_bulding_id','building_id','company_id','created_date','updated_at'];



}