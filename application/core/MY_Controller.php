<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class MY_Controller extends CI_Controller {
    
    function __construct() {
        parent::__construct();
        $this->load->model('common','',TRUE);


            // if($this->uri->segment(1) == 'website' && ($this->uri->segment(2) == 'inventor' || $this->uri->segment(2) == 'sponsor' || $this->uri->segment(2) == 'clan') ){
            //     if ($this->session->userdata('user_info')['token'] == '' || empty($this->session->userdata('user_info')['token'])){
            //         redirect('website/user/login','');
            //     }
            // }

            // if($this->uri->segment(1) == 'website' && $this->uri->segment(2) == 'user' && $this->uri->segment(3) == 'register_user'){
            //     if ($this->session->userdata('register_user_access') == '' || empty($this->session->userdata('register_user_access'))){
            //         redirect('website/user/login','');
            //     }
            // }

            // if($this->uri->segment(1) == 'website' && $this->uri->segment(2) == 'user' && ($this->uri->segment(3) == 'who_r_u' || $this->uri->segment(3) == 'pick_categories' || $this->uri->segment(3) == 'bank_detail' || $this->uri->segment(3) == 'sponsorship_type' || $this->uri->segment(3) == 'reset_password' )){
            //     if (empty($this->session->userdata('user_info')['token']) && empty($this->session->userdata('token'))){
            //         redirect('website/user/login','');
            //     }
            // }

            if($this->uri->segment(1) == 'website' && ($this->uri->segment(2) == 'customer' || $this->uri->segment(2) == 'owner') ){
                if ($this->session->userdata('get_user')['token'] == '' || empty($this->session->userdata('get_user')['token'])){
                    redirect('website/user/login','');
                }
            }

            if($this->uri->segment(1) == 'website' && $this->uri->segment(2) == 'user' && $this->uri->segment(3) == 'otp') {
                if ($this->session->userdata('set_user') == '' || empty($this->session->userdata('set_user'))){
                    redirect('website','');
                }
            }

            if($this->uri->segment(1) == 'website' && $this->uri->segment(2) == 'user' && $this->uri->segment(3) == 'reset_password') {
                if ($this->session->userdata('forgot_otp_verify') == '' || empty($this->session->userdata('forgot_otp_verify'))){
                    redirect('website/user/login','');
                }
            }

            if($this->uri->segment(1) == 'website' && $this->uri->segment(2) == 'user' && $this->uri->segment(3) == 'forgot_otp') {
                if (($this->session->userdata('token') == '' || empty($this->session->userdata('token'))) && ($this->session->userdata('otp') == '' || empty($this->session->userdata('otp'))) && ($this->session->userdata('forgot_email') == '' || empty($this->session->userdata('forgot_email')))){
                    redirect('website/user/forgot_password','');
                }
            }


            if($this->uri->segment(1) == 'admin'){
                if ($this->session->userdata('admin_id') == ''){
                    redirect('admin/login/signin', 'refresh');
                }
                if ($this->session->userdata('admin_login') == '0'){
                    redirect('admin/lock', 'refresh');
                }

                    if ($this->session->userdata('role') == 'A') {
                
                        $admin_status = $this->db->where('id', $this->session->userdata('admin_id'))->get('tbl_admin')->row_array();
            
                        if ($admin_status['status'] == 'Inactive') {
                            $msg = 'Account Inactive';
                            $this->session->set_flashdata('error_msg', $msg);
            
                            redirect('admin/login/logout', 'refresh');
                        }
                        if ($admin_status['status'] == 'Deleted') {
                            $msg = 'Account Deleted';
                            $this->session->set_flashdata('error_msg', $msg);
            
                            redirect('admin/login/logout', 'refresh');
                        }
                    }
            }
            $this->site_name = APP_NAME;
            $this->load->language('rest_controller', 'english');
            $this->config->set_item('language','english');  
            $this->itemsPerPage = 12;
            
            if(!empty($this->session->userdata('web_timezone')))
            {
                $this->timezone = $this->session->userdata('web_timezone');
                $this->currentdate = $this->common->date_convert(date('Y-m-d H:i:s'), $this->timezone, 'Y-m-d');
                $this->currentdatetime = $this->common->date_convert(date('Y-m-d H:i:s'), $this->timezone, 'Y-m-d H:i:s');
                $this->timezone_offset = $this->common->get_timezone_offset($this->timezone, $this->currentdatetime);
            }

    }

    function send_email($template_name,$subject,$user_data) {
        $currentdatetime = date('YmdHis');
        $this->load->library('email');
        $this->email->from(FROM_EMAILl, $this->site_name);
        $this->email->to($user_data['email']);
        $this->email->subject($this->site_name.' - '.$subject);
        $message = $this->load->view('email/'.$template_name,$user_data,TRUE);
        $this->email->message($message);

        $this->email->set_mailtype("html");
        $this->email->set_header('X-Priority', '1');
        $this->email->send();
        return;
    }

    function send_bulk_email($template_name,$subject,$data,$emails) {
        $currentdatetime = date('YmdHis');
        $this->load->library('email');
        $this->email->from(FROM_EMAILl, $this->site_name);
        $this->email->to($emails);
        $this->email->subject($this->site_name.' - '.$subject);
        $message = $this->load->view('email/'.$template_name,$data,TRUE);
        $this->email->message($message);
        $this->email->set_mailtype("html");
        $this->email->set_header('X-Priority', '1');
        $this->email->send();
        return;
    }
}
