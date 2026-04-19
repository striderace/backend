<?php
error_reporting(E_ERROR);

use Aws\S3\S3Client;
use Aws\CloudFront\CloudFrontClient; 
use AWS\S3\Exception\S3Exception;
require 'vendor/autoload.php';
class Common extends CI_Model
{
    function __construct() {
        parent::__construct();
        $this->s3  = S3Client::factory([
                'region'            => 'ap-south-1', 
                'version'           => '2006-03-01',
                'signature_version' => 'v4',
                'credentials' => [
                    'key'    => BUCKET_KEY,
                    'secret' => BUCKET_SECRET,
                ]
        ]);
        $this->image_valid_formats = array('jpg', 'png', 'gif', 'bmp', 'jpeg', 'PNG', 'JPG', 'JPEG', 'GIF', 'BMP','mp4');
    }

    /*
    ** Function to get data from specific table with specific condotion
    */
    function get_tbl_rowdata_by_params($table, $select, $where)
    {
        $this->db->select($select);
        $this->db->from($table);
        $this->db->where($where);
        $query = $this->db->get();
        if($query->num_rows() > 0)
        {
            return $query->row_array();
        }
        else
        {
            return array();
        }
    }

    /*
    ** Function to get data from specific table with specific condotion
    */
    function get_tbl_arraydata_by_params($table, $select, $where)
    {
        $this->db->select($select);
        $this->db->from($table);
        $this->db->where($where);
        $query = $this->db->get();
        if($query->num_rows() > 0)
        {
            return $query->result_array();
        }
        else
        {
            return array();
        }
    }
    
    /*
    ** Upload image in S3 Bucket
    */
    function uploadImageS3($files, $upload_path)
    {
        // print_r($upload_path);die;
        $s3_path = $upload_path;
        $tmp_file = explode('.',$files['name']);
        $file_ext = end($tmp_file);
        if(in_array($file_ext,$this->image_valid_formats) && !empty($files['name']))
        {
            
            $image_name = random_string('numeric', 5).strtotime(date("Ymd his")).".". $file_ext;
            // print_r($image_name);
            try 
            {
                // print_r($files['tmp_name']);die;
                $this->s3->putObject([
                    'Bucket'    => BUCKET_NAME,
                    'Key'       => $s3_path.$image_name,
                    'SourceFile' => $files['tmp_name'],
                    'ServerSideEncryption' => 'AES256',
                    'ACL'       => 'public-read'
                ]);

                return $image_name;
                
            } 
            catch (S3Exception $e) 
            {
                echo $e->getMessage();
                die;
                // This dumps any modeled response data, if supported by the service
                // Specific members can be accessed directly (e.g. $e['MemberName'])
                

                return array('status' => false, 'error' => "Failed to upload in s3 bucket");
            }
        }
    }
    // /*
    // ** Upload image in S3 Bucket
    // */
    // function uploadImageS3($files, $upload_path)
    // {
    //     // print_r($upload_path);die;
    //     $s3_path = $upload_path;
    //     $tmp_file = explode('.',$files['name']);
    //     $file_ext = end($tmp_file);
    //     if(in_array($file_ext,$this->image_valid_formats) && !empty($files['name']))
    //     {
            
    //         // $image_name = random_string('numeric', 5).strtotime(date("Ymd his")).".". $file_ext;

    //         $image_name= 'homeytest.png';

    //         // print_r($image_name);
    //         try 
    //         {
    //             // print_r($files['tmp_name']);die;
    //             $puts3 = $this->s3->putObject([
    //                 'Bucket'    => BUCKET_NAME,
    //                 'Key'       => $s3_path.$image_name,
    //                 'SourceFile' => $files['tmp_name'],
    //                 'ServerSideEncryption' => 'AES256',
    //                 // 'ACL'       => 'public-read'
    //             ]);

    //             // echo "<pre>";
    //             // print_r($puts3);
    //             // print_r($image_name); 
    //             $this->call_invalidate('E1DU9CRPHCZD93',random_string('numeric', 5),['/admin/static/'.$image_name.'*']);

    //             return $image_name;
                
    //         } 
    //         catch (S3Exception $e) 
    //         {
    //             echo $e->getMessage();
    //             die;
    //             // This dumps any modeled response data, if supported by the service
    //             // Specific members can be accessed directly (e.g. $e['MemberName'])
                

    //             return array('status' => false, 'error' => "Failed to upload in s3 bucket");
    //         }
    //     }
    // }

    function call_invalidate($distributionId ,$callerReference ,$paths){       
            try {
                $cloudFrontClient = new Aws\CloudFront\CloudFrontClient([
                    'credentials' => [
                        'key'    => BUCKET_KEY,
                        'secret' => BUCKET_SECRET,
                    ],
                    'version' => 'latest',
                    'region' => 'me-south-1'
                ]);

                $result = $cloudFrontClient->createInvalidation([
                    'DistributionId' => $distributionId,
                    'InvalidationBatch' => [
                        'CallerReference' => $callerReference,
                        'Paths' => [
                            'Items' => $paths,
                            'Quantity' => 1,
                        ],
                    ]
                ]);

            $message = '';

            // echo "<pre>";
            // print_r($result); die;

            if (isset($result['Location']))
            {
                $message = 'The invalidation location is: ' . 
                    $result['Location'];
            }

            $message .= ' and the effective URI is ' . 
                $result['@metadata']['effectiveUri'] . '.';

            return $message;
        } catch (AwsException $e) {
            return 'Error: ' . $e->getAwsErrorMessage();
        }
    }
    /*
    * Upload multiple images in S3
    */
    function uploadMultipaleImageS3($filename,$upload_path)
    {
        $s3_path = $upload_path;
        $image_array=array();
        for ($i=0; $i <= count($filename['name']) ; $i++) 
        { 
            $tmp_file = explode('.',$filename['name'][$i]);
            $file_ext = end($tmp_file);
            if(in_array($file_ext,$this->image_valid_formats) && !empty($filename['name'][$i]))
            {
                $image_name = random_string('numeric', 5).strtotime(date("Ymd his")).".". $file_ext;
                try 
                {
                    $this->s3->putObject([
                        'Bucket'    => BUCKET_NAME,
                        'Key'       => $s3_path.$image_name,
                        'SourceFile' => $filename['tmp_name'][$i],
                        'ServerSideEncryption' => 'AES256',
                        'ACL'       => 'public-read'
                    ]);
                    $image_array[] = $image_name;
                } 
                catch (S3Exception $e) 
                {
                    return array('status' => false, 'error' => "Failed to upload in s3 bucket");
                }
            }
        }
        return $image_array;
    }

    /*
    ** Upload image in S3 Bucket
    */
    function uploadImageS3_thumb($files, $upload_path)
    {
        $tmp_file = explode('.',$files['name']);
        $file_ext = end($tmp_file);
        $image_name = random_string('numeric', 5).strtotime(date("Ymd his")).".". $file_ext;

        $config['upload_path'] = './assets/upload/'.$upload_path.'/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        $config['file_name'] = $image_name;

        // print_r($config['upload_path'].'thumb');

        $this->upload->initialize($config);
        if($this->upload->do_upload('files'))
        {   
            //Remove old file
            //$this->removeImage($old_profile_image, $upload_path);

            $w = $this->upload->data();
            $tmp_file = explode('.',$files['name']);
            $file_ext = end($tmp_file);
            $config = array(
            'image_library'  => 'gd2',
            'new_image'      => $config['upload_path'].'thumb/',
            'source_image'   => $config['upload_path'].$w['file_name'],
            'maintain_ratio' => TRUE,
            'thumb_marker'   => '',
            'create_thumb'   => TRUE ,
            'width'          => 150,
            'height'         => 150 
            );
            $this->load->library('image_lib'); // add liberary
            $this->image_lib->initialize($config);
            $this->image_lib->resize();

            if(is_file($config['upload_path']))
            {
                chmod('./assets/upload/'.$upload_path.'thumb/'.$image_name, 777); ## this should change the permissions
            }
            
            $s3_path = $upload_path;
            try 
            {
                $this->s3->putObject([
                    'Bucket'    => BUCKET_NAME,
                    'Key'       => $s3_path.$image_name,
                    'SourceFile' => $files['tmp_name'],
                    'ServerSideEncryption' => 'AES256',
                    'ACL'       => 'public-read'
                ]);
                
                $this->s3->putObject([
                    'Bucket'    => BUCKET_NAME,
                    'Key'       => $s3_path.'thumb/'.$image_name,
                    'SourceFile' => './assets/upload/'.$upload_path.'thumb/'.$image_name,
                    'ServerSideEncryption' => 'AES256',
                    'ACL'       => 'public-read'
                ]);
                $thumb = './assets/upload/'.$upload_path.'thumb/'.$image_name;
                $img   = './assets/upload/'.$upload_path.$image_name;
                $this->removeImage($thumb, $img);

                return $image_name;
                
            } 
            catch (S3Exception $e) 
            {
                return array('status' => false, 'error' => "Failed to upload in s3 bucket");
            }

            return $uploaded_image;
        }
        else
        {
            print_r($this->upload->display_errors());
            die();
            return array('status' => false, 'error' => strip_tags($this->upload->display_errors()));;
        }
    }

    /*
    * Remove org & thumb image on specific path
    */
    function removeImage($thumb,$image)
    { 
        //Remove uploaded images
        if(!empty($thumb) && file_exists($thumb))
            unlink($thumb);
        if(!empty($image) && file_exists($image))
            unlink($image);  
    }

    /*
    * Remove old file from s3
    */
    function removeImageS3($filename){
        try {
            $this->s3->deleteObject([
                'Bucket' => BUCKET_NAME,
                'Key' => $filename,
            ]);
        } catch (S3Exception $e) {
            echo $e->getMessage() . "\n";
        }
    }

    /*
    * function to add data into specific table
    */
    function add_data($table,$params)
    {
        $this->db->insert($table,$params);
        return $this->db->insert_id();
    }

     /*
     * function to delete tbl_likes
     */
    function delete_data($table,$where)
    {
        $this->db->delete($table,$where);
    }

    /*
     * function to update data
     */
    function update_data($table,$where,$params)
    {
        $this->db->where($where);
        $this->db->update($table,$params);
    }


    /*========================== Settings =========================*/
    /*
     * Get settings list
    */
    function get_setting_list()
    { 
        $setting_list = $this->db->get_where('tbl_settings')->result_array();
        $settings = array();
        foreach ($setting_list as $settingkey => $settingvalue) {
            $settings[$settingvalue['attribute_name']] = $settingvalue['attribute_value'];
        }
        return $settings;
    }

    /*
     * Get settings data
    */
    function get_setting_data($attribute_name)
    { 
        return $this->db->get_where('tbl_settings',array('attribute_name'=>$attribute_name))->row_array();
    }  
    
    /*
     * function to update tbl_settings
     */
    function update_settings($attribute_name, $value)
    {
        $this->db->where('attribute_name',$attribute_name);
        $this->db->update('tbl_settings',array("attribute_value" => $value));
    } 
    /*========================== Settings =========================*/
   
    /*Generate random string code*/
    function generateRandomString($length = 10) 
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }

    /*Get time in min, days and week*/
    function time_elapsed_string($datetime, $full = false) {
        $now = new DateTime;
        $ago = new DateTime($datetime);
        $diff = $now->diff($ago);

        $diff->w = floor($diff->d / 7);
        $diff->d -= $diff->w * 7;

        $string = array(
            'y' => 'year',
            'm' => 'month',
            'w' => 'week',
            'd' => 'day',
            'h' => 'hour',
            'i' => 'minute',
            's' => 'second',
        );
        foreach ($string as $k => &$v) {
            if ($diff->$k) {
                $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
            } else {
                unset($string[$k]);
            }
        }

        if (!$full) $string = array_slice($string, 0, 1);
        return $string ? implode(', ', $string) . ' ago' : 'just now';
    }

     /*
     * Date convert on specific timezone.
    */
    function date_convert($date, $timezone, $dateformat, $localtimezone = "") // , $localtimezone = ""
    {
        // print_r($date);
        // print_r($timezone);
        // print_r($dateformat); die();
        if(!empty($localtimezone)){
            date_default_timezone_set($localtimezone);
        }

        if($date == '0000-00-00 00:00:00')
            return $date;
        $date = new DateTime($date);
        $date->setTimezone(new DateTimeZone($timezone));
        return $date->format($dateformat);
    }

    /*
     * Get time zone offset
    */
    function get_timezone_offset($timezone, $date) 
    {
        $date = new DateTime($date);
        $date->setTimezone(new DateTimeZone($timezone));
        return $date->format('P');
    }

    /*
    * Get two date diffrence in day
    */
    function get_two_date_diff_in_days($start_date, $end_date)
    {
        $earlier = new DateTime($start_date);
        $later = new DateTime($end_date);

        return $later->diff($earlier)->format("%a");
    }

    function do_pagination($url,$total_rows,$per_page,$uri_segment){

        $config                     = array();
        $config['first_link'] = false;
        $config['last_link'] = false;
        $config["base_url"]         = site_url().$url;
        $config["total_rows"]       = $total_rows;
        $config["per_page"]         = $per_page;
        $config["uri_segment"]      = $uri_segment;
        
        $config['full_tag_open'] = '<ul class="pagination">';
        $config['full_tag_close'] = '</ul>';
         
        $config['next_link'] = 'Next';
        $config['next_tag_open'] = '<li class="page-link">';
        $config['next_tag_close'] = '</li>';

        $config['prev_link'] = 'Previous';
        $config['prev_tag_open'] = '<li class="page-link">';
        $config['prev_tag_close'] = '</li>';

        $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
        $config['cur_tag_close'] = '</a></li>';

        $config['num_tag_open'] = '<li class="page-item page-link">';
        $config['num_tag_close'] = '</li>';

        $this->pagination->initialize($config);
    }


    /*
     * function to get count
     */
    function count($table){
        $this->db->from($table);
        return $this->db->count_all_results();
    }
    /*
     * function to get count
     */
    function count_where_condition($table,$where){
        $this->db->from($table);
        $this->db->where($where);
        return $this->db->count_all_results();
    }


    /*
     * function to get country name
     */
    function get_countrylist(){
        $this->db->select("*");
        $this->db->from("tbl_country");
        $this->db->where("status","Active");
        $this->db->order_by("name","asc");
        $query = $this->db->get();
        if($query->num_rows() > 0)
        {
            return $query->result_array();
        }
        else
        {
            return array();
        }
    }

    /*
     * Send Registration mail mail with email and password
    */
    function SendRegiatrationMail($data)
    {   
        $this->load->library('email');
        $this->email->from(ADMIN_EMAIL, 'Admin');
        $this->email->to($data['email']);
        $this->email->subject(APP_NAME.' Application Registration');
        
        $message = $this->load->view('admin/emails/signup_email', $data, TRUE);
        $this->email->message($message);

        $this->email->set_mailtype("html");
        $this->email->set_header('X-Priority', '1');
        $this->email->set_header('From', ADMIN_EMAIL);
        
        if($this->email->send())
            return true;
        else
            return false;
    }

    /*
    ** Send notification
    */
    function send_notification($params,$lang){
        $encoded_params = openssl_encrypt(json_encode($params), ENC_METHOD, SECRET, 0, IV);
        
        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_PORT => API_PORT,
          CURLOPT_URL => API_URL."general/send_notification",
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => "",
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 30,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => "POST",
          CURLOPT_POSTFIELDS => $encoded_params,
          CURLOPT_HTTPHEADER => array(
            "Content-Type: text/plain",
            "accept-language: ".$lang,
            "api-key: ".API_KEY,
          ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);
        if ($err) {
            $response = '{"code":"1","message":'.$err.'}';
            return json_decode($response,true);
        } else {
            return json_decode(openssl_decrypt($response, ENC_METHOD, SECRET, 0, IV), true);
        }
    }


    /*
    ** Call api
    */
    function call_api($params){
        $encoded_params = openssl_encrypt(json_encode($params), ENC_METHOD, SECRET, 0, IV);
        
        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_PORT => API_PORT,
          CURLOPT_URL => API_URL."hotel_owner/update_property", /// change api url to v1 client feedback
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => "",
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 30,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => "POST",
          CURLOPT_POSTFIELDS => $encoded_params,
          CURLOPT_HTTPHEADER => array(
            "Content-Type: text/plain",
            "accept-language: en",
            "api-key: ".API_KEY,
          ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);
        if ($err) {
            $response = '{"code":"1","message":'.$err.'}';
            return json_decode($response,true);
        } else {
            return json_decode(openssl_decrypt($response, ENC_METHOD, SECRET, 0, IV), true);
        }
    }

    function date_convert_UTC($date, $tz_from, $dateformat) {
        /* echo $date;
         echo 'timezone';
         echo $tz_from;
         echo 'timezone';
         echo $dateformat;*/
          $tz_to = 'UTC';
          $dt = new DateTime($datetime, new DateTimeZone($tz_from));
       $dt->setTimeZone(new DateTimeZone($tz_to));
       return $dt->format($dateformat);
 
        /* $tz_to = 'UTC';
         $dt = new DateTime(trim($date, '"'), new DateTimeZone($tz_from));
         $dt->setTimeZone(new DateTimeZone($tz_to));
         $dt->format($dateformat);
        // echo $dt->format($dateformat);die;
         return $dt->format($dateformat);*/
     }

     public function do_upload(){
        $config['upload_path']          = './assets/uploads/admin/';
        $config['allowed_types']        = 'gif|jpg|png|jpeg';
        $config['max_size']             = 1000000;
        $config['file_name']            = strtotime(date("Ymd his"));
        $this->load->library('upload', $config);
        if ( ! $this->upload->do_upload('profile_image'))
        {
                return array('error' => $this->upload->display_errors());
        }
        else
        {
                return array('upload_data' => $this->upload->data());
        }
    }


    /*
    *Date convert on specific timezone.
    */
    function date_timezone_convert($date,$dateformat,$timezone=NULL) {

        // print_r($date);
        // print_r($timezone);
        // print_r($dateformat); die();

        $timezone=!empty($timezone) ? $timezone : 'UTC';

        if($date == '0000-00-00 00:00:00')
            return $date;
        
        $date = new DateTime($date);
        $date->setTimezone(new DateTimeZone($timezone));
        return $date->format($dateformat);
    }


    /* number convert */
    function number_convert($number)
    {
        $abbrevs = [12 => 'T', 9 => 'B', 6 => 'M', 3 => 'K', 0 => ''];

        foreach ($abbrevs as $exponent => $abbrev) {
            if (abs($number) >= pow(10, $exponent)) {
                $display = $number / pow(10, $exponent);
                // $decimals = ($exponent >= 3 && round($display) < 100) ? 1 : 0;
                // $number = number_format($display, $decimals);
                $number =number_format((float)$display, 2, '.', '');
                $number =$number.$abbrev;
                break;
            }
        }

        return $number;
    }

    /* rating convert */
    function rating_convert($number)
    {
        $abbrevs = [12 => 'T', 9 => 'B', 6 => 'M', 3 => 'K', 0 => ''];

        foreach ($abbrevs as $exponent => $abbrev) {
            if (abs($number) >= pow(10, $exponent)) {
                $display = $number / pow(10, $exponent);
                // $decimals = ($exponent >= 3 && round($display) < 100) ? 1 : 0;
                // $number = number_format($display, $decimals);
                $number =number_format((float)$display, 1, '.', '');
                $number =$number.$abbrev;
                break;
            }
        }

        return $number;
    }

    /* number convert int */
    function int_convert($number)
    {
        $abbrevs = [12 => 'T', 9 => 'B', 6 => 'M', 3 => 'K', 0 => ''];

        foreach ($abbrevs as $exponent => $abbrev) {
            if (abs($number) >= pow(10, $exponent)) {
                $display = $number / pow(10, $exponent);
                // $decimals = ($exponent >= 3 && round($display) < 100) ? 1 : 0;
                // $number = number_format($display, $decimals);
                $number =number_format((float)$display, 0, '.', '');
                $number =$number.$abbrev;
                break;
            }
        }

        return $number;
    }

    /* admin permission */
     function get_admin_permission($admin_id, $id)
    {
        $this->db->select('rsp.*');
        $this->db->from('tbl_role_section_permission rsp');
        // $this->db->join('tbl_role_section_permission rsp', 'a.id=rsp.user_id', 'left');
        $this->db->where('rsp.user_id', $admin_id);
        // $this->db->where($where);
        $this->db->where('role_id', $id);
       
        $query = $this->db->get();
       
        if ($query->num_rows() >= 1) {
            return $query->row_array();
        } else {
            return null;
        }
    }


    /*
    * Function to send mail
    */
    function send_mail($to, $subject, $message)
    {
        $this->load->library('email');
        $config = array(
            'protocol'  => 'smtp',
            'smtp_host' => 'smtp.gmail.com',
            'smtp_port' => 587,
            'smtp_user' => 'mailto:hlis.infosystem@gmail.com',
            'smtp_pass' => 'jalaekjbkvswesci',
            'mailtype'  => 'html',
            'charset'   => 'utf-8',
            "newline"   => "\r\n",
            'starttls'  => true,
            'smtp_crypto' => 'tls'
        );
        $this->email->set_crlf("\r\n");
        $this->email->initialize($config);
        $this->email->from('hlis.infosystem@gmail.com', APP_NAME);
        $this->email->to($to);
        $this->email->subject($subject);
        $this->email->message($message);
        $this->email->set_header('X-Priority', '1');
        if ($this->email->send()) {
            return true;
        } else {
            return false;
        }
    }

    /*
    * Get Earning
    */
    function get_earning($curr){
        $this->db->select("IF((SUM(IF('".$curr."'='USD',(IF(currency = 'USD',(admin_earning),(admin_earning/rate))),(IF(currency = 'SAR',(admin_earning),(admin_earning*rate))))) != ''),(SUM(IF('".$curr."'='USD',(IF(currency = 'USD',(admin_earning),(admin_earning/rate))),(IF(currency = 'SAR',(admin_earning),(admin_earning*rate)))))),0) as total_earning");
        $this->db->from('my_earning');
        $query = $this->db->get();
       
        if ($query->num_rows() >= 1) {
            return $query->row_array();
        } else {
            return null;
        }
    }

    /*
    * Get Online Payment
    */
    function get_online_payment($curr){
        $this->db->select("IF((SUM(IF('".$curr."'='USD',(IF(currency = 'USD',(total_amount),(total_amount/rate))),(IF(currency = 'SAR',(total_amount),(total_amount*rate))))) != ''),(SUM(IF('".$curr."'='USD',(IF(currency = 'USD',(total_amount),(total_amount/rate))),(IF(currency = 'SAR',(total_amount),(total_amount*rate)))))),0) as total_online_payment");
        $this->db->from('tbl_booking');
        $this->db->where('is_active','1');
        $this->db->where('booking_status','Completed');
        $this->db->where('payment_type !=','Cash');
        $query = $this->db->get();
       
        if ($query->num_rows() >= 1) {
            return $query->row_array();
        } else {
            return null;
        }
    }

    /*
    * Get Offline Payment
    */
    function get_offline_payment($curr){
        $this->db->select("IF((SUM(IF('".$curr."'='USD',(IF(currency = 'USD',(total_amount),(total_amount/rate))),(IF(currency = 'SAR',(total_amount),(total_amount*rate))))) != ''),(SUM(IF('".$curr."'='USD',(IF(currency = 'USD',(total_amount),(total_amount/rate))),(IF(currency = 'SAR',(total_amount),(total_amount*rate)))))),0) as total_offline_payment");
        $this->db->from('tbl_booking');
        $this->db->where('is_active','1');
        $this->db->where('booking_status','Completed');
        $this->db->where('payment_type','Cash');
        $query = $this->db->get();
       
        if ($query->num_rows() >= 1) {
            return $query->row_array();
        } else {
            return null;
        }
    }


    /* get_s3Iamge */
    function get_s3Iamge(){
        $tempSave = 'admin/450391680257245.png';

        return $this->s3->getObject([
             'Bucket' => BUCKET_NAME,
             'Key'    => $tempSave,
             // 'SaveAs' => $tempSave,
        ]);
    }

}
