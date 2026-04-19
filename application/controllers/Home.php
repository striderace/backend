<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    function __construct()
    {
        parent::__construct();
        $this->load->model('common');
    }

    /*
    * Connectycube user authentication
    */
    function connectycubeuserauth(){
        $request = $this->input->get();
        //$contents = file_get_contents('php://input');
        $myfile1 = fopen("connectycube_request.txt", "a") or die("Unable to open file!");
        if(!empty($request))
        {
            $txt = "\n\n\n\n".json_encode($request);

            fwrite($myfile1, $txt);
        }
        fclose($myfile1);

        $response = array(
            'uid' => '',
            'user_id' => '',
            'full_name' => '',
            'email' => '',
            'token' => '',
            'uuid' => '',
            'profile_image' => ''
        );
        if(!empty($request))
        {
            //$request = json_decode($contents, TRUE);
            $user_data = $this->db->get_where('tbl_user',array('id'=>$request['user_id']))->row_array();
            $user_device = $this->db->get_where('tbl_user_device',array('user_id'=>$request['user_id'], 'token'=>$request['token']))->row_array();

            if(!empty($user_data) && !empty($user_device))
            {
                $response = array(
                    'uid' => $user_device['user_id'],
                    'user_id' => $user_device['user_id'],
                    'full_name' => $user_data['name'],
                    'email' => $user_data['email'],
                    'token' => $user_device['token'],
                    'uuid' => $user_device['uuid'],
                    'profile_image' => IMAGE_USER.$user_data['profile_image']
                );
            }
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($response);
        }
        else
        {
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($response);
        }
    }

    /*
     * Load terms_privacy_policy
     */
    function terms_conditions()
    {   
        $contents = $this->common->get_tbl_rowdata_by_params("tbl_cms_pages",'*',array("page_name"=>"terms_conditions"));
        $this->load->view('pages/terms_conditions', $contents);
    }

     /*
     * Load help_faq
     */
    function help_faq()
    { 
        $contents = $this->common->get_tbl_rowdata_by_params("tbl_cms_pages",'*',array("page_name"=>"help_faq"));
        $this->load->view('pages/help_faq', $contents);
    }

     /*
     * Load about_us
     */
    function about_us()
    {   
        $contents = $this->common->get_tbl_rowdata_by_params("tbl_cms_pages",'*',array("page_name"=>"about_us"));
        $this->load->view('pages/about_us', $contents);
    }

    /*
     * Load privacy_policy
     */
    function privacy_policy()
    {   
        $contents = $this->common->get_tbl_rowdata_by_params("tbl_cms_pages",'*',array("page_name"=>"privacy_policy"));
        $this->load->view('pages/privacy_policy', $contents);
    }

     /*
     * Load about_us
     */
    function express_account_callback()
    {   
        $this->load->view('pages/express_account_callback');
    }

     /*
     * Load payment_status
     */
    function payment_status()
    {   
        $this->load->view('pages/payment_status');
    }

    /*
    * Load 404 page
    */
    function pagenotfound()
    {
        $this->load->view('errors/html/error_404');
    }

    /*
    * load template
    */
    function delete_account(){
        $this->load->view('pages/delete_account');
    }

    /**
     * load 360 
     */
    function load_360(){
        $this->load->view('tempelate/load_360');
    }

    /**
     * load page customer booking template
     */
    function customer_booking(){
        $this->load->view('tempelate/customer_booking');
    }


    /**
     * load page customer booking template
     */
    function owner_booking(){
        $this->load->view('tempelate/owner_booking');
    }
}

