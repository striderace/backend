<?php 
defined('BASEPATH') OR exit('No direct script access allowed');
class Page extends My_Controller {

    private $viewfolder = 'admin/page/';
	function __construct()
    {   
        parent::__construct();
        
        $this->load->model('pages_model','',TRUE);
    }

    /*terms_privacy_policy*/
    function terms_privacy_policy()
    {
        $data['contents'] = $this->common->get_tbl_rowdata_by_params('tbl_cms_pages', '*', array('page_name'=>'terms_conditions'));
        
        if(!empty($this->input->post('edit_terms_privacy_policy')) && $this->input->post('edit_terms_privacy_policy') == 'update')
        { 
            $this->form_validation->set_rules('contents','contents','required');
            $this->form_validation->set_error_delimiters('<div class="error">', '</div>');

            if($this->form_validation->run())     
            { 
                // echo "<pre>";
                // print_r($this->input->post()); die;
                //Update user contents
                $this->pages_model->update_cms_pages('terms_conditions',array('contents'=>$this->input->post('contents')));

                $this->session->set_flashdata('success_msg', 'Terms & Privacy policy updated successfully.');
                redirect('admin/page/terms_privacy_policy');
            }
            else
                $this->load->view($this->viewfolder.'terms_privacy_policy', $data);
        }
        else
        {
            $this->load->view($this->viewfolder.'terms_privacy_policy', $data);
        }
    }

    /*Privacy Policy*/
    function privacy_policy()
    {
        $data['contents'] = $this->common->get_tbl_rowdata_by_params('tbl_cms_pages', '*', array('page_name'=>'privacy_policy'));
        // print_r($data);die;
        if(!empty($this->input->post('edit_privacy_policy')) && $this->input->post('edit_privacy_policy') == 'update')
        { 
        // print_r($data);die;

            $this->form_validation->set_rules('contents','contents','required');
            $this->form_validation->set_error_delimiters('<div class="error">', '</div>');

            if($this->form_validation->run())     
            { 
                //Update user contents
                $this->pages_model->update_cms_pages('privacy_policy',array('contents'=>$this->input->post('contents')));

                $this->session->set_flashdata('success_msg', 'Privacy policy updated successfully.');
                redirect('admin/page/privacy_policy');
            }
            else
                $this->load->view($this->viewfolder.'privacy_policy', $data);
        }
        else
        {
            $this->load->view($this->viewfolder.'privacy_policy', $data);
        }
    }

    /*faqs*/
    function help_faqs()
    {
        $data['contents'] = $this->common->get_tbl_rowdata_by_params('tbl_cms_pages', '*', array('page_name'=>'help_faq'));
        
        if(!empty($this->input->post('edit_help_faqs')) && $this->input->post('edit_help_faqs') == 'update')
        { 
            $this->form_validation->set_rules('contents','contents','required');
            $this->form_validation->set_error_delimiters('<div class="error">', '</div>');

            if($this->form_validation->run())     
            { 
                //Update user contents
                $this->pages_model->update_cms_pages('help_faq',array('contents'=>$this->input->post('contents')));

                $this->session->set_flashdata('success_msg', "Help & FAQ's updated successfully.");
                redirect('admin/page/help_faqs');
            }
            else
                $this->load->view($this->viewfolder.'help_faqs', $data);
        }
        else
        {
            $this->load->view($this->viewfolder.'help_faqs', $data);
        }
    }

    /*about_us*/
    function about_us()
    {
        $data['contents'] = $this->common->get_tbl_rowdata_by_params('tbl_cms_pages', '*', array('page_name'=>'about_us'));
        
        if(!empty($this->input->post('edit_about_us')) && $this->input->post('edit_about_us') == 'update')
        { 
            $this->form_validation->set_rules('contents','contents','required');
            $this->form_validation->set_error_delimiters('<div class="error">', '</div>');

            if($this->form_validation->run())     
            { 
                //Update user contents
                $this->pages_model->update_cms_pages('about_us',array('contents'=>$this->input->post('contents')));

                $this->session->set_flashdata('success_msg', "About Us updated successfully.");
                redirect('admin/page/about_us');
            }
            else
                $this->load->view($this->viewfolder.'about_us', $data);
        }
        else
        {
            $this->load->view($this->viewfolder.'about_us', $data);
        }
    }

    /*
    * Faq Listing
    */   
    function faq_list(){
        $this->load->view($this->viewfolder.'faq_listing');
    }

    /*
    ** Faq list
    */
    function ajax_list(){
        $list = $this->pages_model->get_datatables();

        $data = array();
        foreach ($list as $row_data) {
            /*Check status*/
           
                if($row_data['status'] == 'Active')
                    $status = '<a href="javascript:;" onclick="change_status('.$row_data['id'].',true);" class="badge badge-green bg-green ">Active</a >';
                else if($row_data['status'] == 'Inactive')
                    $status = '<a href="javascript:;" onclick="change_status('.$row_data['id'].',false);" class="badge badge-warning bg-warning">Inactive</a >';
                else
                    $status = '<a href="javascript:;" onclick="change_status('.$row_data['id'].',false);" class="badge badge-red bg-red">Deleted</a >'; 
            
                $action = '<a href="javascript:;" onclick="remove(' . $row_data['id'] . ');" class="btn btn-raised waves-effect waves-float waves-light-blue m-l-5"><i class="zmdi zmdi-delete"></i></a >'; 
            
                $action .= '<a href="'.site_url().'admin/page/faq_edit/'.base64_encode($row_data['id']).'" class="btn btn-raised waves-effect waves-float waves-light-blue m-l-5"><i class="zmdi zmdi-edit"></i></a>'; 
            
            $row_data['status'] = $status;
            $row_data['action'] = $action;

            $row_data['insertdate']=date('Y-m-d', strtotime($row_data['insertdate']));
            $data[] = $row_data;
        }
 
        $output = array(
            "draw" => isset($_REQUEST['draw'] ) ?$_REQUEST['draw'] :0,
            "recordsTotal" => $this->pages_model->total_record(),
            "recordsFiltered" => $this->pages_model->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    /*
    ** Function for update the status of faq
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
        $this->pages_model->change_status($ID,$state);
        // echo json_encode();
        echo "";
    }

    /*
    ** Function for remove faq
    */
    function remove($id)
    {
        $this->pages_model->remove($id);
        $this->session->set_flashdata('success_msg', 'Faq deleted successfully.');
    }

    /*
    * Function add FAQ 
    */
    function faq_add(){
        $data = $this->input->post();
        if($data){
            
            $this->common->add_data('tbl_faq',$data);

            $this->session->set_flashdata('success_msg', "Help & FAQ's addded successfully.");
            redirect('admin/page/faq_list');
        }else{
            $this->load->view($this->viewfolder.'faq_add');
        }
    }

    /*
    * Function edit FAQ 
    */
    function faq_edit(){
        $data = $this->input->post();
        if($data){
            
            $update = [
                "question" => $data['question'],
                "answer" => $data['answer']
            ];
            $this->common->update_data('tbl_faq',['id'=>$data['id']],$update);

            $this->session->set_flashdata('success_msg', "Help & FAQ's updated successfully.");
            redirect('admin/page/faq_list');
        }else{
            if (!$this->uri->segment(4)) {
                redirect('admin/page/faq_list');
            }
            $faq_id = base64_decode($this->uri->segment(4));
            $edit['result'] = $this->common->get_tbl_rowdata_by_params('tbl_faq','*',['id'=>$faq_id]);
            
            $this->load->view($this->viewfolder.'faq_edit',$edit);
        }
    }
}
