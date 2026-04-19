<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends MY_Controller {

	private $view_folder = 'admin/profile/';
	function __construct(){
        parent::__construct();
        $this->load->model('admin/profile_model','',TRUE);
    }

	//edit profile
    function edit_profile()
    {  
        // $image = $this->common->get_s3Iamge();
        // echo "<pre>";
        // $stream = $image->get('stream');
        // $content = file_get_contents($stream);
        // print_r($content); die;

        $admin_data = $this->profile_model->get_admin($this->session->userdata('admin_id'));
        if(!empty($this->input->post('edit_profile')) && $this->input->post('edit_profile') == 'update')
        {   
            $profile_image = basename($admin_data['profile_image']);
            if (!empty($_FILES['profile_image']) && $_FILES['profile_image']['size'] > 0) {   
                $profile_image = $this->common->uploadImageS3($_FILES['profile_image'],"admin/");
            }
            if(isset($profile_image['status']) && $profile_image['status'] == false){  
                $data['error_msg'] = $profile_image['error']; 
                $data['result'] = $this->input->post(); 
                $this->load->view($this->view_folder.'edit_profile',$data);
            } 
            else
            {
                $this->form_validation->set_rules('name','name','required|xss_clean');
                $this->form_validation->set_rules('email', 'Email', 'required|xss_clean');
                $this->form_validation->set_rules('country_code', 'Country Code', 'required|xss_clean');
                $this->form_validation->set_rules('phone','Phone','required|xss_clean');
                $this->form_validation->set_rules('address', 'Address', 'required|trim|xss_clean');
                $this->form_validation->set_rules('latitude', 'Latitude', 'required|trim|xss_clean');
                $this->form_validation->set_rules('longitude', 'Longitude', 'required|trim|xss_clean');
                // $this->form_validation->set_rules('bank_name', 'bank_name', 'required|trim|xss_clean');
                // $this->form_validation->set_rules('account_number', 'account_number', 'required|trim|xss_clean');
                // $this->form_validation->set_rules('account_holder_name', 'account_holder_name', 'required|trim|xss_clean');
                // $this->form_validation->set_rules('iban_number', 'iban_number', 'required|trim|xss_clean');
                $this->form_validation->set_error_delimiters('<div class="error">', '</div>');
                if($this->form_validation->run())   
                {   
                    $params = array(
                        'name' => $this->input->post('name'),
                        'email' => $this->input->post('email'),
                        'country_code' => $this->input->post('country_code'),
                        'phone' => $this->input->post('phone'),
                        'address' => $this->input->post('address'),
                        'latitude' => $this->input->post('latitude'),
                        'longitude' => $this->input->post('longitude'),
                        'bank_name' => $this->input->post('bank_name'),
                        'account_number' => $this->input->post('account_number'),
                        'account_holder_name' => $this->input->post('account_holder_name'),
                        'iban_number' => $this->input->post('iban_number'),
                        'nagad' => $this->input->post('nagad'),
                        'bkash' => $this->input->post('bkash'),
                        'usdt' => $this->input->post('usdt'),
                        'btc' => $this->input->post('btc'),
                        'eth' => $this->input->post('eth'),
                        'today_price' => $this->input->post('today_price'),
                        'profile_image' => $profile_image
                    );  

                    // print_r($params); die;
                    //If password change
                    if(!empty($this->input->post('password'))){
                        $params['password'] =openssl_encrypt($this->input->post('password'), ENC_METHOD, SECRET, 0, IV);
                    }

                    // $image = $this->common->get_s3Iamge();

                    // update profile image name
                    $this->session->set_userdata('admin_profile_image', IMAGE_ADMIN.$profile_image);
                    
                   
                   
                    //update admin details
                    $this->common->update_data('tbl_admin',array('id'=>$this->session->userdata('admin_id')),$params);

                    $this->session->set_flashdata('success_msg', 'Profile updated successfully.');
                    $this->session->set_userdata('admin_name', $this->input->post('name'));
                    $this->session->set_userdata('admin_email', $this->input->post('email'));
                    redirect('admin/profile/edit_profile/');
                }
                else
                {
                    $data['result'] = $this->input->post();
                    $this->load->view($this->view_folder.'edit_profile',$data);
                }
            }
        }
        else
        {
            $data['result'] = $admin_data;
            $this->load->view($this->view_folder.'edit_profile',$data);
        }
    }

    /*
     * set timezone for browser
    */
    function set_timezone()
    {
        if($this->session->userdata('web_timezone') == ''){
            $this->session->set_userdata('web_timezone',$this->input->get('timezone'));  
            echo "success";  
        }
        else{
            echo "already set";
        }
    }
}
