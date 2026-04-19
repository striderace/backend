<?php
defined('BASEPATH') OR exit('No direct script access allowed');
error_reporting(E_ERROR);
class Admin extends MY_Controller {

	private $view_folder = 'admin/admin/';
	function __construct(){
        parent::__construct();
        $this->load->model('admin/admin_model');
    }

	function index(){
		$this->listing();
	}

	function listing(){
        $data = array();
        $this->load->view($this->view_folder.'listing', $data);
    }

    function ajax_list(){
        $list = $this->admin_model->get_datatables();
        $data = array();
        foreach ($list as $row_data) {
            $row = array();
            $row['id'] = $row_data->id;
            //$row['type'] = ucfirst($row_data->type);

            $image = '<a href="'.$row_data->profile_image.'" class="image-popup"><img class="img-responsive img-circle img-thumbnail thumb-md" src='.$row_data->profile_image.'  alt="No image"></a>';
            $row['profile_image'] = $image;
            $row['email'] = $row_data->email;
            $row['name'] = $row_data->name;
            $row['mobile'] = $row_data->country_code." ".$row_data->mobile;
            $row['last_login'] = $row_data->last_login;
            
            //Login/Logout driver is login
            if($row_data->login == 'Online')
                $row['login'] = '<span class="text-success">'.$row_data->login.'</span>';
            else 
                $row['login'] = '<span class="text-danger">'.$row_data->login.'</span>';

            //Active/Inactive/Deleted driver status
            if($row_data->status == 'Active')
                $status = '<a href="javascript:void(0);" onclick="change_state('.$row_data->id.', 0);" class="btn btn-success btn-circle btn-xs"><b>Active</b></a >';
            else if($row_data->status == 'Inactive')
                $status = '<a href="javascript:void(0);" onclick="change_state('.$row_data->id.', 1);" class="btn btn-danger btn-circle btn-xs"><b>Inactive</b></a >';
            $row['status'] = $status;
            $row['permission_action'] = '<a href='.site_url('admin/admin/permission/').$row_data->id.' class="on-default" title="Edir Permissions"><i class="fa fa-lock fa-1x"></i></a>';
            $action = '<a href="'.site_url().'admin/admin/view/'.base64_encode($row_data->id).'" class="on-default edit-row" title="View"><i class="fa fa-eye"></i></a>';
            $action .= ' | <a href="'.site_url().'admin/admin/edit/'.base64_encode($row_data->id).'" class="on-default edit-row" title="Edit"><i class="fa fa-edit"></i></a>';
            $row['action'] = $action;
            $data[] = $row;
        }
 
        $output = array(
            "total" => $this->admin_model->count_filtered(),
            "rows" => $data,
        );
        //output to json format
        echo json_encode($output);
    }


    function view(){
        if (!$this->uri->segment(4)) {
            redirect('admin/admin/listing');
        }
        $admin_id = base64_decode($this->uri->segment(4));
        $data['admin'] = $this->admin_model->get_admin_data($admin_id);
        $this->load->view($this->view_folder.'view', $data);
    }

    function admin_state(){   
        if (!$this->uri->segment(4) && !$this->uri->segment(5)) {
            echo json_encode();
        }
        $ID = $this->uri->segment(4);
        $state = $this->uri->segment(5);
        if($state == 1){
            $state = "Active";
        }else{
            $state = "Inactive";
        }
        $this->admin_model->admin_state($ID,$state);
        echo json_encode();
    }

    //add admin
    function add()
    {

        if(!empty($this->input->post('add_admin')) && $this->input->post('add_admin') == 'submit'){
            if (!empty($_FILES['profile_image']) && $_FILES['profile_image']['size'] > 0) 
            {   
                //Upload Profile Image
                $profile_image = $this->common->uploadImage($_FILES['profile_image'], "profile_image", "./api/uploads/admin/");
                
            }
            if(isset($profile_image['status']) && $profile_image['status'] == false)
            {  
                $data['error_msg'] = $profile_image['error']; 
                $data['result'] = $this->input->post(); 
                $this->load->view($this->view_folder.'add',$data);
            } 
            else
            {
                $this->form_validation->set_rules('name','name','required|xss_clean');
                $this->form_validation->set_rules('country_code', 'Country Code', 'required');
                $this->form_validation->set_rules('mobile', 'mobile', 'is_unique[tbl_admin.mobile]|xss_clean');
                $this->form_validation->set_rules('email', 'email', 'is_unique[tbl_admin.email]|xss_clean');
                $this->form_validation->set_rules('password', 'Password', 'is_unique[tbl_admin.email]|xss_clean');
                $this->form_validation->set_error_delimiters('<div class="error">', '</div>');
                if($this->form_validation->run())   
                {   
                    $params = array(
        
                        'name' => $this->input->post('name'),
                        'email' => $this->input->post('email'),
                        'country_code' => $this->input->post('country_code'),
                        'mobile' => ltrim($this->input->post('mobile'), '0'),
                        'password' => openssl_encrypt($this->input->post('password'), ENC_METHOD, SECRET, 0, IV),
                        'profile_image' => $profile_image,
                        'role'=> 'A',
                        'login'=> 'Offline',
                        'token' => strtotime(date("Ymd")).random_string('alnum',24).strtotime(date("his")),
                        'status' => 'Active'
                    );
                    $this->admin_model->add_admin($params);           
                    $this->session->set_flashdata('succ_msg', 'Admin added successfully.');
                    redirect('admin/admin/listing/');
                }
                else
                {
                    $data['result'] = $this->input->post();
                    $this->load->view($this->view_folder.'add',$data);
                }
            }
        }else{
            $this->load->view($this->view_folder.'add');
        }
    }

    function edit(){
        if (!$this->uri->segment(4)) {
            redirect('admin/admin/listing');
        }
        $admin_id = base64_decode($this->uri->segment(4));
        $data['result'] = $this->admin_model->get_admin_data($admin_id);
        //$data['city_list'] = $this->common->get_city_list();
        $this->load->view($this->view_folder.'edit', $data);
    }

    //Update user profile
    function update()
    {

        $admin_data = $this->common->get_tbl_rowdata_by_params("tbl_admin",array('*'),array('id'=>$this->input->post('id')));

        $profile_image = $admin_data['profile_image'];
        if (!empty($_FILES['profile_image']) && $_FILES['profile_image']['size'] > 0) {   
            $profile_image = $this->common->uploadEditImage($_FILES['profile_image'], "profile_image", $profile_image, "./api/uploads/admin/");
            // $profile_image = $this->common->uploadImageS3($_FILES['profile_image'], "Homey/admin/");
        }
        if(isset($profile_image['status']) && $profile_image['status'] == false){  
            $data['error_msg'] = $profile_image['error']; 
            $data['result'] = $this->input->post(); 
            $this->load->view($this->view_folder.'edit',$data);
        } 
        else
        {
            $this->form_validation->set_rules('name','name','required|xss_clean');
            $this->form_validation->set_rules('mobile', 'mobile', 'required|xss_clean');
            if(!empty($admin_data['mobile']) && !empty($this->input->post('mobile')) && $this->input->post('mobile') != $admin_data['mobile'])
                $this->form_validation->set_rules('mobile', 'mobile', 'is_unique[tbl_admin.mobile]|xss_clean');
            if(!empty($admin_data['email']) && !empty($this->input->post('email')) && $this->input->post('email') != $admin_data['email'])
                $this->form_validation->set_rules('email', 'email', 'is_unique[tbl_admin.email]|xss_clean');
            $this->form_validation->set_error_delimiters('<ul class="parsley-errors-list filled"><li class="parsley-required">', '</li></ul>');
            if($this->form_validation->run())   
            {   
                $params = array(
                    'name' => $this->input->post('name'),
                    'email' => $this->input->post('email'),
                    'country_code' => $this->input->post('country_code'),
                    'mobile' => ltrim($this->input->post('mobile'), '0'),
                    'profile_image' => $profile_image,
                );

                //If password change
                if(!empty($this->input->post('password')))
                    $params['password'] =openssl_encrypt($this->input->post('password'), ENC_METHOD, SECRET, 0, IV);
                
                //update admin details
                $this->common->update_data('tbl_admin',array('id'=>$this->input->post('id')),$params);

                $this->session->set_flashdata('succ_msg', 'Admin updated successfully.');
                redirect('admin/admin/listing/');
            }
            else
            {
                $data['result'] = $this->input->post();
                $this->load->view($this->view_folder.'edit',$data);
            }
        }
    }

    /*
     * Load admin permission
    */
    function permission($id)
    {
        $admin_data = $this->admin_model->get_admin($id);
        if(empty($admin_data))
        {
            $this->session->set_flashdata('error_msg', 'Admin details not found.');
            redirect('admin/admin/listing');
        }
        /*Check role as super admin*/
        if($admin_data['role'] == "S")
        {
            $this->session->set_flashdata('succ_msg', 'Sorry! Super admin has all access. No need to set permission.');
            redirect('admin/admin/listing');
        }

        $data['result'] = $admin_data;
        /*Get all menus*/
        $data['menus'] = $this->admin_model->get_all_Menu();
        /*Get admin assigned menus*/
        $admin_menus = $this->admin_model->get_admin_menus($admin_data['id']);
        $data['admin_menus'] = array();
        if(!empty($admin_menus))
            $data['admin_menus'] = array_column($admin_menus, 'id');

        $this->load->view($this->view_folder.'permission',$data);
    }

    /*
     * Updare admin permission
    */
    function update_permission()
    {
       // echo "<pre>";
       //  print_r($this->input->post());die;
        $this->form_validation->set_rules('id','Id','required');
        $this->form_validation->set_rules('menu_id[]','Menu Id','required');
        $this->form_validation->set_error_delimiters('<div class="error">', '</div>');
        if($this->form_validation->run())     
        {
            /*Remove all existing permission*/
            $this->admin_model->delete_user_permissions($this->input->post('id'));
            
            $permissions = array();
            // $permissions[] = array(
            //     'adm_user_id' => $this->input->post('id'),
            //     'admin_menu_id' => '1',
            //     'is_active' => '1',
            // );
            foreach ($this->input->post('menu_id') as $menukey => $menuvalue) {
                $permissions[] = array(
                    'adm_user_id' => $this->input->post('id'),
                    'admin_menu_id' => $menuvalue,
                    'is_active' => '1',
                );
            }
            if(!empty($permissions))
                $this->admin_model->add_user_permissions($permissions);

            $this->session->set_flashdata('succ_msg', "This permissions updated successfully.");
            redirect('admin/admin/permission/'.$this->input->post('id'));
        }
        else
        {
            $this->session->set_flashdata('error_msg', "Please assign at least one permission.");
            redirect('admin/admin/listing');
        }
    }

    function set_session(){
        $session_aray = array(
            "search" => $this->input->post('search')
        );
        $this->session->set_userdata('session_aray', $session_aray);
        echo json_encode();
    }

    function export(){
        $data['data_list'] = $this->admin_model->export();
        if(!empty($data['data_list'])){
            $this->load->view($this->view_folder.'report', $data);
        }else{
            $this->session->set_flashdata('error_msg', 'There is no data for export.');
            redirect('admin/admin/listing'.base64_encode($this->input->post('id')));
        }
    }
}
