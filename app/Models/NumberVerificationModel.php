<?php
namespace App\Models;
use CodeIgniter\Model;

class NumberVerificationModel extends Model
{
    protected $table = 'iatl_number_verification';
    protected $primarykey = 'number_id';
    protected $allowedFields = ['msisdn', 'otp', 'captchaToken'];

    public function generate_otp()
    {
        $gen = "135792468";
        $res = "";
        $n = 6;
        for ($i = 1; $i <= $n; $i++) {
            $res .= substr($gen, (rand() % (strlen($gen))), 1);

        }
        return $res;

    }


    public function send_otp($otp, $number, $appOption)
    {


        $msisdn = $number;
        $comapanyName = $appOption[3]['app_value'];
        $msg = "$comapanyName" . ' ' . 'Your OTP is' . ' ' . $otp;//OTP
        $apikey = $appOption[1]['app_value'];
        $sender = $appOption[2]['app_value'];
        $apiUrl = $appOption[0]['app_value'];

        $url = "$apiUrl" . '/smsapiv3';
        //Passing Arrays in api
        $data = array(
            'msisdn' => $msisdn,
            'smstext' => $msg,
            'apikey' => $apikey,
            'sender' => $sender
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_ENCODING, '');
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $smsresult = curl_exec($ch);

        $explode_result_array = explode(",", $smsresult);
        $explode_result_string = $explode_result_array[0];
        $result_array = explode(":", $explode_result_string);
        $result = $result_array[2];
        return $result;
    }



}