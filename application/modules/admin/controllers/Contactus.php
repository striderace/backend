<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Contactus extends MY_Controller {
    private $view_folder = 'admin/contactus/';
    
    function __construct(){
        parent::__construct();
        //load contactus model
        $this->load->model('admin/contactus_model');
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
        $data["contact_us"] = $this->common->count("tbl_contact_us");
        $this->load->view($this->view_folder.'listing', $data);
    }

    /*
    ** contactus list
    */
    function ajax_list(){
        $list = $this->contactus_model->get_datatables();
        $admin_id=$this->session->userdata('admin_id');
        $role=$this->session->userdata('role');
        $user=$this->common->get_admin_permission($admin_id,'7');

        $data = array();
        foreach ($list as $row_data) {
            $row_data['image'] = '<a href="'.$row_data['profile_image'].'" class="image-popup"><img class="img-responsive img-circle img-thumbnail thumb-md" src='.$row_data['profile_image'].'  alt="'.$row_data['full_name'].'" title="'.$row_data['full_name'].'" width="50" height="50" ></a>';
            $row_data['description'] = mb_strimwidth($row_data['description'], 0, 50, "...");
            
            /*Check status*/
            if (($role == 'S') || ($user != null && $user['is_edit'] == '1')) 
            {
                if($row_data['status'] == 'Resolved')
                    $status = '<a href="javascript:;" onclick="change_status('.$row_data['id'].',true);" class="badge badge-green bg-green ">Resolved</a >';
                else if($row_data['status'] == 'Pending')
                    $status = '<a href="javascript:;" onclick="change_status('.$row_data['id'].',false);" class="badge badge-warning bg-warning">Pending</a >';
                else
                    $status = '<a href="javascript:;" onclick="change_status('.$row_data['id'].',false);" class="badge badge-red bg-red">Escalated</a >';
            }
            else
            {
                if($row_data['status'] == 'Resolved')
                    $status = '<a href="javascript:;" class="badge badge-green bg-green ">Resolved</a >';
                else if($row_data['status'] == 'Pending')
                    $status = '<a href="javascript:;"  class="badge badge-warning bg-warning">Pending</a >';
                else
                    $status = '<a href="javascript:;"  class="badge badge-red bg-red">Escalated</a >';
            }

            if (($role == 'S') || ($user != null && $user['is_edit'] == '1')) 
            {
                $action = ' <a href="mailto:'.$row_data['email'].'" class="btn btn-raised waves-effect waves-float waves-light-blue m-l-5"><i class="zmdi zmdi-mail-reply-all"></i></a>';
            }
            
            $row_data['insertdate']=date('Y-m-d', strtotime($row_data['insertdate']));

            $row_data['status'] = $status;
            $row_data['action'] = $action;
            $data[] = $row_data;
        }
 
        $output = array(
            "draw" => isset($_REQUEST['draw'] ) ?$_REQUEST['draw'] :0,
            "recordsTotal" => $this->contactus_model->total_record(),
            "recordsFiltered" => $this->contactus_model->count_filtered(),
            "data" => $data,
        );
        //output to json format
        // echo "<pre>";
        // print_r($output); die;
        echo json_encode($output);
    }

    /*
    ** Function for load the cusomer view page
    */
    function view(){
        if (!$this->uri->segment(4)) {
            redirect('admin/contactus/listing');
        }
        $contactus_id = base64_decode($this->uri->segment(4));

        $data['result'] = $this->contactus_model->get_contactus_data($contactus_id);
        //echo "<pre>";print_r($data);die;
        $this->load->view($this->view_folder.'view', $data);
    }

    /*
    ** Function for update the status of contactus
    */
    function change_state(){   
        if (!$this->uri->segment(4) && !$this->uri->segment(5)) {
            echo "";
        }
        $ID = $this->uri->segment(4);
        $status = $this->uri->segment(5);

        if($status == 'true'){
            $status = "Pending";
        }else{
            $status = "Resolved";
        }
        $this->common->update_data('tbl_contact_us',array('id'=>$ID),array('status'=>$status));           
        
        echo "";
    }

    /*
    ** Function for set session data
    */
    function set_session(){
        $session_aray = array(
            "search" => $this->input->post('search')
        );
        $this->session->set_userdata('session_aray', $session_aray);
        echo "";
    }
}
