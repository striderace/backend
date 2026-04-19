<?php
defined('BASEPATH') OR exit('No direct script access allowed');
// error_reporting(E_ERROR);

class Subscription extends MY_Controller {

    private $view_folder = 'admin/subscription/';
    function __construct(){
        parent::__construct();
        //load subscription model
        $this->load->model('admin/subscription_model');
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
        $data["subscription"] = $this->common->count_where_condition("tbl_subscription",array('status!='=>'Deleted'));

        $this->load->view($this->view_folder.'listing', $data);
    }

    /*
    ** subscription list
    */
    function ajax_list(){
        $list = $this->subscription_model->get_datatables();

        $data = array();
        foreach ($list as $row_data) {
            /*Check status*/
            
                if($row_data['status'] == 'Active')
                    $status = '<a href="javascript:;" onclick="change_status('.$row_data['id'].',true);" class="badge badge-green bg-green ">Active</a >';
                else if($row_data['status'] == 'Inactive')
                    $status = '<a href="javascript:;" onclick="change_status('.$row_data['id'].',false);" class="badge badge-warning bg-warning">Inactive</a >';
                else
                    $status = '<a href="javascript:;" onclick="change_status('.$row_data['id'].',false);" class="badge badge-red bg-red">Deleted</a >';

                $action = "";

                if($row_data['is_free'] == '0'){
                    $action .= '<a href="javascript:;" onclick="remove(' . $row_data['id'] . ');" class="btn btn-raised waves-effect waves-float waves-light-blue m-l-5"><i class="zmdi zmdi-delete"></i></a >'; 
                }
                
                    $action .= '<a href="'.site_url().'admin/subscription/edit/'.base64_encode($row_data['id']).'" class="btn btn-raised waves-effect waves-float waves-light-blue m-l-5"><i class="zmdi zmdi-edit"></i></a>'; 
                
            $row_data['status'] = $status;
            $row_data['action'] = $action;

            $row_data['insertdate']=date('Y-m-d', strtotime($row_data['insertdate']));
            $data[] = $row_data;
        }
 
        $output = array(
            "draw" => isset($_REQUEST['draw'] ) ?$_REQUEST['draw'] :0,
            "recordsTotal" => $this->subscription_model->total_record(),
            "recordsFiltered" => $this->subscription_model->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    /*
    * Function add sub 
    */
    function add(){
        $data = $this->input->post();
        if($data){
            
            $this->common->add_data('tbl_subscription',$data);

            $this->session->set_flashdata('success_msg', "Subscription addded successfully.");
            redirect('admin/subscription/listing');
        }else{
            $this->load->view($this->view_folder.'add');
        }
    }

    /*
    * Function edit Sub 
    */
    function edit(){
        $data = $this->input->post();
        if($data){
            
            $update = [
                "name" => $data['name'],
                "price" => $data['price'],
                "price_end" => $data['price_end'],
                "percentage" => $data['percentage'],
                "month" => $data['month'] ? $data['month'] : null
            ];
            $this->common->update_data('tbl_subscription',['id'=>$data['id']],$update);

            $this->session->set_flashdata('success_msg', "Subscription updated successfully.");
            redirect('admin/subscription/listing');
        }else{
            if (!$this->uri->segment(4)) {
                redirect('admin/subscription/listing');
            }
            $id = base64_decode($this->uri->segment(4));
            $edit['result'] = $this->common->get_tbl_rowdata_by_params('tbl_subscription','*',['id'=>$id]);
            
            $this->load->view($this->view_folder.'edit',$edit);
        }
    }

    /*
    ** Function for update the status of subscription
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
        $this->subscription_model->change_status($ID,$state);
        // echo json_encode();
        echo "";
    }

    /*
    ** Function for remove subscription
    */
    function remove($id)
    {
        $this->subscription_model->remove($id);
        $this->session->set_flashdata('success_msg', 'subscription deleted successfully.');
    }

    /*
    ** Function for set session data
    */
    function set_session(){
        $session_aray = array(
            "search" => $this->input->post('search')
        );
        $this->session->set_subscriptiondata('session_aray', $session_aray);
        // echo json_encode();
        echo "";
    }
    
}
