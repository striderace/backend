 <!-- ========== Left Sidebar Start ========== -->
 <aside id="leftsidebar" class="sidebar"> 
    <!-- User Info -->
    <div class="user-info">
        <div class="image"> <img src="<?php echo $this->session->userdata('admin_profile_image');?>" width="48" height="48" alt="Admin" /> </div>
        <div class="info-container">
            <div class="name" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" role="button"><?php echo $this->session->userdata('admin_name');?></div>
            <div class="email"><?php $out = strlen($this->session->userdata('admin_email')) > 15 ? substr($this->session->userdata('admin_email'),0,15)."..." : $this->session->userdata('admin_email'); echo $out;?></div>
        </div>
        <div class="btn-group user-helper-dropdown"> <i class="material-icons" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" role="button"> keyboard_arrow_down </i>
            <ul class="dropdown-menu slideUp">
                <li><a href="<?php echo site_url('admin/profile/edit_profile');?>"><i class="material-icons">person</i>Profile</a></li>
                <!-- <li><a href="<?php echo base_url('admin/settings') ?>"><i class="material-icons">settings</i><span>Settings</span> </a></li> -->
                <li><a href="javascript:void(0)" onClick="return check_logout();"><i class="material-icons">power</i> Logout</a></li>
            </ul>
        </div>
    </div>

    <!-- #User Info --> 
    <!-- Menu -->
    <div class="menu">
        <ul class="list">
            
            
            <li class="<?php echo ($pagename != "" && isset($pagename) && $pagename == 'dashboard') ? "active" : ""; ?> open">
                <a href="<?php echo base_url('admin/dashboard') ?>"><i class="fui-home"></i><span>Dashboard</span> </a> 
            </li>

           

            <li class="<?php echo ($pagename != "" && isset($pagename) && $pagename == 'user') ? "active" : ""; ?> open">
                <a href="<?php echo base_url('admin/user/listing') ?>"><i class="zmdi zmdi-account-o"></i><span>User</span><span id="user_counts" class="label label-app pull-right"></span> </a>
            </li>


            <li class="<?php echo ($pagename != "" && isset($pagename) && $pagename == 'subscription') ? "active" : ""; ?> open">
                <a href="<?php echo base_url('admin/subscription/listing') ?>"><i class="zmdi zmdi-mall"></i><span>Subscription</span> </a>
            </li>


            <li class="<?php echo ($pagename != "" && isset($pagename) && $pagename == 'subscription_request') ? "active" : ""; ?> open">
                <a href="<?php echo base_url('admin/subscription_request/listing') ?>"><i class="zmdi zmdi-comment-alert"></i><span>Subscription Request</span> </a>
            </li>

            <li class="<?php echo ($pagename != "" && isset($pagename) && $pagename == 'kyc_request') ? "active" : ""; ?> open">
                <a href="<?php echo base_url('admin/kyc_request/listing') ?>"><i class="zmdi zmdi-pin-account"></i><span>KYC Request</span> </a>
            </li>

            <li class="<?php echo ($pagename != "" && isset($pagename) && $pagename == 'payment_request') ? "active" : ""; ?> open">
                <a href="<?php echo base_url('admin/payment_request/listing') ?>"><i class="zmdi zmdi-money-box"></i><span>Payment Request</span> </a>
            </li>
           

           
            <li class="<?php echo ($pagename != "" && isset($pagename) && $pagename == 'contactus') ? "active" : ""; ?> open">
                <a href="<?php echo base_url('admin/contactus/listing') ?>"><i class="zmdi zmdi-email"></i><span>Contact Us</span></a>
            </li> 
            

           
            
            <li class="<?php echo ($pagename != "" && isset($pagename) && $pagename == 'page') ? "active" : ""; ?> open"> 
                <a href="javascript:void(0);" class="menu-toggle"><i class="zmdi zmdi-file"></i><span>Page contents</span></a>
                <ul class="ml-menu">
                    <li class="<?php echo ($pagename == "page" && $subpagename == "terms_privacy_policy")? "active" : ""; ?> open"> <a href="<?php echo base_url('admin/page/terms_privacy_policy')?>">Terms & Conditions</a></li>
                    <li class="<?php echo ($pagename == "page" && $subpagename == "privacy_policy")? "active" : ""; ?> open"> <a href="<?php echo base_url('admin/page/privacy_policy')?>">Privacy Policy</a></li>
                    <li class="<?php echo ($pagename == "page" && $subpagename == "help_faqs")? "active" : ""; ?> open"> <a href="<?php echo base_url('admin/page/faq_list')?>">Help & FAQ's</a></li>
                    <li class="<?php echo ($pagename == "page" && $subpagename == "about_us")? "active" : ""; ?> open"> <a href="<?php echo base_url('admin/page/about_us')?>">About Us</a></li>
                </ul>
            </li>

            
            <li class="<?php echo ($pagename != "" && isset($pagename) && $pagename == 'notification') ? "active" : ""; ?> open">
                <a href="<?php echo base_url('admin/notification/listing') ?>"><i class="zmdi zmdi-notifications-add"></i><span>Notifications</span> </a>
            </li>

           

            <li><a href="javascript:void(0)" onClick="return check_logout();"><i class="zmdi zmdi-power"></i><span>Logout</span></a></li>

        </ul>
    </div>
    <!-- #Menu --> 
</aside>