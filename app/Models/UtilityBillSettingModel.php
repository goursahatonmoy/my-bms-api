<?php
namespace App\Models;
use CodeIgniter\Model;

class UtilityBillSettingModel extends Model
{
    protected $table = 'iatl_utility_bill';
    protected $primarykey = 'id';

    protected $allowedFields = ['id', 'gas_bill','security_bill','building_id','company_id','created_date','updated_at'];



}