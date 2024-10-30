<?php
namespace App\Models;
use CodeIgniter\Model;

class OwnerNoticeModel extends Model
{
    protected $table = 'iatl_owner_notice';
    protected $primarykey = 'id';

    protected $allowedFields = ['id', 'title', 'description', 'notice_date','status','building_id', 'company_id', 'created_date', 'updated_at'];



}