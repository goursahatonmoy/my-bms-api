<?php
namespace App\Models;
use CodeIgniter\Model;

class UnitComplainModel extends Model
{
    protected $table = 'iatl_unit_complain';
    protected $primarykey = 'id';

    protected $allowedFields = ['id','building_id','floor_id','unit_id','tenant_id','title','description','complain_date','company_id', 'created_at', 'updated_at'];

}