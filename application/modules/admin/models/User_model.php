<?php
class User_model extends CI_Model {

    function __construct(){
        parent::__construct();
        $this->output->enable_profiler(FALSE);        
    }

    /*Get total user count*/
    function total_record(){
        return $this->common->count_where_condition("tbl_user",array('status!='=>'Deleted'));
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
        $this->column_search = array("insertdate", "fullname" , "email" , "phone");
        $this->order = array('insertdate' => 'desc');

        $this->db->select("*,CONCAT('".IMAGE_USER."','',profile_image) as profile_image");
        $this->db->from('tbl_user');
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
    ** Function for the get user data
    */
    function get_user_data($user_id){
        $this->db->select("*,id,CONCAT('".IMAGE_USER."','',profile_image) as profile_image,(SELECT SUM(amount) FROM tbl_user_withdraw_request where user_id = '".$user_id."' and status = 'Active' limit 1) as total_withdraw , (SELECT sum(amount) FROM tbl_user_referral_earn where user_id = '".$user_id."' limit 1) as total_referral");
        $this->db->from('tbl_user');
        $this->db->where('id', $user_id);    
        $query = $this->db->get();
        // echo $this->db->last_query(); die;

        if($query->num_rows() >= 1){
            return $query->row_array();
        }
        else{
            return false;
        }
    }

    /*
    ** Function for get user device details
    */
    function get_user_device_data($user_id){
        $this->db->select("*");
        $this->db->from('tbl_user_device');
        $this->db->where('user_id', $user_id);    
        $query = $this->db->get();
        if($query->num_rows() >= 1){
            return $query->row_array();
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
            'status' => $state,
            'login' => "Offline"
        );

        if($state == "Inactive"){
            $this->db->where('user_id',$id);
            $this->db->update('tbl_user_device', array('token'=>""));
        }
         
        $this->db->where('id',$id);
        $this->db->update('tbl_user', $data_array);
    }

    /*
    ** Function for remove the customer details
    */
    function remove($id){


        $user_info = $this->db->get_where('tbl_user', array('id' => $id))->row();

        $data_array = array(
            'email' => $user_info->email."_Deleted",
            'phone' => $user_info->phone."_Deleted",
            'status' => "Deleted",
            'login' => "Offline"
        );
        
        $this->db->where(array('user_id' => $id,));
        $this->db->update('tbl_user_device', array('token'=>""));
        
        $this->db->where('id',$id);
        $this->db->update('tbl_user', $data_array);
    }


    /*
    ** Function for get user step
    */
    function get_user_total_step($id , $date){

        $filter = 'CURDATE()';

        if($date != ''){
            $filter = 'DATE("'.$date.'")';
        }

        $this->db->select('IFNULL(SUM(step), 0) as total_step');
        $this->db->from('tbl_user_step');
        $this->db->where('user_id', $id);
        $this->db->where(''.$filter.' = DATE(insertdate)', null, false);
        $query = $this->db->get();
        $result = $query->row();
        return $result->total_step;

    }

    /*
    ** Function for get user withdraw
    */
    function get_user_withdraw($id){

        $this->db->select('*');
        $this->db->from('tbl_user_withdraw_request');
        $this->db->where('user_id', $id);
        $query = $this->db->get();
        if($query->num_rows() > 0){
            return $query->result_array();
        }
        else{
            return [];
        }

    }


    /*
    ** Function for get user referral
    */
    // function get_user_referral($id){

    //     $this->db->select('ur.*, u.fullname as refer_by');
    //     $this->db->from('tbl_user_referral_earn ur');
    //     $this->db->join('tbl_user u', 'u.id = ur.by_user_id', 'inner');
    //     $this->db->where('ur.user_id', $id); // pass as integer
    //     $query = $this->db->get();
    //     if($query->num_rows() > 0){
    //         return $query->result_array();
    //     }
    //     else{
    //         return [];
    //     }

    // }

    function get_user_referral($id)
    {
        $sql = "
            SELECT t.*
            FROM (
                SELECT 
                    re.amount,
                    re.per,
                    re.insertdate,
                    CONCAT('Refer to ', u.fullname) AS referral_name
                FROM tbl_user_referral_earn re
                INNER JOIN tbl_user u ON u.id = re.by_user_id
                WHERE re.user_id = ?

                UNION ALL

                SELECT 
                    de.earn AS amount,
                    de.per,
                    de.insertdate,
                    'Steps Earning' AS referral_name
                FROM tbl_user_daily_earn de
                WHERE de.user_id = ?

                UNION ALL
                
                SELECT 
                    ade.amount,
                    '' as per,
                    ade.insertdate,
                    'Admin Deduct' AS referral_name
                FROM tbl_admin_deduct_earn ade
                WHERE ade.user_id = ?
            ) AS t
            ORDER BY t.insertdate DESC
        ";

        $query = $this->db->query($sql, [$id, $id,$id]);

        return ($query->num_rows() > 0) ? $query->result_array() : [];
    }
    

    function get_user_subscription_requests($user_id)
    {
        $this->db->select('sq.*, s.name AS sub_name');
        $this->db->from('tbl_subscription_request sq');
        $this->db->join('tbl_subscription s', 's.id = sq.subscription_id', 'inner');
        $this->db->where('sq.user_id', $user_id);
        $this->db->where_in('sq.status', ['Active', 'Inactive', 'Reject', 'Expire']);
        $this->db->order_by('sq.id', 'DESC');

        $query = $this->db->get();

        return ($query->num_rows() > 0) ? $query->result_array() : [];
    }


    function user_deduct_amount($amount,$user_id)
    {
        $this->db->set('earning', 'earning - '.$amount.'', FALSE);
        $this->db->where('id', $user_id);
        $this->db->update('tbl_user');
    }




 
}
?>