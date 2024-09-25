<?php namespace App\Models;
use CodeIgniter\Model;

class FloorModel extends Model  
{
    protected $table='iat_floor';
    protected $primarykey='floor_id';

    public $user_name = 'floor_no';
    protected $allowedFields=['floor_id','floor_no','created_at','updated_at'];  
        

    
}  