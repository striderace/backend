<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $this->site_name; ?></title>
    <?php $this->load->view('admin/inc/stylesheet');  ?>
</head>
<body class="fixed-left">
<div class="account-pages"></div>
        <div class="clearfix"></div>
        <div class="wrapper-page">
            <div class="ex-page-content text-center text-white">
                <div class="text-error"><span class="text-primary">4</span><i class="ti-face-sad text-pink"></i><span class="text-info">4</span></div>
                <h2>Who0ps! Page not found</h2><br>
                <p>This page cannot found or is missing.</p>
                <p>Use the navigation above or the button below to get back and track.</p>
                <br>
                <!-- <a class="btn btn-app waves-effect waves-light" href="<1?php echo base_url().'admin'; ?>"> Return Home</a> -->
            </div>
        </div>
</body>
</html>
