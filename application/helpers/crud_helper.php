<?php
defined('BASEPATH') OR exit('No direct script access allowed');


if ( ! function_exists('get_user_session_in_data'))
{
    function get_user_session_in_data($column){
        $CI =& get_instance();
        $login_data = $CI->session->userdata(WEBSITE_USER_SESSION);
        if($login_data){
            return $login_data[$column];
        }else{
            return false;
        }
    }
}

if ( ! function_exists('user_is_login'))
{
    function user_is_login(){
        $CI =& get_instance();
        //print_r($CI->session->userdata(WEBSITE_USER_SESSION));die;
        if($CI->session->userdata(WEBSITE_USER_SESSION)){
            return true;
        }else{
            return false;
        }
    }
}

if ( ! function_exists('genarate_random_string'))
{
    function genarate_random_string($n = 8){
        $CI =& get_instance();
        $generator = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
        $result = "";  
        for ($i = 1; $i <= $n; $i++) { 
            $result .= substr($generator, (rand()%(strlen($generator))), 1); 
        }
        return $result;
    }
}



if ( ! function_exists('post_curl'))
{
    function post_curl($request_name,$params = "",$token=""){
        // print_r($params); die();
        $CI =& get_instance();
        
        if (!empty($params) || $params != "") {
            $encoded_params = openssl_encrypt(json_encode($params), ENC_METHOD, SECRET, 0, IV);
        }

        // print_r($encoded_params); die();
       
        $token = (isset($token) && $token != "") ? $token : base64_decode(get_user_session_in_data('token'));
        
        if ($token != '') {
            $token = openssl_encrypt($token, ENC_METHOD, SECRET, 0, IV);
        }
        // echo $token;die;
        $lang = ($CI->session->userdata("language")!=null &&  $CI->session->userdata("language")!="") ? $CI->session->userdata("language"): "english";
        
        if($lang=="english"){
            $lang="en";
        }else if($lang=="arabic"){
            $lang="ar";
        }else{
            $lang="en";
        }

        $curr = ($CI->session->userdata("currency")!=null &&  $CI->session->userdata("currency")!="") ? $CI->session->userdata("currency"): "Dollar";
        
        if($curr=="Dollar"){
            $curr="USD";
        }else if($curr=="SAR"){
            $curr="SAR";
        }else{
            $curr="USD";
        }

        // print_r($request_name); die;

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_PORT => API_PORT,
            CURLOPT_URL => API_URL.$request_name,  // change to API_URL API_URL_v2
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $encoded_params,
            CURLOPT_HTTPHEADER => array(
                'api-key: '.API_KEY,
                'token: '.$token,
                'accept_language:'.$lang,
                'currency:'.$curr, 
                'Content-Type: text/plain'
            ),
        ));

        $response = curl_exec($curl);
        // print_r($response);die;
        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $err = curl_error($curl);
        curl_close($curl);
        if ($err) {
            $response=['code'=>"-1", "message"=>$err];
            redirect('admin/login','');
            return $response;
        } else {
            if($httpcode == 401){
                $CI->session->unset_userdata(WEBSITE_USER_SESSION);
                $response=['code'=>"-1", "message"=>""];
                redirect('admin/login','');
                return $response;
            }else{
                return json_decode(openssl_decrypt($response, ENC_METHOD, SECRET, 0, IV), true);
            }
        }
    }
}


if ( ! function_exists('get_curl'))
{
    function get_curl($request_name,$token=""){
        $CI =& get_instance();
        $token = (isset($token) && $token != "") ? $token : base64_decode(get_user_session_in_data('token'));
        $token = openssl_encrypt($token, ENC_METHOD, hash('sha256', SECRET), 0, IV);
        
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => API_URL.$request_name,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'api-key: '.API_KEY,
                'access_token: '.$token,
                'Content-Type: text/plain'
            ),
        ));

        $response = curl_exec($curl);
        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {
            $response=['code'=>"-1", "message"=>$err];
            return $response;
        } else {
            if($httpcode == 401){
                $CI->session->unset_userdata(WEBSITE_USER_SESSION);
                $response=['code'=>"-1", "message"=>""];
                return $response;
            }else{
                return json_decode(openssl_decrypt($response, ENC_METHOD, hash('sha256', SECRET), 0, IV), true);
            }
        }
    }
}

?>
