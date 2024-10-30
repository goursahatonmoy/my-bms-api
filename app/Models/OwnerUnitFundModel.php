<?php
namespace App\Models;
use CodeIgniter\Model;

class OwnerUnitFundModel extends Model
{
    protected $table = 'iatl_units_fund';
    protected $primarykey = 'id';

    protected $allowedFields = ['id','owner_id','month','year','date','amount','purpose','building_id','company_id', 'created_at', 'updated_at'];

}