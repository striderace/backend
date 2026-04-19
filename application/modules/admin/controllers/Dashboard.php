<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller
{
    private $view_folder = 'admin/dashboard/';
    function __construct(){
        parent::__construct();
    }
    
    function index(){
        $data = array();
        $data["user"] = $this->common->count_where_condition("tbl_user",array('status!='=>'Deleted'));
        // $data["notification"] = $this->common->count_where_condition("tbl_notification",array());
        
        $this->load->view($this->view_folder.'dashboard', $data);
    }
    
    /*Get dashboard counts*/
    function getDashboardCounts(){
        $data = array();
        
        $data["user"] = $this->common->count_where_condition("tbl_user",array('status!='=>'Deleted'));
        // $data["notification"] = $this->common->count_where_condition("tbl_notification",array());

        echo json_encode($data);
    }

}

