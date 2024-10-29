<?php
namespace App\Models;
use CodeIgniter\Model;

class OwnerUtilityModel extends Model
{
    protected $table = 'iatl_owner_utility';
    protected $primarykey = 'id';

    protected $allowedFields = ['owner_id','building_id','floor_id','unit_id','month_name','year','water_bill','electricity_bill','gas_bill','security_bill','utility_bill','other_bill','total_rent','issue_date','company_id','created_at','updated_at'];



}