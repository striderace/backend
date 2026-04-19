<?php
class Settings_model extends CI_Model {

    function __construct(){
        parent::__construct();
    }

    /*
     * Get settings list
    */
    function get_settings_list()
    { 
        $setting_list = $this->db->get_where('tbl_settings')->result_array();
            // return $setting_list;
        $settings = array();

        foreach ($setting_list as $settingkey => $settingvalue) {
            $settings[$settingvalue['attribute_name']] = $settingvalue['attribute_value'];
            $settings['sar_'.$settingvalue['attribute_name']]=$settingvalue['sar_attribute_value'];
        }
        return $settings;
    }

    /*
     * Get settings data
    */
    function get_settings_data($attribute_name)
    { 
        return $this->db->get_where('tbl_settings',array('attribute_name'=>$attribute_name))->row_array();
    }  
    
    /*
     * function to update tbl_settings
     */
    function update_settings($attribute_name, $value ,$sar_value)
    {
        $this->db->where('attribute_name',$attribute_name);
        $this->db->update('tbl_settings',array("attribute_value" => $value,"sar_attribute_value" => $sar_value));
    } 
}
?>