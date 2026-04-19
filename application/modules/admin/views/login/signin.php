<!DOCTYPE html>
<html>
<head>
    <?php $data['title'] = "Login";  $this->load->view('admin/inc/stylesheet',$data);  ?>
    <link rel="stylesheet" href="<?php echo base_url();?>assets/css/authentication.css">
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css"> -->
    <style type="text/css">
        .card .header {
            box-shadow: 0 16px 38px -10px rgba(215, 215, 215, 0.56), 0 4px 25px 0px rgba(0, 0, 0, 0.12), 0 8px 10px -5px rgba(0, 0, 0, 0.0) !important;
        }
        
    </style>
</head>
<body class="theme-orange">
<div class="authentication">
    <div class="card" style="margin-top: 12%;">
        <div class="body">
            <div class="row">
                <div class="col-lg-12">
                    <div class="header slideDown">
                        <div class="logo"><img src="<?php echo base_url();?>assets/images/App.png" style="width:100px;" alt="Navex"></div>
                        <!-- <h1><?php echo APP_NAME;?> ADMIN</h1> -->
                    </div>                        
                </div>
                <div class="col-lg-12">
                <?php if($this->session->flashdata('success_msg')){ ?>
                  <div class="alert alert-success alert-dismissable zoomIn animated" >
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button><?php echo $this->session->flashdata('success_msg')?><a class="alert-link" href="#"></a>.
                  </div>                
                <?php } ?>
                <?php if($this->session->flashdata('error_msg')){ ?>
                  <div class="alert alert-danger alert-dismissable zoomIn animated">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button><?php echo $this->session->flashdata('error_msg')?><a class="alert-link" href="#"></a>.
                  </div>
                <?php } ?> 
                </div>
                <form class="col-lg-12" name="login_form" id="login_form" method="POST"  action="<?php echo site_url();?>admin/login/signin">
                    <h5 class="title">Sign in to your Account</h5>
                    <div class="form-group form-float">
                        <div class="form-line focused">
                            <input class="form-control" type="email"  id="email" name="email" parsley-type="email" data-parsley-trigger="change" required="" value="<?php echo $this->input->cookie('remember_me',TRUE); ?>">
                            <label class="form-label">Email</label>
                        </div>
                    </div>
                    <div class="form-group form-float">
                        <div class="form-line focused" >
                            <input class="form-control" type="password" id="password" name="password" required="" value="<?php echo $this->input->cookie('remember_me_p',TRUE); ?>">
                            <label class="form-label">Password</label>
                        </div>
                    </div>
                    <input type="hidden" name="timezone" id="timezone" value="">
                    <div>
                        <input type="checkbox" name="remember" id="remember" class="filled-in chk-col-light-pink" value="1" <?php $reminder_me = $this->input->cookie('remember_me',TRUE); if(isset($reminder_me)) { echo 'checked="checked"'; } else { echo ''; } ?> >
                        <label for="remember">Remember Me</label>
                    </div> 
                    <div class="col-lg-12">
                        <!-- <button type="submit" class="btn btn-raised bg-pink waves-effect">SIGN In</button> -->
                        <button type="submit" class="btn g-bg-blue waves-effect btn-file m-t-20">SIGN In</button>
                    </div>                       
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Jquery Core Js -->
<?php $this->load->view('admin/inc/scripts'); ?>
<!-- For getting local timezone -->
<script src="<?php echo base_url();?>assets/js/jstz.min.js"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script> -->

<!-- For getting local timezone -->
<script type="text/javascript">
    $(document).ready(function() {
         $('form').parsley();
        //Get browser timezone & set it
        var timezone = jstz.determine();
        var url = '<?php echo site_url();?>admin/login/set_timezone';
        $.ajax({
            type: "GET",
            url: url,
            data: {
                "timezone":timezone.name(),
            },
            success:function(data)
            {   
                
            }
        });
    });
</script>

</body>
</html>
