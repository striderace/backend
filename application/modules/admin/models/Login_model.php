<?php
class Login_model extends CI_Model 
{
    function __construct(){
        parent::__construct();
        $this->output->enable_profiler(FALSE);
    }

    function login($email, $password){        
		$this->db->select("*,CONCAT('".IMAGE_ADMIN."','',profile_image) as profile_image");
		$this->db->from('tbl_admin');
		$this->db->where('email', $email);
		$this->db->where('password',openssl_encrypt($this->input->post('password'), ENC_METHOD, SECRET, 0, IV));
        $this->db->limit(1);
		$query = $this->db->get();
        //echo $this->db->last_query();die;
		if($query->num_rows() == 1){
            $row = $query->row();
            return $row;
		}
		else{
			return false;
		}
	}  
}
?>