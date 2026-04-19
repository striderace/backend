<!-- Page Loader -->
  <div class="page-loader-wrapper">
      <div class="loader">        
        <div class="line"></div>
        <div class="line"></div>
        <div class="line"></div>
          <p>Please wait...</p>
          <div class="m-t-30"><img src="<?php echo base_url(); ?>assets/images/App.png" width="45" height="48" alt="Homey"></div>
      </div>
  </div>

<!-- Overlay For Sidebars -->
<div class="overlay"></div><!-- Search  -->

<!-- Top Bar -->
<nav class="navbar">
    <div class="col-12" style="background-color: #010201e0;">
        
        <div class="navbar-header text-center">
            <a href="javascript:void(0);" class="bars"></a>
            <a class="navbar-brand" href="<?php echo site_url();?>admin"><img src="<?php echo base_url('assets/images/App.png');?>" style="width:45px;height:40px" alt="<?php echo $this->site_name; ?>"></a>
     
        </div>

        <ul class="nav navbar-nav navbar-left">
            <li><a href="javascript:void(0);" class="ls-toggle-btn" data-close="true"><i class="zmdi zmdi-swap"></i></a></li>
        </ul>
        <ul class="nav navbar-nav navbar-right">  


            
            
            <li><a href="javascript:void(0)" onClick="return check_logout();" class="mega-menu" data-close="true"><i class="zmdi zmdi-power"></i></a></li>
        </ul>
    </div>
</nav>