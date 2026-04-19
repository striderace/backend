<?php
defined('BASEPATH') OR exit('No direct script access allowed');
// error_reporting(E_ERROR);

class User extends MY_Controller {

    private $view_folder = 'admin/user/';
    function __construct(){
        parent::__construct();
        //load user model
        $this->load->model('admin/user_model');
    }
    
    /*Default load*/
    function index(){
        $this->listing();
    }

	/*
    * Listing
    */   
    function listing(){
        $data = array();
        $data["user"] = $this->common->count_where_condition("tbl_user",array('status!='=>'Deleted'));

        $this->load->view($this->view_folder.'listing', $data);
    }

    /*
    ** User list
    */
    function ajax_list(){
        $list = $this->user_model->get_datatables();
        $admin_id=$this->session->userdata('admin_id');
        $role=$this->session->userdata('role');
        $user=$this->common->get_admin_permission($admin_id,'1');


        $data = array();
        foreach ($list as $row_data) {

            $row_data['image'] = '<a href="'.$row_data['profile_image'].'" class="image-popup"><img class="img-responsive img-circle img-thumbnail thumb-md" src='.$row_data['profile_image'].'  alt="'.$row_data['fullname'].'" title="'.$row_data['fullname'].'" width="50" height="50" ></a>';
            /*Check status*/
            if (($role == 'S') || ($user != null && $user['is_edit'] == '1')) 
            {
                if($row_data['status'] == 'Active')
                    $status = '<a href="javascript:;" onclick="change_status('.$row_data['id'].',true);" class="badge badge-green bg-green ">Active</a >';
                else if($row_data['status'] == 'Inactive')
                    $status = '<a href="javascript:;" onclick="change_status('.$row_data['id'].',false);" class="badge badge-warning bg-warning">Inactive</a >';
                else
                    $status = '<a href="javascript:;" onclick="change_status('.$row_data['id'].',false);" class="badge badge-red bg-red">Deleted</a >';
            }else{
                if($row_data['status'] == 'Active')
                    $status = '<a href="javascript:;" class="badge badge-green bg-green ">Active</a >';
                else if($row_data['status'] == 'Inactive')
                    $status = '<a href="javascript:;" class="badge badge-warning bg-warning">Inactive</a >';
                else
                    $status = '<a href="javascript:;" class="badge badge-red bg-red">Deleted</a >';
            }

                
                if (($role == 'S') || ($user != null && $user['is_view'] == '1')) 
                {
                    $action  = '<a href="'.site_url().'admin/user/view/'.base64_encode($row_data['id']).'" class="btn btn-raised waves-effect waves-float waves-light-blue m-l-5"><i class="zmdi zmdi-eye"></i></a>'; 
                }
                if (($role == 'S') || ($user != null && $user['is_remove'] == '1')) 
                {
                    $action .= '<a href="javascript:;" onclick="remove(' . $row_data['id'] . ');" class="btn btn-raised waves-effect waves-float waves-light-blue m-l-5"><i class="zmdi zmdi-delete"></i></a >'; 
                }
                if (($role == 'S') || ($user != null && $user['is_edit'] == '1')) 
                {
                    $action .= '<a href="'.site_url().'admin/user/edit/'.base64_encode($row_data['id']).'" class="btn btn-raised waves-effect waves-float waves-light-blue m-l-5"><i class="zmdi zmdi-edit"></i></a>'; 
                }

            $row['last_login'] = $this->common->date_convert($row_data['last_login'], $this->timezone, DATETIME_FORMAT);
            if($row_data['login'] == "Online")  
                $row_data['login'] = '<span class="col-green">Online</span>';
            else
                $row_data['login'] = '<span class="col-red">Offline</span>';
            $row_data['status'] = $status;
            $row_data['action'] = $action;

            $row_data['mobile'] = $row_data['country_code']."-".$row_data['phone'];

            $row_data['insertdate']=date('Y-m-d', strtotime($row_data['insertdate']));
            $data[] = $row_data;
        }
 
        $output = array(
            "draw" => isset($_REQUEST['draw'] ) ?$_REQUEST['draw'] :0,
            "recordsTotal" => $this->user_model->total_record(),
            "recordsFiltered" => $this->user_model->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    /*
    ** Function for load the cusomer view page
    */
    function view(){
        if (!$this->uri->segment(4)) {
            redirect('admin/user/listing');
        }
        $user_id = base64_decode($this->uri->segment(4));

        $data['result'] = $this->user_model->get_user_data($user_id);

        $data['device'] = $this->user_model->get_user_device_data($user_id);

        $data['total_step'] = $this->user_model->get_user_total_step($user_id , '');

        $data['withdraw'] = $this->user_model->get_user_withdraw($user_id);

        $data['referral'] = $this->user_model->get_user_referral($user_id);

        $data['get_user_subscription'] = $this->user_model->get_user_subscription_requests($user_id);

        // echo "<pre>";
        // print_r($data);
        // die;

        $this->load->view($this->view_folder.'view',$data);
    }

    function get_total_step(){
        if (!$this->uri->segment(4) && !$this->uri->segment(5)) {
            // echo json_encode();
            echo "";
        }
        $val = $this->uri->segment(4);
        $id = $this->uri->segment(5);

        $data['total_step'] = $this->user_model->get_user_total_step($id , $val);
        echo json_encode($data);
    }

    function deduct_amount(){
        
        $amount = $this->input->post('deductAmount');
        $user_id = $this->input->post('user_id');
        
        $this->user_model->user_deduct_amount($amount,$user_id);
        $data = [
            'amount' => $amount,
            'user_id' => $user_id
        ];
        $this->common->add_data('tbl_admin_deduct_earn',$data);
        echo json_encode(true);
    }

    /*
    ** Function for edit the user details
    */
    function edit(){
        if($this->input->post())
        {
            // echo "<pre>";
            // print_r($this->input->post());
            // die;

            $user = $this->common->get_tbl_rowdata_by_params('tbl_user',array('*'),array('id'=>$this->input->post('id')));
            $profile_image = $user['profile_image'];
            if (!empty($_FILES['profile_image']) && $_FILES['profile_image']['size'] > 0) 
            {   
                //Upload Profile Image
                $profile_image = $this->common->uploadImageS3($_FILES['profile_image'],"user/");
            }
            if(isset($profile_image['status']) && $profile_image['status'] == false)
            {  
                $data['error_msg'] = $profile_image['error']; 
                $data['result'] = $this->input->post(); 
                $this->load->view($this->view_folder.'edit',$data);
            } 
            else
            {
                $user_id = $this->input->post('id');
                $this->form_validation->set_rules('id','Id','required|xss_clean');
                $this->form_validation->set_rules('fullname','Full Name','required|xss_clean');
                // $this->form_validation->set_rules('trip_mtb_share','Trip MTB Share(%)','required|xss_clean');
                $this->form_validation->set_rules('email', 'Email', 'valid_email|xss_clean|is_unique[tbl_user.id !="'.$user_id.'" AND email=]');
                $this->form_validation->set_rules('country_code', 'Country Code', 'required|xss_clean');
                $this->form_validation->set_rules('phone','Phone','required|xss_clean|is_unique[tbl_user.id !="'.$user_id.'" AND phone=]');
                $this->form_validation->set_error_delimiters('<ul class="parsley-errors-list filled"><li class="parsley-required">', '</li></ul>');
                if($this->form_validation->run())   
                {   
                    $params = array(
                        'fullname' => $this->input->post('fullname'),
                        'email' => $this->input->post('email'),
                        'country_code' => $this->input->post('country_code'),
                        'phone' => $this->input->post('phone'),
                        'profile_image' => $profile_image,
                    );
                    //If password change
                    // if(!empty($this->input->post('password')))
                    //     $params['password'] =openssl_encrypt($this->input->post('password'), ENC_METHOD, SECRET, 0, IV);

                    
                    $this->common->update_data('tbl_user',array('id'=>$this->input->post('id')),$params);           
                    
                    $this->session->set_flashdata('success_msg', 'User updated successfully.');
                    redirect('admin/user/edit/'.base64_encode($this->input->post('id')));
                }
                else
                {
                    $data['result'] = $this->input->post();
                    $this->load->view($this->view_folder.'edit',$data);
                }
            }
        }else{
            
            if (!$this->uri->segment(4)) {
                redirect('admin/user/listing');
            }
            $user_id = base64_decode($this->uri->segment(4));
            $data['result'] = $this->user_model->get_user_data($user_id);
            $this->load->view($this->view_folder.'edit', $data);
        }
    }

    /*
    ** Function for update the status of user
    */
    function change_state(){   
        if (!$this->uri->segment(4) && !$this->uri->segment(5)) {
            // echo json_encode();
            echo "";
        }
        $ID = $this->uri->segment(4);
        $state = $this->uri->segment(5);

        if($state == 'true'){
            $state = "Inactive";
        }else{
            $state = "Active";
        }
        $this->user_model->change_status($ID,$state);
        // echo json_encode();
        echo "";
    }

    /*
    ** Function for remove user
    */
    function remove($id)
    {
        $this->user_model->remove($id);
        $this->session->set_flashdata('success_msg', 'User deleted successfully.');
    }

    /*
    ** Function for set session data
    */
    function set_session(){
        $session_aray = array(
            "search" => $this->input->post('search')
        );
        $this->session->set_userdata('session_aray', $session_aray);
        // echo json_encode();
        echo "";
    }
    
}
