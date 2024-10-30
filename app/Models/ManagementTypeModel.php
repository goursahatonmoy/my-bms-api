<?php
namespace App\Models;
use CodeIgniter\Model;

class ManagementTypeModel extends Model
{
    protected $table = 'iatl_management_type';
    protected $primarykey = 'id';

    protected $allowedFields = ['id', 'member_type','building_id','company_id','created_date','updated_at'];



}