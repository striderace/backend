<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings extends MY_Controller {

	private $view_folder = 'admin/settings/';
    function __construct(){
        parent::__construct();
        $this->load->model('admin/settings_model');
    }

    /*load settings page*/
	function index(){
        $data['result'] = $this->settings_model->get_settings_list();
        // echo "<pre>";
        // print_r($data); die;
        
        $this->load->view($this->view_folder."edit", $data);
	}

    /*Edit setting information*/
    function edit()
    {
        
      
        $this->form_validation->set_rules('commission','Commission (%)','required|xss_clean');
        $this->form_validation->set_rules('taxes_service','taxes service amount','required|xss_clean');
        $this->form_validation->set_rules('cancellation_fee','cancellation fee amount','required|xss_clean');
        $this->form_validation->set_rules('sar_taxes_service','taxes service amount','required|xss_clean');
        // $this->form_validation->set_rules('sar_cancellation_fee','cancellation fee amount','required|xss_clean');
        $this->form_validation->set_error_delimiters('<div class="error">', '</div>');
        if($this->form_validation->run())   
        {   
            //update settings
            //$this->settings_model->update_settings('vat_tax_percentage',$this->input->post('vat_tax_percentage'));
            //$this->settings_model->update_settings('delivery_charge_per_mile',$this->input->post('delivery_charge_per_mile'));
            
            $this->settings_model->update_settings('commission',$this->input->post('commission'),NULL);
            $this->settings_model->update_settings('taxes_service',$this->input->post('taxes_service'),$this->input->post('sar_taxes_service'));
            $this->settings_model->update_settings('cancellation_fee',$this->input->post('cancellation_fee'),NULL);

            $this->session->set_flashdata('success_msg', 'Settings updated successfully.');
            redirect('admin/settings');
        }
        else
        {
            $data['result'] = $this->input->post();
            $this->load->view($this->view_folder.'edit',$data);
        }
    }
}
