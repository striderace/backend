<?php
class Payment_request_model extends CI_Model {

    function __construct(){
        parent::__construct();
        $this->output->enable_profiler(FALSE);        
    }

    /*Get total user count*/
    function total_record(){
        return $this->common->count_where_condition("tbl_user_withdraw_request",array('status!='=>'Deleted'));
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
        $this->column_search = array("uk.insertdate", "k.fullname" , "uk.amount" , "uk.user_id" );
        $this->order = array('uk.insertdate' => 'desc');

        $this->db->select("uk.id , uk.user_id,uk.amount, uk.insertdate , u.fullname , uk.status");
        $this->db->from('tbl_user_withdraw_request uk');
        $this->db->join('tbl_user u', 'u.id = uk.user_id');

        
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
    function change_status($id,$state,$user_id,$amount){

        $data_array = array(
            'status' => $state
        );

        if($state == 'Reject'){
            $this->db->set('earning', 'earning + '.$amount.'', FALSE);
            $this->db->where('id', $user_id);
            $this->db->update('tbl_user');
        }

        
        $this->db->where('id',$id);
        $this->db->update('tbl_user_withdraw_request', $data_array);
    }

    /*
    ** Function for remove the customer details
    */
    function remove($id){

        $data_array = array(
            'status' => "Deleted"
        );
        
        $this->db->where('id',$id);
        $this->db->update('tbl_user_withdraw_request', $data_array);
    }

    /*
    ** Function for get user bank
    */
    function get_bank_detail($id){

        $this->db->select('*');
        $this->db->from('tbl_bank_detail');
        $this->db->where('user_id', $id);
        $query = $this->db->get();
        $result = $query->row();
        return $result;

    }


 
}
?>