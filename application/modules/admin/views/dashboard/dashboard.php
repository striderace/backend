<!doctype html>
<html class="no-js " lang="en">
   <head>
      <?php $data['title'] = "Dashboard";  $this->load->view('admin/inc/stylesheet',$data);  ?>
      <link rel="stylesheet" href="<?php echo site_url();?>assets/plugins/morrisjs/morris.css" />
      <link rel="stylesheet" href="<?php echo site_url();?>assets/css/ecommerce.css">
      <style type="text/css">
          .info-box-2 {
            box-shadow:none !important;
            }

      </style>
   </head>
   <body class="<?php echo THEME_COLOR; ?>">
      <!-- Top Bar -->
      <?php $this->load->view('admin/inc/header'); ?>
      <!-- Left Sidebar -->            
      <?php $data['pagename'] = "dashboard"; $data['subpagename'] = ""; $this->load->view('admin/inc/left-menu',$data); ?>
      <!-- Right Sidebar -->
      <?php $this->load->view('admin/inc/right-bar'); ?>
      <section class="content">
         <div class="block-header">
            <div class="row">
               <div class="col-lg-7 col-md-6 col-sm-12">
                  <h2>Dashboard
                     <small class="text-muted">Welcome to <?php echo APP_NAME; ?> Application</small>
                  </h2>
               </div>
               <div class="col-lg-5 col-md-6 col-sm-12">
                  <ul class="breadcrumb float-md-right">
                     <li class="breadcrumb-item"><a href="<?php echo site_url();?>admin/dashboard"><i class="zmdi zmdi-home"></i> <!-- <?php echo APP_NAME; ?> --></a></li>
                  </ul>
               </div>
            </div>
         </div>
         <?php
             $admin_id=$this->session->userdata('admin_id');
             $role=$this->session->userdata('role');
         ?>
         <div class="container-fluid">
            <div class="row clearfix social-widget">

              
                  <div class="col-xl-3 col-lg-4 col-md-4 col-6">
                     <a href="<?php echo base_url('admin/user/listing');?>">
                        <div class="card info-box-2 hover-zoom-effect facebook-widget shake1 animated1">
                           <div class="icon"><i class="zmdi zmdi-account-o animated infinite"></i></div>
                           <div class="content">
                              <div class="text">User</div>
                              <div class="counter number" id="user_counts"><?php echo $user;?></div>
                           </div>
                        </div>
                     </a>
                  </div>
            </div>
            
            <!-- <?php $this->load->view('admin/inc/footer'); ?>         -->
         </div>
      </section>
      <!-- Jquery Core Js --> 
      <?php $this->load->view('admin/inc/scripts'); ?>
      <script src="<?php echo site_url();?>assets/bundles/morrisscripts.bundle.js"></script><!-- Morris Plugin Js -->
      <script src="<?php echo site_url();?>assets/bundles/sparkline.bundle.js"></script> <!-- Sparkline Plugin Js -->
      <script src="<?php echo site_url();?>assets/bundles/knob.bundle.js"></script> <!-- Jquery Knob Plugin Js -->
      <script src="<?php echo site_url();?>assets/js/pages/charts/jquery-knob.min.js"></script>
      <script type="text/javascript">
         $(function () {
             "use strict";  
             initSparkline();    
             getMorris('area', 'area_chart');
         });
       
         //===============================================================================
         function initSparkline() {
         $(".sparkline").each(function () {
         var $this = $(this);
         $this.sparkline('html', $this.data());
         });
         }
         //===============================================================================
         $(window).scroll(function() {
         $('.card .sparkline').each(function(){
         var imagePos = $(this).offset().top;
         
         var topOfWindow = $(window).scrollTop();
         if (imagePos < topOfWindow+400) {
             $(this).addClass("pullUp");
         }
         });
         });
      </script>
   </body>
</html>

