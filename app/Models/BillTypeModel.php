<?php
namespace App\Models;
use CodeIgniter\Model;

class BillTypeModel extends Model
{
    protected $table = 'iatl_bill_type';
    protected $primarykey = 'id';

    protected $allowedFields = ['id', 'bill_type','building_id','company_id','created_date','updated_at'];



}