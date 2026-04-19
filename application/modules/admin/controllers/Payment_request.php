<?php
defined('BASEPATH') OR exit('No direct script access allowed');
// error_reporting(E_ERROR);

class Payment_request extends MY_Controller {

    private $view_folder = 'admin/payment_request/';
    function __construct(){
        parent::__construct();
        //load payment_request model
        $this->load->model('admin/payment_request_model');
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
        $data["payment_request"] = $this->common->count_where_condition("tbl_user_withdraw_request",array('status!='=>'Deleted'));

        $this->load->view($this->view_folder.'listing', $data);
    }

    /*
    ** payment_request list
    */
    function ajax_list(){
        $list = $this->payment_request_model->get_datatables();
        $data = array();
        foreach ($list as $row_data) {

            $row_data['image'] = '<a href="'.$row_data['image'].'" class="image-popup"><img class="img-responsive img-circle img-thumbnail thumb-md" src='.$row_data['image'].' width="50" height="50" ></a>';

            /*Check status*/
            
                if($row_data['status'] == 'Active'){
                    $status = '<a href="javascript:;" class="badge badge-green bg-green ">Marked as paid</a >';
                }
                else if($row_data['status'] == 'Pending'){
                    $status = '<a href="javascript:;" onclick="change_status('.$row_data['id'].',true,'.$row_data['user_id'].','.$row_data['amount'].');" class="badge badge-green bg-green mr-2">Accept</a >';
                    $status .= '<a href="javascript:;" onclick="change_status('.$row_data['id'].',false,'.$row_data['user_id'].','.$row_data['amount'].');" class="badge badge-red bg-red">Reject</a >';
                }
                else if($row_data['status'] == 'Reject'){
                    $status = '<a href="javascript:;" class="badge badge-red bg-red">Reject</a >';
                }
                else{
                    $status = '<a href="javascript:;" class="badge badge-red bg-red">Deleted</a >';
                }


                
                $action = '<a href="javascript:;" onclick="get_bank_detail(' . $row_data['user_id'] . ');" class="btn btn-raised waves-effect waves-float waves-light-blue m-l-5"><i class="zmdi zmdi-info"></i></a >'; 
            
            $row_data['status'] = $status;
            $row_data['action'] = $action;
            $row_data['mobile'] = $row_data['country_code']."-".$row_data['phone'];

            $row_data['insertdate']=date('Y-m-d', strtotime($row_data['insertdate']));
            $data[] = $row_data;
        }
 
        $output = array(
            "draw" => isset($_REQUEST['draw'] ) ?$_REQUEST['draw'] :0,
            "recordsTotal" => $this->payment_request_model->total_record(),
            "recordsFiltered" => $this->payment_request_model->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    /*
    * Function add sub 
    */
    // function add(){
    //     $data = $this->input->post();
    //     if($data){
            
    //         $this->common->add_data('tbl_user_withdraw_request',$data);

    //         $this->session->set_flashdata('success_msg', "payment_request addded successfully.");
    //         redirect('admin/payment_request/listing');
    //     }else{
    //         $this->load->view($this->view_folder.'add');
    //     }
    // }

    /*
    * Function edit Sub 
    */
    // function edit(){
    //     $data = $this->input->post();
    //     if($data){
            
    //         $update = [
    //             "name" => $data['name'],
    //             "price" => $data['price'],
    //             "percentage" => $data['percentage']
    //         ];
    //         $this->common->update_data('tbl_user_withdraw_request',['id'=>$data['id']],$update);

    //         $this->session->set_flashdata('success_msg', "payment_request updated successfully.");
    //         redirect('admin/payment_request/listing');
    //     }else{
    //         if (!$this->uri->segment(4)) {
    //             redirect('admin/payment_request/listing');
    //         }
    //         $id = base64_decode($this->uri->segment(4));
    //         $edit['result'] = $this->common->get_tbl_rowdata_by_params('tbl_user_withdraw_request','*',['id'=>$id]);
            
    //         $this->load->view($this->view_folder.'edit',$edit);
    //     }
    // }

    /*
    ** Function for update the status of payment_request
    */
    function change_state(){   
        if (!$this->uri->segment(4) && !$this->uri->segment(5)) {
            echo "";
        }
        $ID = $this->uri->segment(4);
        $state = $this->uri->segment(5);
        $user_id = $this->uri->segment(6);
        $amount = $this->uri->segment(7);

        if($state == 'true'){
            $state = "Active";
        }else{
            $state = "Reject";
        }
        $this->payment_request_model->change_status($ID,$state,$user_id,$amount);
        echo "";
    }

    /*
    ** Function for remove payment_request
    */
    function remove($id)
    {
        $this->payment_request_model->remove($id);
        $this->session->set_flashdata('success_msg', 'kyc request deleted successfully.');
    }

    /*
    ** Function for remove payment_request
    */
    function get_bank_detail($id)
    {
        $data = $this->payment_request_model->get_bank_detail($id);
        echo json_encode($data);
    }

    /*
    ** Function for set session data
    */
    function set_session(){
        $session_aray = array(
            "search" => $this->input->post('search')
        );
        $this->session->set_payment_requestdata('session_aray', $session_aray);
        // echo json_encode();
        echo "";
    }
    
}
