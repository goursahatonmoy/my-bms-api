<?php
namespace App\Models;
use CodeIgniter\Model;

class UnitRentModel extends Model
{
    protected $table = 'iatl_unit_rent';
    protected $primarykey = 'id';

    protected $allowedFields = ['id','company_id','building_id','floor_id','unit_id','renter_id','type','rent_month','rent_year','bill_status','total_rent','water_bill','electric_bill','gas_bill','security_bill','utility_bill','other_bill','rent','issue_date','paid_date','created_at','updated_at'];



}