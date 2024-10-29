<?php
namespace App\Models;
use CodeIgniter\Model;

class OwnerUnitsModel extends Model
{
    protected $table = 'iatl_owner_units';
    protected $primarykey = 'id';

    protected $allowedFields = ['owner_id','building_id','floor_id','unit_id','company_id','created_at','updated_at'];



}