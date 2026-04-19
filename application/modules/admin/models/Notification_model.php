<?php
class Notification_model extends CI_Model {

    function __construct(){
        parent::__construct();
        $this->output->enable_profiler(FALSE);        
    }

    /*Get total count*/
    function total_notification_record(){
        $this->_get_notification_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }

    /*Get counts of datatable recourds*/
    function notification_count_filtered(){
        $this->_get_notification_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }

    /*notification data query*/
    function _get_notification_datatables_query()
    {
        $this->column_search = array('id','title','description','sent_date');
        $this->order = array('id' => 'desc'); // default order 

        $this->db->select("*");
        $this->db->from('tbl_blast_notification');
        // $this->db->where_not_in('status', array('Deleted'));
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
    function get_notification_datatables(){
        $this->_get_notification_datatables_query();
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

    function get_customerlist(){
        $this->db->select("id, fullname, CONCAT(country_code,' ', phone) as mobile");
        $this->db->from("tbl_user");
        $this->db->where("status != 'Deleted'");
        $this->db->order_by("id","asc");
        $query = $this->db->get();
        if($query->num_rows() > 0)
        {
            return $query->result_array();
        }
        else
        {
            return array();
        }
    }

    function get_ownerlist(){
        $this->db->select("id, CONCAT(first_name,' ',last_name) as full_name, CONCAT(country_code,' ', phone) as mobile");
        $this->db->from("tbl_user");
        $this->db->where("user_type","Hotel_Owner");
        $this->db->where("status != 'Deleted'");
        $this->db->order_by("id","asc");
        $query = $this->db->get();
        if($query->num_rows() > 0)
        {
            return $query->result_array();
        }
        else
        {
            return array();
        }
    }

    /*
    ** Function for the get notification data
    */
    function get_notification_data($blast_notification_id){
        $this->db->select("*");
        $this->db->from('tbl_blast_notification');
        $this->db->where('id', $blast_notification_id);    
        $query = $this->db->get();
        if($query->num_rows() >= 1){
            return $query->row_array();
        }
        else{
            return false;
        }
    }

    /*
     * function to add new notifications
     */
    function add_notification($params)
    {
        $this->db->insert('tbl_blast_notification',$params);
        return $this->db->insert_id();
    }
    
    // /*
    // ** Export badges
    // */
    // function export_badges(){
    //     $this->db->select("*");
    //     $this->db->from('tbl_badges');  
    //     $this->db->where_not_in('status', array('Deleted'));
    //     $query = $this->db->get();
    //     if($query->num_rows() >= 1){
    //         return $query->result_array();
    //     }
    //     else{
    //         return array();
    //     }
    // }

    /*
    ** Function for update the status
    */
    function change_status($id,$state){
        $data_array = array(
            'status' => $state,
        );

        $this->db->where('id',$id);
        $this->db->update('tbl_badges', $data_array);
    }

    /*
    ** Function for remove the badges details
    */
    function remove($id){
        $this->db->delete('tbl_blast_notification',array('id'=>$id));
    }
}
?>