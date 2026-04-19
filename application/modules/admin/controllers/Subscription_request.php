<?php
defined('BASEPATH') OR exit('No direct script access allowed');
// error_reporting(E_ERROR);

class Subscription_request extends MY_Controller {

    private $view_folder = 'admin/subscription_request/';
    function __construct(){
        parent::__construct();
        //load subscription_request model
        $this->load->model('admin/subscription_request_model');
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
        $data["subscription_request"] = $this->common->count_where_condition("tbl_subscription_request",array('status!='=>'Deleted'));

        $this->load->view($this->view_folder.'listing', $data);
    }

    /*
    ** subscription_request list
    */
    function ajax_list(){
        $list = $this->subscription_request_model->get_datatables();

        $data = array();
        foreach ($list as $row_data) {

            $row_data['image'] = '<a href="'.$row_data['image'].'" class="image-popup"><img class="img-responsive img-circle img-thumbnail thumb-md" src='.$row_data['image'].' width="50" height="50" ></a>';

            /*Check status*/
            
                if($row_data['status'] == 'Active'){
                    $status = '<a href="javascript:;" onclick="change_sub_status('.$row_data['id'].',true,'.$row_data['user_id'].',`'.$row_data['name'].'`);" class="badge badge-green bg-green ">Active</a >';
                }else if($row_data['status'] == 'Inactive'){
                    $status = '<a href="javascript:;" onclick="change_sub_status('.$row_data['id'].',false,'.$row_data['user_id'].',`'.$row_data['name'].'`);" class="badge badge-warning bg-warning ">Inactive</a >';
                }
                else if($row_data['status'] == 'Pending'){
                    $status = '<a href="javascript:;" onclick="change_status('.$row_data['id'].',true,'.$row_data['user_id'].');" class="badge badge-green bg-green mr-2">Accept</a >';
                    $status .= '<a href="javascript:;" onclick="change_status('.$row_data['id'].',false,'.$row_data['user_id'].');" class="badge badge-red bg-red">Reject</a >';
                }
                else if($row_data['status'] == 'Reject'){
                    $status = '<a href="javascript:;" class="badge badge-red bg-red">Reject</a >';
                }
                else if($row_data['status'] == 'Expire'){
                    $status = '<a href="javascript:;" class="badge badge-red bg-red">Expire</a >';
                }
                else{
                    $status = '<a href="javascript:;" class="badge badge-red bg-red">Deleted</a >';
                }


                
                    $action = '<a href="javascript:;" onclick="remove(' . $row_data['id'] . ');" class="btn btn-raised waves-effect waves-float waves-light-blue m-l-5"><i class="zmdi zmdi-delete"></i></a >'; 
            
            $row_data['status'] = $status;
            $row_data['action'] = $action;

            $row_data['insertdate']=date('Y-m-d', strtotime($row_data['insertdate']));
            $data[] = $row_data;
        }
 
        $output = array(
            "draw" => isset($_REQUEST['draw'] ) ?$_REQUEST['draw'] :0,
            "recordsTotal" => $this->subscription_request_model->total_record(),
            "recordsFiltered" => $this->subscription_request_model->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }


    /*
    ** Function for update the status of user
    */
    function change_sub_status(){   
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
        $this->subscription_request_model->change_status($ID,$state);
        // echo json_encode();
        echo "";
    }

    /*
    ** Function for update the status of user
    */
    function send_inactive_notification(){   
        if (!$this->uri->segment(4) && !$this->uri->segment(5)) {
            // echo json_encode();
            echo "";
        }
        $user_id = $this->uri->segment(4);
        $state = $this->uri->segment(5);
        $sub_name = $this->uri->segment(6);
        $sub_id = $this->uri->segment(7);

        if($state == 'true'){
            $req = [
                'receiver_id' => $user_id,
                'sender_id' => '0',
                'reference_id' => $sub_id,
                'notification_type' => 'Subscription_inactive',
                'add_notification' => 'Yes',
                'message' => 'Your '. $sub_name . ' subscription has been Inactive by admin.',
            ];
            $api_call = post_curl('general/send_notification',$req,[]);
        }
        echo '';
    }

    /*
    ** Function for update the status of subscription_request
    */
    function change_state(){   
        if (!$this->uri->segment(4) && !$this->uri->segment(5)) {
            echo "";
        }
        $ID = $this->uri->segment(4);
        $state = $this->uri->segment(5);
        $user_id = $this->uri->segment(6);
        
        if($state == 'true'){
            $state = "Active";
            $req = [
                'user_id' => $user_id,
                'sub_id' => $ID
            ];
            $api_call = post_curl('user/check_referral_reward',$req,[]);
        }else{
            $state = "Reject";
        }
        $this->subscription_request_model->change_status($ID,$state);
        $res = [
            'user_id' => $user_id,
            'state' => $state,
        ];
        echo json_encode($res);
    }

    function change_status_notification(){
        // print_r($this->input->post()); die;
        $state = $this->input->post('state');
        $user_id = $this->input->post('user_id');
        $msg = ($state == 'Active') ? 'accepted! 🎉' : 'reject';
        $req = [
            'receiver_id' => $user_id,
            'sender_id' => '0',
            'reference_id' => '0',
            'notification_type' => $state == 'Active' ? 'Request_accepted' : 'Request_reject',
            'add_notification' => 'Yes',
            'message' => 'Your subscription request has been '. $msg . ' by admin.',
        ];
        $api_call = post_curl('general/send_notification',$req,[]);
        echo '';
    }

    /*
    ** Function for remove subscription_request
    */
    function remove($id)
    {
        $this->subscription_request_model->remove($id);
        $this->session->set_flashdata('success_msg', 'subscription_request deleted successfully.');
    }

    /*
    ** Function for set session data
    */
    function set_session(){
        $session_aray = array(
            "search" => $this->input->post('search')
        );
        $this->session->set_subscription_requestdata('session_aray', $session_aray);
        // echo json_encode();
        echo "";
    }
    
}
