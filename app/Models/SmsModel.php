<?php
namespace App\Models;
use CodeIgniter\Model;

class SmsModel extends Model
{
    protected $table = 'iatl_sms_setting';
    protected $primarykey = 'id';
    

    protected $allowedFields = ['id', 'username','password','apiKey','building_id','company_id','created_date','updated_at'];

}