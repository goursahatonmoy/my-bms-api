<?php
namespace App\Models;
use CodeIgniter\Model;

class FloorModel extends Model
{
    protected $table = 'iat_floor';
    protected $primarykey = 'id';

    public $user_name = 'floor_no';
    protected $allowedFields = ['id','building_id','company_id', 'floor_no', 'created_at', 'updated_at'];



}