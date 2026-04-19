<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="A fully featured admin theme which can be used to build CRM, CMS, etc.">
	<meta name="author" content="Coderthemes">

	<link rel="shortcut icon" href="<?php echo base_url();?>assets/images/favicon.png">

	<title><?php echo $this->site_name; ?> Admin lock Screen</title>

	<link href="<?php echo base_url();?>assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
	<link href="<?php echo base_url();?>assets/css/core.css" rel="stylesheet" type="text/css" />
	<link href="<?php echo base_url();?>assets/css/components.css" rel="stylesheet" type="text/css" />
	<link href="<?php echo base_url();?>assets/css/icons.css" rel="stylesheet" type="text/css" />
	<link href="<?php echo base_url();?>assets/css/pages.css" rel="stylesheet" type="text/css" />
	<link href="<?php echo base_url();?>assets/css/responsive.css" rel="stylesheet" type="text/css" />

	<!-- HTML5 Shiv and Respond.js IE8 support of HTML5 elements and media queries -->
	<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
        <![endif]-->

        <script src="assets/js/modernizr.min.js"></script>

    </head>
    <body>

    	<div class="account-pages"></div>
    	<div class="clearfix"></div>
    	<div class="wrapper-page">
    		<div class=" card-box">
    			<h3 class="text-center" class="logo" style="text-transform: none;"><img src="<?php echo base_url();?>assets/images/<?php echo HEADER_LOGO;?>" > <br><br><span class="text-app"> Enter your password to access the admin. </span></h3>
    			<div class="panel-body">
    				<form method="post" action="<?php echo site_url();?>admin/lock/check" role="form" class="text-center">

    					<div class="form-group">
    						<hr>
    						<?php echo validation_errors('<div class="alert alert-danger">', '</div><hr>'); ?>
    						<?php 
    						if($this->session->flashdata('error_msg')){
    							echo '<div class="alert alert-danger">'.$this->session->flashdata('error_msg').'</div><hr>'; 
    						} ?>

    						<!-- <p class="text-muted">
    							Enter your password to access the admin.
    						</p> -->
    						<div class="input-group m-t-30">
    							<input type="password" class="form-control"  id="password" name="password"  placeholder="Password" required="">
    							<span class="input-group-btn">
    								<button type="submit" class="btn btn-app w-sm waves-effect waves-light">
    									Log In
    								</button> 
    							</span>
    						</div>
    					</div>

    				</form>


    			</div>
    		</div>

    		<div class="row">
    			<div class="col-sm-12 text-center">
    				<p class="text-app">
    					Not Admin?<a href="<?php echo site_url();?>admin/lock/login" class="text-inverse m-l-5"><b>Sign In</b></a>
    				</p>
    			</div>
    		</div>

    	</div>

    	<script>
    		var resizefunc = [];
    	</script>

    	<!-- jQuery  -->
    	<script src="<?php echo base_url();?>assets/js/jquery.min.js"></script>
    	<script src="<?php echo base_url();?>assets/js/bootstrap.min.js"></script>
    	<script src="<?php echo base_url();?>assets/js/detect.js"></script>
    	<script src="<?php echo base_url();?>assets/js/fastclick.js"></script>
    	<script src="<?php echo base_url();?>assets/js/jquery.slimscroll.js"></script>
    	<script src="<?php echo base_url();?>assets/js/jquery.blockUI.js"></script>
    	<script src="<?php echo base_url();?>assets/js/waves.js"></script>
    	<script src="<?php echo base_url();?>assets/js/wow.min.js"></script>
    	<script src="<?php echo base_url();?>assets/js/jquery.nicescroll.js"></script>
    	<script src="<?php echo base_url();?>assets/js/jquery.scrollTo.min.js"></script>


    	<script src="<?php echo base_url();?>assets/js/jquery.core.js"></script>
    	<script src="<?php echo base_url();?>assets/js/jquery.app.js"></script>

    </body>
    </html>