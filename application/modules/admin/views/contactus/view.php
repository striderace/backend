<!doctype html>
<html class="no-js " lang="en">
<head>
    <link rel="stylesheet" href="<?php echo base_url();?>assets/plugins/magnific-popup/dist/magnific-popup.css" />
    <?php $data['title'] = "contactus";  $this->load->view('admin/inc/stylesheet',$data);  ?>
</head>
<body class="<?php echo THEME_COLOR; ?>">
    <!-- Top Bar -->
    <?php $this->load->view('admin/inc/header'); ?>

    <!-- Left Sidebar -->
    <?php $data['pagename'] = "contactus"; $data['subpagename'] = ""; $this->load->view('admin/inc/left-menu',$data); ?>

    <!-- Right Sidebar -->
    <?php $this->load->view('admin/inc/right-bar'); ?>

    <section class="content">
       <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Contact Us Detail
                    </h2>
                </div>
                <div class="col-lg-5 col-md-6 col-sm-12">
                    <ul class="breadcrumb float-md-right">
                        <li class="breadcrumb-item">
                            <a href="<?php echo site_url();?>admin/dashboard"><i class="zmdi zmdi-home"></i> Dashboard </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="<?php echo site_url();?>admin/contactus/listing">Contact Us List</a>
                        </li>
                        <li class="breadcrumb-item active">
                            <a>Contact Us Detail</a>
                        </li>

                    </ul>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="row clearfix">
                <div class="col-lg-12">
                    <!-- View -->
                        <div class="row clearfix">
                            <div class="col-lg-12 col-md-12">
                                <div class="card member-card">
                                    <div class="header l-app">
                                        <div class="col-12 text-left">
                                            <a href="<?php echo site_url('admin/contactus/listing');?>" class="btn btn-raised waves-effect waves-float waves-red text-left"><i class="zmdi zmdi-arrow-left"></i></a>
                                        </div>
                                    </div>
                                    <div class="bg-custom bg-profile  button-color-css"> </div>
                                    <div class="member-img m-t-5">
                                        <img src="<?php echo $result['profile_image']; ?>" class="rounded-circle" alt="profile-image" width="100" height="150px">
                                    </div>
                                    <div class="body">
                                        <div class="">
                                            <div class="row text-left" >
                                                <div class="col-md-4">
                                                    <div class="">
                                                        <h4 class=""><b>Contact Us Information</b></h4>
                                                        <hr>
                                                        <div class="p-20">
                                                            <div class="about-info-p">
                                                                <strong>Full Name</strong>
                                                                <br>
                                                                <p class="text-muted"><?php echo $result['full_name']; ?></p>
                                                            </div>
                                                            <div class="about-info-p">
                                                                <strong>Email</strong>
                                                                <br>
                                                                <p class="text-muted"><?php echo $result['email']; ?></p>
                                                            </div>
                                                            <div class="about-info-p">
                                                                <strong>Subject</strong>
                                                                <br>
                                                                <p class="text-muted"><?php echo $result['subject']; ?></p>
                                                            </div>
                                                            <div class="about-info-p">
                                                                <strong>Description</strong>
                                                                <br>
                                                                <p class="text-muted"><?php echo $result['description']; ?></p>
                                                            </div>
                                                            <div class="about-info-p">
                                                                <strong>Insert Date</strong>
                                                                <br>
                                                                <p class="text-muted"><?php echo$this->common->date_convert($result['insertdate'], $this->timezone, DATETIME_FORMAT);?></p>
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
                    <!-- End View -->
                </div>
            </div>
            <?php $this->load->view('admin/inc/footer'); ?>        
        </div>   
    </section>
    <!-- Jquery Core Js --> 
    <?php $this->load->view('admin/inc/scripts'); ?>
    <script src="<?php echo base_url();?>assets/plugins/magnific-popup/dist/jquery.magnific-popup.min.js"></script>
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
