<!-- <1?php echo "<pre>"; print_r($bank); die(); ?> -->
<!doctype html>
<html class="no-js " lang="en">

<head>
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/magnific-popup/dist/magnific-popup.css" />
    <?php $data['title'] = "Inventor";
    $this->load->view('admin/inc/stylesheet', $data);  ?>
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/ecommerce.css">
<style>
    .msg{
        background: #fff;
        min-height: 50px;
        position: relative;
        margin-bottom: 30px;
        transition: .5s;
        border-radius: 10px;
        border: none;
        display: inline-block;
        width: 100%;
        border-radius: 3px;
        color: rgba(0, 0, 0, 0.87);
    }
</style>
</head>

<body class="<?php echo THEME_COLOR; ?>">
    <!-- Top Bar -->
    <?php $this->load->view('admin/inc/header'); ?>

    <!-- Left Sidebar -->
    <?php $data['pagename'] = "inventor";
    $data['subpagename'] = "";
    $this->load->view('admin/inc/left-menu', $data); ?>

    <!-- Right Sidebar -->
    <?php $this->load->view('admin/inc/right-bar'); ?>

    <section class="content">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Inventor Detail
                    </h2>
                </div>
                <div class="col-lg-5 col-md-6 col-sm-12">
                    <ul class="breadcrumb float-md-right">
                        <li class="breadcrumb-item">
                            <a href="<?php echo site_url(); ?>admin/dashboard"><i class="zmdi zmdi-home"></i> Dashboard </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="<?php echo site_url(); ?>admin/inventor/listing">Inventor List</a>
                        </li>
                        <li class="breadcrumb-item active">
                            <a>Inventor Detail</a>
                        </li>

                    </ul>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="row clearfix">

                <div class="col-lg-3 col-md-12">
                    <div class="card member-card">

                        <div class="header" style="background: -webkit-linear-gradient(#ff00cb57, #9110ea87,#3f25f09c);">
                            <div class="col-12 text-left">
                                <!-- <a href="<1?php echo site_url('admin/inventor/listing'); ?>" class="btn btn-raised waves-effect waves-float waves-red text-left"><i class="zmdi zmdi-arrow-left"></i></a> -->
                                    <a onclick="history.go(-1)" id="back" class="btn btn-raised waves-effect waves-float waves-red text-left col-white bg-purple"><i class="zmdi zmdi-arrow-left"></i></a>
                            </div>
                            <!-- <h4 class="m-t-0"><?php echo $result['first_name']; ?></h4> -->
                            <small><?php //echo $result['last_name']; 
                                    ?></small>
                        </div>
                        <div class="member-img">
                            <a href="<?php echo $result['profile_image']; ?>" class="image-popup">
                                <img class="rounded-circle img-responsive" src="<?php echo $result['profile_image']; ?>" class="image-popup" alt="profile-image" style="height: 145px !important; width: 145px !important; object-fit: cover; object-position: center;">
                            </a>
                        </div>

                        <div class="text-left">
                            <div class="col-12">
                                <div class="row" style="margin-left: 1%;margin-top:5%;">
                                    <div class="col-5">
                                        <strong>First Name</strong>
                                    </div>
                                    <div class="col-7">
                                        <p class="text-muted"><strong><?php echo "-  " . $result['first_name']; ?></strong></p>
                                    </div>
                                </div>
                                <div class="row" style="margin-left: 1%;">
                                    <div class="col-5">
                                        <strong>Last Name</strong>
                                    </div>
                                    <div class="col-7">
                                        <p class="text-muted"><strong><?php echo "-  " . $result['last_name']; ?></strong></p>
                                    </div>
                                </div>
                                <div class="row" style="margin-left: 1%;">
                                    <div class="col-5">
                                        <strong>Email</strong>
                                    </div>
                                    <div class="col-7" style="width: 100px;">
                                        <div>
                                            <p class="text-muted"><strong><?php echo "-  " . $result['email']; ?></strong></p>
                                        </div>
                                    </div>

                                </div>
                                <div class="row" style="margin-left: 1%;">
                                    <div class="col-5">
                                        <strong>Mobile</strong>
                                    </div>
                                    <div class="col-7">
                                        <p class="text-muted"><strong><?php echo "-  " . $result['country_code'] . " " . $result['phone'];; ?></strong></p>
                                    </div>
                                </div>
                                <div class="row" style="margin-left: 1%;">
                                    <div class="col-5">
                                        <strong>Registration Date</strong>
                                    </div>
                                    <div class="col-7">
                                        <p class="text-muted"><strong><?php echo "-  " . date('Y-m-d', strtotime($result['insertdate'])); ?></strong></p>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>

                <div class="col-lg-9 col-md-12">
                    <!-- View -->
                    <div class="row clearfix">
                        <div class="col-lg-12 col-md-12">
                            <div class="card">
                                <div class="header">
                                    <ul class="nav nav-tabs">
                                        <!-- <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#inventor">Inventor Information</a></li> -->
                                        <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#bank">Bank Details</a></li>
                                        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#invention">My Inventions</a></li>
                                        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#category">My Category's</a></li>
                                        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#requests">Fund requests</a></li>
                                        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#report">Report</a></li>
                                    </ul>
                                </div>
                                <div class="body">
                                    <div class="tab-content">

                                        <div role="tabpanel" class="tab-pane active" id="bank">
                                            <div class="row clearfix">
                                                <div class="col-lg-12 col-sm-6 col-xs-6">
                                                    <div class="row">
                                                        <?php if (!empty($bank)) { ?>
                                                        <div class="col-lg-4 col-md-3 col-sm-6 col-xs-6">
                                                            <div class="about-info-p">
                                                                <strong>Bank Name</strong>
                                                                <br>
                                                                <p class="text-muted"><?php echo $bank['bank_name']; ?></p>
                                                            </div>
                                                            <div class="about-info-p">
                                                                <strong>Account Number</strong>
                                                                <br>
                                                                <p class="text-muted"><?php echo $bank['account_number']; ?></p>
                                                            </div>
                                                            <div class="about-info-p">
                                                                <strong>Account Holder Name</strong>
                                                                <br>
                                                                <p class="text-muted"><?php echo $bank['account_holder_name']; ?></p>
                                                            </div>
                                                            <div class="about-info-p">
                                                                <strong>Bank Code</strong>
                                                                <br>
                                                                <p class="text-muted"><?php echo $bank['bank_code']; ?></p>
                                                            </div>
                                                        </div>
                                                       <?php } else { ?>
                                                            <div class="container">
                                                                <center>
                                                                    <h3>No data found</h3>
                                                                </center>
                                                            </div>
                                                        <?php } ?>

                                                    </div>
                                                </div>


                                            </div>
                                        </div>
                                        <!-- my-invention-start -->
                                        <div role="tabpanel" class="tab-pane" id="invention">
                                            <div class="row clearfix">
                                                <?php if (!empty($invention)) {
                                                    foreach ($invention as $key => $row) {
                                                ?>
                                                        <div class="col-lg-2 col-md-4 col-sm-12">
                                                            <div class="card product_item">
                                                                <div class="body">
                                                                    <!-- <div class="cp_img"> -->
                                                                        <?php if($row['media_type'] == 'Image') { ?>
                                                                                <img src="<?php echo INVENTION_MEDIA . $row['media'] ?>"  style="height:150px;width:100%;" alt="Invention" class="img-fluid rounded" />
                                                                        <?php } else { ?>
                                                                            <video width="100%" height="160px">
                                                                              <source src="<?php echo INVENTION_MEDIA . $row['media'] ?>">
                                                                            </video>
                                                                        <?php } ?>

                                                                        <div class="hover text-center">
                                                                            <a href="<?php echo site_url() . 'admin/invention/view/' . base64_encode($row['id']) ?>" class="btn btn-default waves-effect waves-float"><i class="zmdi zmdi-lamp" style="transform: rotate(180deg);"></i></a>
                                                                        </div>
                                                                    <!-- </div> -->
                                                                    
                                                                    <!-- <div class="product_details"> -->
                                                                        <div class="text-center">
                                                                            
                                                                       <!-- <h5><a href="<z?php echo site_url() . 'admin/invention/view/' . $row['id'] ?>"><z?php echo $row['name']; ?></a></h5> -->
                                                                        <h5 class="col-purple"><?php echo $row['name']; ?></h5>
                                                                         <?php if($row['sponsorship_id']=='1' || $row['sponsorship_id']=='2') { ?>
                                                                        <p><b class="col-black"><?php echo APP_CURRENCY . $row['received_fund'] . ' / ' . APP_CURRENCY . $row['required_fund']; ?></b></p>
                                                                        <?php } else { ?>
                                                                        <p><b class="col-black"><?php echo $row['sponsorship_type']; ?></b></p>
                                                                        <?php } ?>

                                                                        </div>
                                                                    <!-- </div> -->
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php  }
                                                } else { ?>
                                                    <div class="container">
                                                        <center>
                                                            <h3>No data found</h3>
                                                        </center>
                                                    </div>
                                                <?php } ?>


                                            </div>
                                        </div>
                                        <!-- my-invention-end -->
                                        <!-- category-start -->
                                        <div role="tabpanel" class="tab-pane" id="category">
                                            <div class="row clearfix">
                                                <div class="col-lg-12 col-sm-6 col-xs-6">
                                                    <div class="row">

                                                        <div class="col-lg-4 col-md-3 col-sm-6 col-xs-6">
                                                            <div class="about-info-p">
                                                                <?php if (!empty($category_name)) {
                                                                    // print_r($invention['name']);die;
                                                                    foreach ($category_name as $key => $row) {
                                                                        // print_r($row); die; 
                                                                ?>
                                                                        <p class="text-muted"><?php echo $key + 1 . ". " . $row['category_name']; ?></p>


                                                                    <?php  }
                                                                } else { ?>
                                                                    <div class="container">
                                                                        <center>
                                                                            <h3>No data found</h3>
                                                                        </center>
                                                                    </div>
                                                                <?php } ?>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>


                                            </div>
                                        </div>
                                        <!-- category-end -->
                                        <!-- fund-request -->
                                                <div role="tabpanel" class="tab-pane" id="requests">
                                                    <div class="row clearfix">
                                                      <!--   <div class="col-lg-12 col-sm-6 col-xs-6"> -->
                                                            <!-- <div class="row"> -->
                                                        <?php if (!empty($request)) {
                                                            foreach ($request as $key => $row) {
                                                        ?> 
                                                         <div class="col-lg-2 col-md-4 col-sm-12">
                                                            <div class="card product_item">
                                                                <div class="body">
                                                                    <div class=""> <!--cp_img-->
                                                                <?php if($row['media_type'] == 'Image') { ?>
                                                                        <img src="<?php echo INVENTION_MEDIA . $row['media'] ?>" style="height: 160px;width:100%;" alt="Invention" class="img-fluid rounded" />
                                                                <?php } else { ?>
                                                                    <video width="100%" height="160px">
                                                                      <source src="<?php echo INVENTION_MEDIA . $row['media'] ?>">
                                                                    </video>
                                                                <?php } ?>
                                                                        <!-- <div class="hover">
                                                                            <a href="<2?php echo site_url() . 'admin/invention/view/' . base64_encode($row['id']) ?>" class="btn btn-default waves-effect waves-float"><i class="zmdi zmdi-eye"></i></a>
                                                                        </div> -->
                                                                    </div><br>
                                                                    <div class=""> <!--product_details-->
                                                                        <!-- <h5><a href="<1?php echo site_url() . 'admin/invention/view/' . $row['request_id'] ?>"><1?php echo $row['invention_name']; ?></a></h5> -->
                                                                        <p class="col-black">Invention name: <b class="col-purple"><?php echo $row['invention_name']; ?></b></p>  
                                                                        <?php if($row['requested_fund']!=0){ ?> 
                                                                        <p class="col-black">Requested: <b class="col-purple"><?php echo APP_CURRENCY . $row['requested_fund']; ?></b></p>
                                                                    <?php }else{ ?>
                                                                        <p class="col-black">Requested: <b class="col-purple"><?php echo $row['sponsorship_type']; ?></b></p>
                                                                        <?php } ?>
                                                                        <p class="col-black">Status : <b <?php if($row['status']=='Accepted'){echo 'class="col-green"';}elseif ($row['status']=='Pending'){echo 'class="col-orange"';}else{echo 'class="col-red"';} ?>><?php echo $row['status']; ?></b></p>  

                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php } } else { ?>
                                                            <div class="container">
                                                                <center>
                                                                    <h3>No data found</h3>
                                                                </center>
                                                            </div>
                                                    <?php } ?>
                                                            <!-- </div> -->
                                                        <!-- </div> -->

                                                    </div>
                                                </div>
                                        <!-- fund-request-end -->
                                        <div role="tabpanel" class="tab-pane" id="report">
                                            <div class="row clearfix">
                                                <div class="col-lg-12 col-sm-6 col-xs-6">
                                                    <div class="row">

                                                        <!-- <div class="col-lg-4 col-md-3 col-sm-6 col-xs-6">
                                                            <div class="about-info-p"> -->
                                                                <div class="msg">
                                                                <?php if (!empty($report)) {
                                                                    // print_r($invention['name']);die;
                                                                    foreach ($report as $key => $row) {
                                                                        // print_r($row); die; 
                                                                ?>
                                                                        <p class="text-muted">&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $key + 1 . ". Reported By :-" . $row['first_name'] . ' ' . $row['last_name']; ?></p>
                                                                        <p class="text-muted">&nbsp;&nbsp;&nbsp;&nbsp;<?php echo "<b>&nbsp;&nbsp;&nbsp;&nbsp;Reason :-</b>" . $row['reason']; ?></p>


                                                                    <?php  }
                                                                } else { ?>
                                                                    <div class="container">
                                                                        <center>
                                                                            <h3>No data found</h3>
                                                                        </center>
                                                                    </div>
                                                                <?php } ?>
                                                                </div>
                                                            <!-- </div>
                                                        </div> -->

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
                </div>
            </div>
            <!-- style="margin-left: 3%;" -->
            <div>
                <?php $this->load->view('admin/inc/footer'); ?>
            </div>
        </div>
    </section>
    <!-- Jquery Core Js -->
    
    <?php $this->load->view('admin/inc/scripts'); ?>
    <script src="<?php echo base_url(); ?>assets/plugins/magnific-popup/dist/jquery.magnific-popup.min.js"></script>

    <!-- <script type="text/javascript">
        $('.image-popup').magnificPopup({
            type: 'image',
            closeOnContentClick: true,
            mainClass: 'mfp-fade',
            gallery: {
                enabled: false,
                navigateByImgClick: true,
                preload: [0, 1] // Will preload 0 - before current, and 1 after the current image
            }
        });
    </script> -->
    <script type="text/javascript">
        /*
         ** Function for remove details
         */
        function remove(id) {
            swal({
                title: "Remove User",
                text: "Are you sure you want to delete user?",
                type: "error",
                showCancelButton: true,
                confirmButtonColor: "#2e93d9",
                confirmButtonText: "Confirm",
                closeOnConfirm: false
            }, function(isConfirm) {
                if (isConfirm) {
                    $.ajax({
                        url: SITE_URL + "admin/user/remove/" + id,
                        type: "GET",
                        success: function(data) {

                            var url = SITE_URL + 'admin/user/listing/';
                            window.location.href = url;

                        },
                        error: function(jqXHR, textStatus, errorThrown) {},
                        complete: function() {}
                    }); // END OF AJAX CALL
                }
            })
        }

        /*
         ** Image show in pop up
         */
        $('.image-popup').magnificPopup({
            type: 'image',
            closeOnContentClick: true,
            closeBtnInside: false,
            fixedContentPos: true,

            image: {
                verticalFit: true
            },
            zoom: {
                enabled: true,
                duration: 300 // don't foget to change the duration also in CSS
            },

        });
    </script>
</body>

</html>