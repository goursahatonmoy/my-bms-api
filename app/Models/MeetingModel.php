<?php
namespace App\Models;
use CodeIgniter\Model;

class MeetingModel extends Model
{
    protected $table = 'iatl_building_meeting';
    protected $primarykey = 'id';

    protected $allowedFields = ['id', 'title', 'description', 'meeting_date', 'building_id', 'company_id', 'created_date', 'updated_at'];



}