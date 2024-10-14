<?php
namespace App\Models;
use CodeIgniter\Model;

class EmployeeModel extends Model
{
    protected $table = 'iatl_employee';
    protected $primarykey = 'id';

    protected $allowedFields = ['id','emplyee_name','email','password','contact_no','present_address','permanant_address','nid_no','designation','joinning_date','ending_date','salary_per_month','status','photo','company_id','building_id','created_at','updated_at'];



}