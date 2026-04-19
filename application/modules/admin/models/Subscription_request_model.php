<?php
class Subscription_request_model extends CI_Model {

    function __construct(){
        parent::__construct();
        $this->output->enable_profiler(FALSE);        
    }

    /*Get total user count*/
    function total_record(){
        return $this->common->count_where_condition("tbl_subscription_request",array('status!='=>'Deleted'));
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
        $this->column_search = array("sq.insertdate", "u.fullname" , "u.email" , "s.name" , "sq.image");
        $this->order = array('insertdate' => 'desc');

        $this->db->select("u.fullname, u.email , sq.user_id , s.name , sq.id , sq.status , sq.insertdate , sq.start_date , sq.end_date , CONCAT('".IMAGE_SUBSCRIPTION."','',sq.image) as image");
        $this->db->from('tbl_subscription_request sq');
        $this->db->join('tbl_user u', 'u.id = sq.user_id');
        $this->db->join('tbl_subscription s', 's.id = sq.subscription_id');
        $this->db->where('sq.status !=', 'Deleted');

        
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

        if($state == 'Active'){
            $this->update_subscription($id,'Active');
        }

        if($state == 'Inactive'){
            $this->update_subscription($id,'Inactive');
        }

        $data_array = array(
            'status' => $state
        );
         
        $this->db->where('id',$id);
        $this->db->update('tbl_subscription_request', $data_array);
    }

    /*
    ** Function for update the subscription
    */
    function update_subscription($id,$type) {
        $this->db->select("sq.user_id, sq.per");
        $this->db->from('tbl_subscription_request sq');
        // $this->db->join('tbl_subscription s', 's.id = sq.subscription_id');
        $this->db->where('sq.id', $id);
        $query = $this->db->get();
        
        // Return the query result
        if ($query->num_rows() > 0) {
            $result = $query->row(); // Returns a single object

            // $data_array = [
            //     'percentage' => $result->per
            // ];
            // $this->db->where('id',$result->user_id);
            // $this->db->update('tbl_user', $data_array);
            if($type == 'Active'){
                $this->db->set('percentage', 'percentage + ' . (float)$result->per, false);
            }else if($type == 'Inactive'){
                $this->db->set('percentage', 'percentage - ' . (float)$result->per, false);
            }
            $this->db->where('id', $result->user_id);
            $this->db->update('tbl_user');

            return true;
        }
        return false;
    }

    /*
    ** Function for remove the customer details
    */
    function remove($id){

        $data_array = array(
            'status' => "Deleted"
        );
        
        $this->db->where('id',$id);
        $this->db->update('tbl_subscription_request', $data_array);
    }


 
}
?>