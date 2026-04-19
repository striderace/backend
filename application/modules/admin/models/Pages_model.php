<?php
class Pages_model extends CI_Model
{
    public $column_search = array('q.question', 'q.answer');
    public $order = array('q.id' => 'desc');

    function __construct()
    {
        error_reporting(E_ERROR);
        parent::__construct();
        $this->load->database();
        $this->utc_time = time();
        $this->output->enable_profiler(false);
    }

    /*Get total user count*/
    function total_record(){
        return $this->common->count_where_condition("tbl_faq",array('status!='=>'Deleted'));
    }

    /*Get counts of datatable recourds*/
    function count_filtered(){
        $this->_get_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }

    /*User data query*/
    function _get_datatables_query()
    {
        $this->column_search = array("insertdate", "question" , "answer");
        $this->order = array('insertdate' => 'desc');

        $this->db->select("*");
        $this->db->from('tbl_faq');
        $this->db->where('status!=','Deleted');  

        
        if(isset($_REQUEST['search']['value']) && $_REQUEST['search']['value'] != '') // if datatable send POST for search
        {
            $i = 0;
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
    ** Function for update the status
    */
    function change_status($id,$state){
        $data_array = array(
            'status' => $state
        );
         
        $this->db->where('id',$id);
        $this->db->update('tbl_faq', $data_array);
    }

    /*
    ** Function for remove the customer details
    */
    function remove($id){

        $data_array = array(
            'status' => "Deleted"
        );
        
        $this->db->where('id',$id);
        $this->db->update('tbl_faq', $data_array);
    }

    /*
    * function to update tbl_content_pages
    */
    function update_cms_pages($page_name,$params)
    {
        $this->db->where('page_name',$page_name);
        $this->db->update('tbl_cms_pages',$params);
    }
}
