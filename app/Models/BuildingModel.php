<?php
namespace App\Models;
use CodeIgniter\Model;

class BuildingModel extends Model
{
    protected $table = 'iatl_building';
    protected $primarykey = 'id';
    protected $allowedFields = ['name','company_id','email', 'contact_no', 'security_mobile', 'secretary_mobile', 'moderator_mobile', 'construction_year', 'address', 'company_name', 'company_mobile', 'company_address', 'photo', 'building_rules', 'status'];

}