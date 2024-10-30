<?php
namespace App\Models;
use CodeIgniter\Model;

class BuildingDepositModel extends Model
{
    protected $table = 'iatl_building_deposit';
    protected $primarykey = 'id';

    protected $allowedFields = ['id','bill_type','payment_date','bill_month','bill_year','total_amount','bank_name','details','building_id','company_id', 'created_at', 'updated_at'];

}