<?php namespace App\Models;
use CodeIgniter\Model;

class LoginModel extends Model  
{
    protected $table='iatl_user_info';
    protected $primarykey='user_id';

    public $user_name = 'user_name';
    protected $allowedFields=['user_id','user_name','user_pass','auth_key'];  
        

    
}  