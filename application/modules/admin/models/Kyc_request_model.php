<?php
class Kyc_request_model extends CI_Model {

    function __construct(){
        parent::__construct();
        $this->output->enable_profiler(FALSE);        
    }

    /*Get total user count*/
    function total_record(){
        return $this->common->count_where_condition("tbl_user_kyc",array('status!='=>'Deleted'));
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
        $this->column_search = array("uk.insertdate", "uk.fullname" , "uk.country_code" , "uk.phone" , "uk.country" , "uk.address" , "uk.dob" );
        $this->order = array('insertdate' => 'desc');

        $this->db->select("uk.id , uk.user_id,uk.fullname, uk.country_code , uk.phone , uk.country , uk.address , uk.dob , uk.status , CONCAT('".IMAGE_USER."','',uk.upload_doc) as image , IF(uk.upload_doc_two != '' , CONCAT('".IMAGE_USER."','',uk.upload_doc_two) , '') as image_two, IF(uk.selfie != '' , CONCAT('".IMAGE_USER."','',uk.selfie) , '') as selfie_image");
        $this->db->from('tbl_user_kyc uk');
        $this->db->where('uk.status !=', 'Deleted');

        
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
    function change_status($id,$state,$reason=null){

        $data_array = array(
            'status' => $state,
            'reason' => $reason,
        );
         
        $this->db->where('id',$id);
        $this->db->update('tbl_user_kyc', $data_array);
    }

    /*
    ** Function for remove the customer details
    */
    function remove($id){

        $data_array = array(
            'status' => "Deleted"
        );
        
        $this->db->where('id',$id);
        $this->db->update('tbl_user_kyc', $data_array);
    }


 
}
?>