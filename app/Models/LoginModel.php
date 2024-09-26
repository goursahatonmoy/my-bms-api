<?php
namespace App\Models;
use CodeIgniter\Model;

class LoginModel extends Model
{
    protected $table = 'iatl_user_info';
    protected $primarykey = 'user_id';

    public $user_name = 'user_name';
    protected $allowedFields = ['user_id', 'user_name', 'first_name', 'last_name', 'email', 'company_id', 'user_pass', 'confirm_password', 'auth_key', 'otp', 'registration_number', 'is_accept_terms'];



}