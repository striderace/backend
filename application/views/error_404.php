<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="A fully featured admin theme which can be used to build CRM, CMS, etc.">
        <meta name="author" content="Coderthemes">

        <link href="<?php echo base_url();?>assets/images/<?php echo $this->fav_icon;?>" rel="icon">

        <title><?php echo $this->site_name; ?></title>

        <link href="<?php echo base_url();?>assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>assets/css/core.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>assets/css/components.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>assets/css/icons.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>assets/css/pages.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>assets/css/responsive.css" rel="stylesheet" type="text/css" />
        
    </head>
    <body>
        
        <div class="account-pages"></div>
        <div class="clearfix"></div>
        
        <div class="wrapper-page">
            <div class="ex-page-content text-center">
                <div class="text-error"><span class="text-white">4</span><i class="ti-face-sad text-pink"></i><span class="text-white">4</span></div>
                <h2>Who0ps! Page not found</h2><br>
                <p class="text-white">This page cannot found or is missing.</p>
                <p class="text-white">Use the navigation above or the button below to get back and track.</p>
                <br>
                <a class="btn btn-white waves-effect waves-light" href="javascript:;" onclick="window.history.go(-1);"> Return Home</a>
                
            </div>
        </div>

        
        <script>
            var resizefunc = [];
        </script>

       <!-- jQuery  -->
        <script src="<?php echo base_url();?>assets/js/jquery.min.js"></script>
        <script src="<?php echo base_url();?>assets/js/bootstrap.min.js"></script>
    
    </body>
</html>
