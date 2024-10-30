<?php
namespace App\Models;
use CodeIgniter\Model;

class EmailModel extends Model
{
    protected $table = 'iatl_email_setting';
    protected $primarykey = 'id';

    protected $allowedFields = ['id', 'mail_protocol','smtp_hostname','smtp_username','smtp_password','smtp_host','smtp_secure','building_id','company_id','created_date','updated_at'];

}