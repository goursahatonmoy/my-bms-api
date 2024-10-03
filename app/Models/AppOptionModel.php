<?php
namespace App\Models;
use CodeIgniter\Model;

class AppOptionModel extends Model
{
    protected $table = 'iatl_app_option';
    protected $primarykey = 'id';
    protected $allowedFields = ['id','app_key', 'app_value', 'company_id'];



}