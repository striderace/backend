<!DOCTYPE html>
<html>
<head>
	<title><?php echo APP_NAME;?></title>
	<?php
        echo $this->load->view('website/common/inventor_css.php'); 
    ?>
</head> 
<body lang="en-IN" dir="ltr" style="background: transparent;">
	<!-- Button trigger modal --> 
            <div class="modal fade sucessful-modal" id="sucessful" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content main-bg border-0">
                        <div class="modal-header border-bottom-0 pb-0">
                        </div>
                        <div class="modal-body pb-5 pt-0 text-center">
                            <img src="<?php echo base_url('assets/webassets/');?>assets/images/sucessful.png" alt="sucessful" class="mb-3">
                            <h5 class="mb-3">Payment successfully!</h5>
                            <?php if($this->session->userdata('user_info')['user_type'] == 'I') { ?>
                            	<a href="<?php echo base_url('website/inventor'); ?>"  class="text-uppercase d-inline-block px-5 py-2 mt-0 rounded-pill text-white theme-grident">
                            <?php }else{ ?>
                            	<a href="<?php echo base_url('website/sponsor'); ?>"  class="text-uppercase d-inline-block px-5 py-2 mt-0 rounded-pill text-white theme-grident">
                            <?php } ?>
                                Go To Home
                            </a>
                        </div> 
                    </div>
                </div>
            </div>
            <!--end-modal-->
	
<?php 
	$request = array(
		'reference' => $_REQUEST['reference']
	);
$response=post_curl("general/transaction_detail",$request,null); // transaction_detail

// $question_info = array(
// 					'clan_id' => $this->session->userdata('edit_question')['clan_id'],
// 					'clan_question_id' => $this->session->userdata('edit_question')['clan_question_id'],
// 					'question' => $this->session->userdata('edit_question')['question'],
// 					'color_id' => $this->session->userdata('edit_question')['color_id'],
// 					'reward_amount' => $this->session->userdata('edit_question')['reward_amount'],
// 				);
// 				echo "<pre>";
// 				print_r($question_info); die;

// if payment is for promote invention

if($response['data']['pay_with'] == 'W' && $response['data']['type'] == 'Promote_invention'){

	$token = (!empty($this->session->userdata('user_info'))) ? $this->session->userdata('user_info')['token'] : $this->session->userdata('token');
		$params = array(
			'reference' => $_REQUEST['reference']
		);
	$verify=post_curl("general/verify_transaction",$params,$token); // verify_transaction
	if($verify['data']['status'] == 'success'){
		$promote = array(
			'invention_id' => $response['data']['type_id']
		);
		$promote_invention=post_curl("inventor/promote_invention",$promote,$token); // promote_invention
			if($promote_invention['code'] == '1'){
				$this->session->set_userdata('Promote_invention','Payment Successfully');
				redirect('website/inventor');
			}else{ 
				$this->session->set_userdata('Promote_invention',$promote_invention['message']);
				redirect('website/inventor');
			}
	}else{
		$this->session->set_userdata('Promote_invention',$verify['message']);
		redirect('website/inventor');
	}


} elseif($response['data']['pay_with'] == 'W' && $response['data']['type'] == 'Monitor_sponsorship'){
	$token = (!empty($this->session->userdata('user_info'))) ? $this->session->userdata('user_info')['token'] : $this->session->userdata('token');
		$params = array(
			'reference' => $_REQUEST['reference'],
			'type_id' => $response['data']['type_id']
		);
	$verify=post_curl("general/verify_transaction",$params,$token); // verify_transaction
	if($verify['data']['status'] == 'success'){
		$this->session->set_userdata('Monitor_sponsorship','Payment Successfully');
		redirect('website/sponsor');
			
	}else{
		$this->session->set_userdata('Monitor_sponsorship',$verify['message']);
		redirect('website/sponsor');
	}
} elseif($response['data']['pay_with'] == 'W' && $response['data']['type'] == 'Clan_winner' && $this->session->userdata('clan_question') == 'ON'){
	$this->session->unset_userdata('clan_question');
	$token = (!empty($this->session->userdata('user_info'))) ? $this->session->userdata('user_info')['token'] : $this->session->userdata('token');
		$params = array(
			'reference' => $_REQUEST['reference'],
			'type_id' => $response['data']['type_id']
		);
	$verify=post_curl("general/verify_transaction",$params,$token); // verify_transaction
	if($verify['data']['status'] == 'success'){

				$question_info = array(
					'clan_id' => $this->session->userdata('edit_question')['clan_id'],
					'clan_question_id' => $this->session->userdata('edit_question')['clan_question_id'],
					'question' => $this->session->userdata('edit_question')['question'],
					'color_id' => $this->session->userdata('edit_question')['color_id'],
					'reward_amount' => $this->session->userdata('edit_question')['reward_amount'],
				);

		$edit_question=post_curl("clan/edit_question",$question_info,$token); // edit_question
			if($edit_question['code'] == '1'){
				$this->session->set_userdata('Clan_winner','Payment Successfully');
				if($this->session->userdata('user_info')['user_type'] == 'I') {
					redirect('website/inventor');
				}else{
					redirect('website/sponsor');
				}
			}else{ 
				$this->session->set_userdata('Clan_winner',$edit_question['message']);
				if($this->session->userdata('user_info')['user_type'] == 'I') {
					redirect('website/inventor');
				}else{
					redirect('website/sponsor');
				}
			}
	}else{
		$this->session->set_userdata('Clan_winner',$verify['message']);
		if($this->session->userdata('user_info')['user_type'] == 'I') {
			redirect('website/inventor');
		}else{
			redirect('website/sponsor');
		}
	}
} elseif($response['data']['pay_with'] == 'W' && $response['data']['type'] == 'Clan_winner'){
	$token = (!empty($this->session->userdata('user_info'))) ? $this->session->userdata('user_info')['token'] : $this->session->userdata('token');
		$params = array(
			'reference' => $_REQUEST['reference'],
			'type_id' => $response['data']['type_id']
		);
	$verify=post_curl("general/verify_transaction",$params,$token); // verify_transaction
	if($verify['data']['status'] == 'success'){
		$this->session->set_userdata('Clan_winner','Payment Successfully');
			if($this->session->userdata('user_info')['user_type'] == 'I') {
				redirect('website/inventor');
			}else{
				redirect('website/sponsor');
			}
	}else{
		$this->session->set_userdata('Clan_winner',$verify['message']);
		if($this->session->userdata('user_info')['user_type'] == 'I') {
			redirect('website/inventor');
		}else{
			redirect('website/sponsor');
		}
	}
} elseif($response['data']['pay_with'] == 'W' && $response['data']['type'] == 'Sponsorship'){
	$token = (!empty($this->session->userdata('user_info'))) ? $this->session->userdata('user_info')['token'] : $this->session->userdata('token');
		$params = array(
			'reference' => $_REQUEST['reference']
		);
	$verify=post_curl("general/verify_transaction",$params,$token); // verify_transaction
	if($verify['data']['status'] == 'success'){
		$accept = array(
			'invention_id' => $this->session->userdata('invention_id'),
			'request_id' => $response['data']['type_id'],
			'sponsorship_type_id' => $this->session->userdata('sponsorship_id'),
			'sponsored' => $response['data']['transaction_amount'],
		);
		$request_accept=post_curl("sponsor/request_accept",$accept,$token); // request_accept
		if($request_accept['code'] == '1'){
			$this->session->set_userdata('Sponsorship','Payment Successfully');
			redirect('website/sponsor');
		}else{ 
			$this->session->set_userdata('Sponsorship',$request_accept['message']);
			redirect('website/sponsor');
		}
			
	}else{
		$this->session->set_userdata('Sponsorship',$verify['message']);
		redirect('website/sponsor');
	}
}
		

?>

	<?php
        echo $this->load->view('website/common/inventor_script.php'); 
    ?>

</body>
</html>