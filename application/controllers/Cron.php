<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/* 
 * Project  : My Travel Book
 * Date     : 
*/
class Cron extends CI_Controller {

    function __construct()
    {   
        // Construct the parent class
        parent::__construct();
        $this->load->model('common');
    }

    /*
    * Send premium membership expiration reminder. Before 7 day to expiry
    * Cron call every: 1 day
    */
    function premium_expiration_reminder(){      

        $this->db->select('*, TIMESTAMPDIFF(DAY, end_datetime, NOW()) as expiry_day_diff');
        $this->db->from('tbl_subscription_history');
        $this->db->where('status', 'Active');
        $this->db->where('TIMESTAMPDIFF(DAY, end_datetime, NOW()) >=', -7);
        $query = $this->db->get(); 
        //echo $this->db->last_query();die;
        if($query->num_rows() > 0)
        {
            $subscription_list = $query->result_array();

            $expiry_notification_users = array();
            $partial_expiry_notification_users = array();
            $fully_expired_notification_users = array();

            foreach ($subscription_list as $subscriptionkey => $subscription) {
                //Send expiry reminder notification before 7 day till to expire
                if($subscription['expiry_day_diff'] < 0)
                {
                    $expiry_notification_users[] = $subscription['user_id'];
                }
                else if($subscription['expiry_day_diff'] >= 0 && $subscription['expiry_day_diff'] < 7) //expired notification
                {
                    $partial_expiry_notification_users[] = $subscription['user_id'];
                    if($subscription['expiry_day_diff'] == 0)  //Partially expired
                    {
                        //Update user premium status
                        $this->db->where('id', $subscription['user_id']);
                        $this->db->update('tbl_user',array('is_premium' => 0));
                        
                        //Update subscription status
                        $this->db->where('id', $subscription['id']);
                        $this->db->update('tbl_subscription_history',array('status'=>'Partial Expired'));
                    }
                }
                else if($subscription['expiry_day_diff'] >= 7) //Fully expired and loos data
                {
                    $fully_expired_notification_users[] = $subscription['user_id'];

                    //Update subscription status
                    $this->db->where('id', $subscription['id']);
                    $this->db->update('tbl_subscription_history',array('status'=>'Expired'));

                    //Remove old images/video
                    $this->db->select('*');
                    $this->db->from('tbl_group_timeline_media');
                    $this->db->where('status', 'Active');
                    $this->db->where('user_id', $subscription['user_id']);
                    $media_query = $this->db->get(); 
                    //echo $this->db->last_query();die;
                    if($media_query->num_rows() > 0)
                    {
                        foreach ($media_query->result_array() as $mediakey => $media) {
                            //Delete old media from S3
                            $this->common->removeImageS3("timeline/".$media['media']);    
                            
                            //Update media status
                            $replace_media = ($media['type'] == "Photo") ? "media_image.jpeg" : "media_video.jpg";
                            $this->db->where('id', $media['id']);
                            $this->db->update('tbl_group_timeline_media',array('media'=>$replace_media,'status'=>'Deleted'));
                        }
                        
                    }
                }
            }

            //Send expiry notification reminder to users
            if(!empty($expiry_notification_users))
            {
                //Send notification
                $push_message = 'Your premium subscription expires soon! Please upgrade it on time.';
                $notification_params = array(
                    "user_id" => implode(',', $expiry_notification_users),
                    "add_notification" => "No",
                    "message" => $push_message,
                    "flag" => "subscription_expiry_reminder"
                );
                $this->common->send_notification($notification_params);

                echo "<br>Expiry reminder notification sent.";
            }

            //Send partial expiry notification reminder to users
            if(!empty($partial_expiry_notification_users))
            {
                //Send notification
                $push_message = 'Your premium subscription expired! Please upgrade it otherwise your gallery data will be lost.';
                $notification_params = array(
                    "user_id" => implode(',', $partial_expiry_notification_users),
                    "add_notification" => "No",
                    "message" => $push_message,
                    "flag" => "subscription_expiry_reminder"
                );
                $this->common->send_notification($notification_params);

                echo "<br>Partial expiry reminder notification sent.";
            }

            //Send fully expiry notification to users
            if(!empty($fully_expired_notification_users))
            {
                //Send notification
                $push_message = 'Your premium subscription expired! You lost your gallery data.';
                $notification_params = array(
                    "user_id" => implode(',', $fully_expired_notification_users),
                    "add_notification" => "No",
                    "message" => $push_message,
                    "flag" => "subscription_expiry_reminder"
                );
                $this->common->send_notification($notification_params);

                echo "<br>Fully expired notification sent.";
            }
        }
        else
            echo "<br>No active subscription found.";
    }
}
?>