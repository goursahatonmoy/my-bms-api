<?php
namespace App\Models;
use CodeIgniter\Model;

class EmployeeSalaryModel extends Model
{
    protected $table = 'iatl_employee_salary';
    protected $primarykey = 'id';

    protected $allowedFields = ['id','employee_id','company_id','building_id','salary_month','salary_year','issue_date','created_at','updated_at'];



}