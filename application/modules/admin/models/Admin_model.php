<?php
class Admin_model extends CI_Model {

    function __construct(){
        parent::__construct();
        $this->output->enable_profiler(FALSE);   
        $this->admin_id = $this->session->userdata('admin_id');     
    }

    private function _get_datatables_query()
    {
        $this->column_search = array('name','email','mobile');
        $this->order = array('id' => 'DESC'); // default order 

        $this->db->select("*,id,CONCAT('".IMAGE_ADMIN."','',profile_image) as profile_image,FROM_UNIXTIME(insertdate,'%Y-%m-%d %h:%i:%s') as insertdate");
        $this->db->from('tbl_admin');
        $this->db->where('id !=',$this->admin_id);
        $i = 0;
        foreach ($this->column_search as $item){ // loop column 
            if(isset($_REQUEST['search'])){ // if datatable send POST for search
                if($i===0){ // first loop
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_REQUEST['search']);
                }
                else{
                    $this->db->or_like($item, $_REQUEST['search']);
                }
                if(count($this->column_search) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }
         
        if(isset($_REQUEST['order'])){ // here order processing
            $this->db->order_by($_REQUEST['sort'], $_REQUEST['order']);
        } 
        else if(isset($this->order)){
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }
 
    function get_datatables(){
        $this->_get_datatables_query();
        if($_REQUEST['limit'] != -1)
        $this->db->limit($_REQUEST['limit'], $_REQUEST['offset']);
        $query = $this->db->get();
        if($query->num_rows() > 0){
            return $query->result();
        }
        else{
            return false;
        }
    }
 
    function count_filtered(){
        $this->_get_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }

    //Get admin Data
    function get_admin_data($admin_id){
        $this->db->select("*,id,CONCAT('".IMAGE_ADMIN."','',profile_image) as profile_image");
        $this->db->from('tbl_admin');
        $this->db->where('id', $admin_id);    
        $query = $this->db->get();
        if($query->num_rows() >= 1){
            return $query->row_array();
        }
        else{
            return false;
        }
    }

    /*
     * Get admin by id
     */
    function get_admin($id)
    {
        return $this->db->get_where('tbl_admin',array('id'=>$id))->row_array();
    }
    
    /*
     * Get all admin
     */
    function get_all_admin()
    {
        return $this->db->get_where('tbl_admin',array('role'=> 'A'))->result_array();
    }

    /*
     * Get all the admin menu
    */
    function get_all_Menu() 
    {
        $this->db->select('*');
        $this->db->from('tbl_admin_menu');
        $this->db->where('is_active', 1);
        $this->db->where('menu_parent_id',0);
        $this->db->where('id !=', 1);
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            $result = $query->result_array();
            return $result;
        } else {
            return false;
        }
    }

    /*
     * Get the admin menus
    */
    function get_admin_menus($admin_id) 
    {
        $this->db->select('am.id,menu_page_title,controller_name,controller_path,menu_parent_id,menu_listed_in_menu');
        $this->db->from('tbl_admin_menu as am');
        $this->db->join('tbl_admin_user_permissions aup', 'aup.admin_menu_id = am.id');
        $this->db->where('aup.adm_user_id', $admin_id);
        $this->db->where('aup.is_active', 1);
        $this->db->where('am.is_active', 1);
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            $result = $query->result_array();
            return $result;
        } else {
            return false;
        }
    }

    /*
     * function to delete user permissions
     */
    function delete_user_permissions($admin_id)
    {
        $this->db->delete('tbl_admin_user_permissions',array('adm_user_id'=>$admin_id));
    }

     /*
     * function to add new user_permissions
     */
    function add_user_permissions($params)
    {
        $this->db->insert_batch('tbl_admin_user_permissions',$params);
        return $this->db->insert_id();
    }

    //admin state
    function admin_state($id,$state){
        $data_array = array(
            'status' => $state,
            'login' => "Offline"
        );
        $this->db->where('id',$id);
        $this->db->update('tbl_admin', $data_array);
    }

    //add admin
    function add_admin($params)
    {
        $this->db->insert('tbl_admin',$params);
        return $this->db->insert_id();
    }

    function export(){
        $this->column_search = array('name','email','mobile');
        $this->order = array('l.id' => 'DESC'); // default order 

        $this->db->select("u.*,
        CONCAT('".IMAGE_BASE_URL.USER_IMAGE."','',profile_image) as profile_image");
        $this->db->from('tbl_user u');
        
        $i = 0;
        if(isset($this->session->userdata['session_aray']['search'])) // if datatable send POST for search
        {
            foreach ($this->column_search as $item) // loop column 
            {
                if($i===0) // first loop
                {
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $this->session->userdata['session_aray']['search']);
                }
                else
                {
                    $this->db->or_like($item, $this->session->userdata['session_aray']['search']);
                }
 
                if(count($this->column_search) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
                
                $i++;
            }
        }
        $query = $this->db->get();      

        if($query->num_rows() > 0)
        {
            return $query->result_array();
        }
        else
        {
            return false;
        }
    }
}
?>