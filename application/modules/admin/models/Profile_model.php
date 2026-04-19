<?php

class Profile_model extends CI_Model 
{
    function __construct(){
        parent::__construct();
    }

    /*
    * Get login admin details
    */
    function get_admin($id){        
		$this->db->select("*,CONCAT('".IMAGE_ADMIN."','',profile_image) as profile_image");
		$this->db->from('tbl_admin');
		$this->db->where('id',$id);
		$this->db->limit(1);
		$query = $this->db->get();
        //echo $this->db->last_query();die;
		if($query->num_rows() == 1){
            $row = $query->row_array();
            return $row;
		}
		else{
			return false;
		}
	}  

	/*
	* Get admin by id
	*/
	function get_admin_by_id($id){        
		$this->db->select("*");
		$this->db->from('tbl_admin');
		$this->db->where('id',$id);
		$this->db->limit(1);
		$query = $this->db->get();
        if($query->num_rows() == 1){
            $row = $query->row_array();
            return $row;
		}
		else{
			return false;
		}
	}  
}
?>