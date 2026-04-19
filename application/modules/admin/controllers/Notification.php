<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notification extends MY_Controller {

    private $view_folder = 'admin/notification/';
    function __construct(){
        parent::__construct();
        //load notification model
        $this->load->model('admin/notification_model');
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
        $this->load->view($this->view_folder.'listing', $data);
    }

    /*
    ** notification list
    */
    function ajax_list(){
        $list = $this->notification_model->get_notification_datatables();
        $data = array();
        foreach ($list as $row_data) {
            /*Check status*/
            if($row_data['status'] == 'Sent')
                $status = '<a href="javascript:;" class="badge badge-green bg-green ">Sent</a >';
            else {
                $status = '<a href="javascript:;" class="badge badge-warning bg-warning">Draft</a >';
            }
           
           

            $row_data['status'] = $status;
            $data[] = $row_data;
        }
        // print_r($row_data);die;
        $output = array(
            "draw" => isset($_REQUEST['draw'] ) ?$_REQUEST['draw'] :0,
            "recordsTotal" => $this->notification_model->total_notification_record(),
            "recordsFiltered" => $this->notification_model->notification_count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    /*
    ** Add badges
    */
    function add(){
        
        
        $sendDate = $this->common->date_timezone_convert(date('Y-m-d H:i:s'),'Y-m-d H:i:s',$this->session->userdata('web_timezone'));
        
        // $this->form_validation->set_rules('title','Title','required|max_length[50]|xss_clean');
        $this->form_validation->set_rules('description', 'Description', 'required|max_length[800]|xss_clean');

        $this->form_validation->set_error_delimiters('<ul class="parsley-errors-list filled"><li class="parsley-required">', '</li></ul>');
        if($this->form_validation->run())   
        {

            $params = array(
                'title' => $this->input->post('title') ? $this->input->post('title') : null,
                'description' => $this->input->post('description'),
                'status' => (!empty($this->input->post('sent_date'))) ? 'Draft' : 'Sent',
                'sent_date' => (!empty($this->input->post('sent_date'))) ? date('Y-m-d H:i:s', strtotime($this->input->post('sent_date'))) : $sendDate, // date('Y-m-d H:i:s'),
                'timezone' => $this->session->userdata('web_timezone'),
            );
            if(!empty($this->input->post('user_ids'))){
                $params['user_ids'] = implode(',', $this->input->post('user_ids'));
            } 
            if(empty($this->input->post('sent_date'))){
                $params['status'] = "Sent";
            } else {
                $params['status'] = "Draft";
            }
           
            $blast_notification_id = $this->notification_model->add_notification($params);
            if($blast_notification_id)
            {
                if(!empty($this->input->post('user_ids')) && empty($this->input->post('sent_date')))
                {
                    $user_ids = array();
                    if(!empty($this->input->post('user_ids')))
                    {
                        $user_ids = $this->input->post('user_ids');
                        $title = (strlen($params['title'])>=50)?substr($params['title'],0,50)."....": $params['title'];
                        $push_message = (strlen($params['description'])>=500)?substr($params['description'],0,500)."....": $params['description'];
                        //Send notification                    
                        foreach ($user_ids as $idkey => $idvalue) {
                           
                            $req = [
                                'receiver_id' => $idvalue,
                                'sender_id' => '0',
                                'reference_id' => $blast_notification_id,
                                'notification_type' => 'Admin_notification',
                                'add_notification' => 'Yes',
                                'message' => $push_message
                            ];
                            $api_call = post_curl('general/send_notification',$req,[]);
                        }
                    }
                }

                $this->session->set_flashdata('succ_msg', 'Notification sent successfully.');
                //$this->session->set_flashdata('succ_msg', 'Notification will be send on you selected datetime.');

                redirect('admin/notification/listing');
            }
        }
        else
        {
            $data['result'] = $this->input->post();
            $this->load->view($this->view_folder.'add',$data);
        }
    }

    /*
    ** Function for edit the notification
    */
    function edit(){
        if($this->input->post())
        {
            $this->form_validation->set_rules('id','Id','required|xss_clean');
            $this->form_validation->set_rules('title','Title','required|max_length[50]|xss_clean');
            $this->form_validation->set_rules('description', 'Description', 'required|max_length[800]|xss_clean');
            $this->form_validation->set_error_delimiters('<ul class="parsley-errors-list filled"><li class="parsley-required">', '</li></ul>');
            if($this->form_validation->run())   
            {  
                $params = array(
                    'title' => $this->input->post('title'),
                    'description' => $this->input->post('description'),
                    'status' => (!empty($this->input->post('sent_date'))) ? 'Draft' : 'Sent',
                    'sent_date' => (!empty($this->input->post('sent_date'))) ? date('Y-m-d H:i:s', strtotime($this->input->post('sent_date'))) : date('Y-m-d H:i:s'),
                );
                if(!empty($this->input->post('user_ids'))){
                    $params['user_ids'] = implode(',', $this->input->post('user_ids'));
                } 
                if(empty($this->input->post('sent_date'))){
                    $params['status'] = "Sent";
                } else {
                    $params['status'] = "Draft";
                }
                
                $this->common->update_data('tbl_blast_notification',array('id'=>$this->input->post('id')),$params);           
                
                $this->session->set_flashdata('success_msg', 'Notification updated successfully.');
                redirect('admin/notification/edit/'.base64_encode($this->input->post('id')));
            }
            else
            {
                $data['result'] = $this->input->post();
                $this->load->view($this->view_folder.'edit',$data);
            }
        }else{
            if (!$this->uri->segment(4)) {
                redirect('admin/notification/listing');
            }
            $blast_notification_id = base64_decode($this->uri->segment(4));
            $data['result'] = $this->notification_model->get_notification_data($blast_notification_id);
            $this->load->view($this->view_folder.'edit', $data);
        }
    }

    /*
    ** Function for load the badges view page
    */
    function view(){
        if (!$this->uri->segment(4)) {
            redirect('admin/badges/listing');
        }
        $badges_id = base64_decode($this->uri->segment(4));
        $data['result'] = $this->badges_model->get_badges_data($badges_id);

        $this->load->view($this->view_folder.'view', $data);
    }

    /*
    ** Function for update the status of status
    */
    function change_status(){   
        if (!$this->uri->segment(4) && !$this->uri->segment(5)) {
            echo json_encode();
        }
        $ID = $this->uri->segment(4);
        $state = $this->uri->segment(5);

        if($state == 'true'){
            $state = "Inactive";
        }else{
            $state = "Active";
        }
        $this->badges_model->change_status($ID,$state);
        echo json_encode();
    }

    /*
    ** Function for remove notification
    */
    function remove($id)
    {
        $this->notification_model->remove($id);
        $this->session->set_flashdata('success_msg', 'Notification deleted successfully.');
    }

    
    /*
    ** Function for set session data
    */
    function set_session(){
        $session_aray = array(
            "search" => $this->input->post('search')
        );
        $this->session->set_plansdata('session_aray', $session_aray);
        echo json_encode();
    }
}
