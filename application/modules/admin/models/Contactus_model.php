<?php
class Contactus_model extends CI_Model {

    function __construct(){
        parent::__construct();
        $this->output->enable_profiler(FALSE);        
    }

    /*Get total contactus count*/
    function total_record(){
        return $this->common->count("tbl_contact_us");
    }

    /*Get counts of datatable recourds*/
    function count_filtered(){
        $this->_get_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }

    /*contactus data query*/
    function _get_datatables_query()
    {
        $this->column_search = array("c.id","c.insertdate","c.fullname","c.email","c.subject","c.description","c.status");
        $this->order = array('c.id' => 'desc'); // default order 

        $this->db->select("c.*");
        $this->db->from('tbl_contact_us as c');
        $this->db->join('tbl_user as u', 'c.user_id = u.id');
        $i = 0;
        if(isset($_REQUEST['search']['value']) && $_REQUEST['search']['value'] != '') // if datatable send POST for search
        {
            foreach ($this->column_search as $item){ // loop column 
                if($i===0){ // first loop
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item,$_REQUEST['search']['value']);
                }
                else{
                    $this->db->or_like($item, $_REQUEST['search']['value']);
                }
                if(count($this->column_search) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
                $i++;
            }
        }

        if(isset($_REQUEST['order'][0]) && $_REQUEST['order'][0]['column']) // here order processing
        {
            $this->db->order_by($this->column_search[$_REQUEST['order'][0]['column']], $_REQUEST['order'][0]['dir']);
        } 
        else 
        {
            $this->db->order_by(key($this->order), $this->order[key($this->order)]);
        }

    }
    
    /*Get datatable result*/
    function get_datatables(){
        $this->_get_datatables_query();
        if($_REQUEST['length'] != -1)
        $this->db->limit($_REQUEST['length'], $_REQUEST['start']);
        $query = $this->db->get();
        if($query->num_rows() > 0){
            return $query->result_array();
        }
        else{
            return false;
        }
    }

    /*
    ** Function for the get contactus data
    */
    function get_contactus_data($contactus_id){
        $this->db->select("c.*,u.full_name, CONCAT('".IMAGE_USER."','',u.profile_image) as profile_image");
        $this->db->from('tbl_contact_us as c');
        $this->db->join('tbl_user as u', 'c.user_id = u.id');
        $this->db->where('c.id', $contactus_id);    
        $query = $this->db->get();
        if($query->num_rows() >= 1){
            return $query->row_array();
        }
        else{
            return array();
        }
    }

}
?>