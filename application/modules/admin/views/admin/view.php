<?php //extract($result); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $this->site_name; ?></title>
    <?php $this->load->view('admin/inc/stylesheet');  ?>
    <link rel="stylesheet" href="<?php echo base_url();?>assets/plugins/magnific-popup/dist/magnific-popup.css" />
</head>

<body class="fixed-left">
    <div id="wrapper">
        <?php   $this->load->view('admin/inc/header');  ?>
        <?php  $data['pagename'] = "admin"; $data['subpagename'] = ""; $this->load->view('admin/inc/left-menu',$data);  ?>
        <div class="content-page">
            <div class="content">
                <div class="container">
                <!-- Page-Title -->
                <div class="row">
                    <div class="col-sm-12">
                        <h4 class="page-title">ADMIN VIEW</h4>
                        <ol class="breadcrumb">
                            <li><a href="<?php echo site_url('admin/dashboard');?>">Dashboard</a></li>
                            <li><a href="<?php echo site_url('admin/admin/listing/');?>">Admin List</a></li>
                            <li class="active">Admin View</li>
                        </ol>
                    </div>
                </div>
                <div class="wraper container-fluid">
                    <div class="row">
                        <div class="card-box p-0 animated pulse">
                            <div class="profile-widget text-center ">
                                <div class="bg-custom bg-profile  button-color-css">
                                    <a href="<?php echo site_url();?>admin/admin/edit/<?php echo (base64_encode($admin['id'])); ?>" class="btn bg-white ok pull-right m-t-10 btn-rounded m-r-10 waves-effect waves-light btn-edit" >
                                        <span class="btn-label btn-label-left btn-edit-icon" >
                                            <i class="fa fa-pencil"></i>
                                        </span>
                                        Edit
                                    </a>     
                                </div>
                                <a href="<?php echo $admin['profile_image']; ?>" class="image-popup">
                                    <img src="<?php echo $admin['profile_image']; ?>" class="thumb-lg img-circle img-thumbnail" alt="profile-image">
                                </a>
                            </div>
                            <div class="card-box">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="card-box">
                                            <h4 class="m-t-0 header-title"><b>Personal Information</b></h4>
                                            <div class="p-20">
                                                <div class="about-info-p">
                                                    <strong>Name</strong>
                                                    <br>
                                                    <p class="text-muted"><?php echo $admin['name']; ?></p>
                                                </div>
                                                <div class="about-info-p">
                                                    <strong>Email</strong>
                                                    <br>
                                                    <p class="text-muted"><?php echo $admin['email']; ?></p>
                                                </div>
                                                <div class="about-info-p">
                                                    <strong>Mobile</strong>
                                                    <br>
                                                    <p class="text-muted"><?php echo $admin['country_code']." ".$admin['mobile']; ?></p>
                                                </div>
                                                <div class="about-info-p">
                                                    <strong>Login</strong>
                                                    <br>
                                                    <?php 
                                                    if($admin['login'] == 'Online')
                                                        echo '<b><span class="text-success">'.$admin['login'].'</span></b>';
                                                    else 
                                                        echo '<b><span class="text-danger">'.$admin['login'].'</span></b>';
                                                    ?>
                                                </div>
                                                <div class="about-info-p">
                                                    <strong>Status</strong>
                                                    <br>
                                                    <?php 
                                                    if($admin['status'] == 'Active')
                                                        echo '<b><span class="text-success">'.$admin['status'].'</span></b>';
                                                    else 
                                                        echo '<b><p class="text-danger">'.$admin['login'].'</p></b>';
                                                    ?>
                                                </div>
                                                <div class="about-info-p">
                                                    <strong>Last Login</strong>
                                                    <br>
                                                    <p class="text-muted"><?php echo$this->common->date_convert($admin['last_login'], $this->session->userdata('web_timezone'), 'Y-m-d h:i:s');?></p>
                                                </div>
                                                <div class="about-info-p">
                                                    <strong>Registration Date</strong>
                                                    <br>
                                                    <p class="text-muted"><?php echo$this->common->date_convert($admin['insertdate'], $this->session->userdata('web_timezone'), 'Y-m-d h:i:s');?></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>    
                </div>
            </div>
            <?php $this->load->view('admin/inc/footer');  ?>
        </div>
        <?php $this->load->view('admin/inc/right-bar.php');    ?>
    </div>
    <?php $this->load->view('admin/inc/scripts.php');    ?>
    <script type="text/javascript" src="<?php echo base_url();?>assets/plugins/magnific-popup/dist/jquery.magnific-popup.min.js"></script>
    <script type="text/javascript">
        $('.image-popup').magnificPopup({
              type: 'image',
              closeOnContentClick: true,
              mainClass: 'mfp-fade',
              gallery: {
                enabled: false,
                navigateByImgClick: true,
                preload: [0,1] // Will preload 0 - before current, and 1 after the current image
              }
            });
    </script>
</body>
</html>