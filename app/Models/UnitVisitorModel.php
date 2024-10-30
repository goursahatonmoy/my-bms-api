<?php
namespace App\Models;
use CodeIgniter\Model;

class UnitVisitorModel extends Model
{
    protected $table = 'iatl_unit_visitor';
    protected $primarykey = 'id';

    protected $allowedFields = ['id','building_id','floor_id','unit_id','entry_date','name','mobile','address','in_time','out_time','company_id', 'created_at', 'updated_at'];

}