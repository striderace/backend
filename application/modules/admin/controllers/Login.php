<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

	private $view_folder = 'admin/login/';
	function __construct(){
        parent::__construct();
        $this->load->model('admin/login_model');
    }

    /*Load login page*/
	function index(){
        if($this->session->userdata('admin_id')){
            redirect('admin/dashboard','refresh');
        }
		$this->load->view($this->view_folder.'signin');
	}

    /*
    * Request for login
    */
	function signin(){ 
        if($this->session->userdata('admin_id')){
            redirect('admin/dashboard','refresh');
        }

        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|xss_clean');
        $this->form_validation->set_rules('password', 'Password', 'trim|required|xss_clean');
        
        if($this->form_validation->run() == FALSE){
            $this->load->view($this->view_folder.'signin');
        }
        else{
            $result = $this->login_model->login($this->input->post('email'), $this->input->post('password'));

            if($result){
                if($result->status == 'Active'){

                    if (!empty($this->input->post('remember')) && $this->input->post('remember') == '1'){
                        $email_cookie = array(
                            'name'   => 'remember_me',
                            'value'  => $this->input->post('email'),
                            'expire' => '86400',
                            );
                        $this->input->set_cookie($email_cookie);
                        $pwd_cookie = array(
                            'name'   => 'remember_me_p',
                            'value'  => $this->input->post('password'),
                            'expire' => '86400',
                            );
                        $this->input->set_cookie($pwd_cookie);
                    } 
                    else{
                        $reminder_me = $this->input->cookie('remember_me',TRUE);
                        if(isset($reminder_me) && !empty($remember_me))
                            delete_cookie('remember_me'); 

                        $reminder_me_p = $this->input->cookie('remember_me_p',TRUE);
                        if(isset($reminder_me_p) && !empty($reminder_me_p))
                            delete_cookie('remember_me_p'); 
                    }
                    /*Check this web timezone get or not*/
                    if(empty($this->session->userdata('web_timezone')))
                    {
                        $this->session->set_flashdata('error_msg','Sorry! We are unable to find your Timezone');
                        redirect('admin/login/', '');;
                    }

                    $this->session->set_userdata('admin_id', $result->id);
                    $this->session->set_userdata('admin_name', $result->name);
                    $this->session->set_userdata('admin_profile_image', $result->profile_image);
                    $this->session->set_userdata('admin_email', $result->email);
                    $this->session->set_userdata('role', $result->role);
                    $this->session->set_userdata('admin_login', '1'); 
                	$this->common->update_data("tbl_admin",array("id"=>$result->id),array("login"=>"Online"));
                    redirect('admin/dashboard', 'refresh');

                }else{
                    if($result->status == 'Inactive'){
                        $this->session->set_flashdata('error_msg','Your account is inactive by admin');
                        redirect('admin/login/', '');
                    }else{
                        $this->session->set_flashdata('error_msg','Something went wrong');
                        redirect('admin/login/', '');
                    }
                }
            }
            else{
                $this->session->set_flashdata('error_msg','Invalid email or password');
                redirect('admin/login/', '');
            }           
        }       
    }

    /*
    * Admin logout
    */
    function logout(){
    	$this->common->update_data("tbl_admin",array("id"=>$this->session->userdata('admin_id')),array("login"=>"Offline"));
        $this->session->unset_userdata('admin_id');
        $this->session->unset_userdata('admin_name');
        $this->session->unset_userdata('admin_profile_image');
        $this->session->unset_userdata('admin_email');
        $this->session->unset_userdata('admin_role');  
        $this->session->unset_userdata('admin_login');  
        /*$this->session->sess_destroy();*/
        redirect('admin/login/', '');
    }

    /*
    * Admin change password
    */
    function change_password(){
        if($this->session->userdata('admin_id')){
            redirect('admin/dashboard','refresh');
        }
        $AllPostData = $this->input->post();
        $this->form_validation->set_error_delimiters('<label class="form-errors">', '</label>');
        
        $this->form_validation->set_rules('old_password','user_code','required|trim');
        $this->form_validation->set_rules('new_password', 'password', 'required|trim');
        $this->form_validation->set_rules('confirm_password', 'password confirmation', 'required|trim|matches[new_password]');

        if ($this->form_validation->run() == FALSE){
            $this->session->set_flashdata('err_msg1','Please provide valid details');
            redirect($this->agent->referrer());
        }
        else{
            $id = $this->session->userdata('admin_id'); 
            $this->db->select('*');
            $this->db->from('tbl_admin');
            $this->db->where('id', $id);
            $this->db->where('password',md5($AllPostData['old_password']));
            $this->db->limit(1);
            $query = $this->db->get();
            if($query->num_rows() == 1){
                $data_array = array(
                    'password' => md5($this->input->post('new_password'))
                );
                $this->db->where('id',$id);
                $this->db->update('tbl_admin', $data_array);
                $this->session->set_flashdata('succ_msg1','Password changed successfully');
                redirect($this->agent->referrer());
            }
            else{
                $this->session->set_flashdata('err_msg1','Old password is incorrect');
                redirect($this->agent->referrer());
            }
        }
    }

    /*
     * set timezone for browser
    */
    function set_timezone()
    {
        if($this->session->userdata('admin_id')){
            redirect('admin/dashboard','refresh');
        }
        if($this->session->userdata('web_timezone') == ''){
            $this->session->set_userdata('web_timezone',$this->input->get('timezone'));  
            echo "success";  
        }
        else{
            echo "already set";
        }
    }
}
