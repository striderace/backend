<!-- <1?php echo "<pre>"; print_r($device); die(); ?> -->
<!doctype html>
<html class="no-js " lang="en">

<head>
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/magnific-popup/dist/magnific-popup.css" />
    <?php $data['title'] = "Customer";
    $this->load->view('admin/inc/stylesheet', $data);  ?>
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/ecommerce.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.css"><!-- img pop up -->
    <style>
        .msg {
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
    <?php $data['pagename'] = "customer";
    $data['subpagename'] = "";
    $this->load->view('admin/inc/left-menu', $data); ?>

    <!-- Right Sidebar -->
    <?php $this->load->view('admin/inc/right-bar'); ?>

    <section class="content">
        <!-- <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Hotel owner Detail
                    </h2>
                </div>
                <div class="col-lg-5 col-md-6 col-sm-12">
                    <ul class="breadcrumb float-md-right">
                        <li class="breadcrumb-item">
                            <a href="<?php echo site_url(); ?>admin/dashboard"><i class="zmdi zmdi-home"></i> Dashboard </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="<?php echo site_url(); ?>admin/hotel_owner/listing">Hotel owner List</a>
                        </li>
                        <li class="breadcrumb-item active">
                            <a>Sponsor Detail</a>
                        </li>

                    </ul>
                </div>
            </div>
        </div> -->

        <section class="profile-page mb-3">
            <section class="boxs-simple">
                <div class="profile-header">
                    <div class="col-12 text-left">
                        <a onclick="history.go(-1)" id="back" class="btn btn-raised waves-effect waves-float waves-red text-left col-white bg-blue"><i class="zmdi zmdi-arrow-left"></i></a>
                    </div>
                    <div class="profile_info row">
                        <div class="col-lg-3 col-md-4 col-12">
                            <div class="profile-image float-md-right a"><a href="<?php echo $result['profile_image']; ?>" class="popimg"><img src="<?php echo $result['profile_image'] ?>" style="height: 180px !important; width: 180px !important; object-fit: cover; object-position: center;"></a> </div>
                        </div>
                        <div class="col-lg-4 col-md-8 col-12">
                            <h4 class="m-t-5 m-b-0"><strong><?php echo $result['fullname'] ?></strong></h4>
                            <span class="job_post"><?php echo $result['user_type']; ?></span>
                            <p><?php echo $result['country_code'] ?> <?php echo $result['phone'] ?></p>
                            <p><?php echo $result['email'] ?></p>
                        </div>
                    </div>
                </div>
            </section>
        </section>


        <div class="container-fluid">
            <div class="row clearfix">
                <div class="col-lg-12">
                    <!-- View -->
                    <div class="row clearfix">

                        <div class="col-lg-12 col-md-12">
                            <!-- View -->
                            <div class="row clearfix">
                                <div class="col-lg-12 col-md-12">
                                    <div class="card">
                                        <div class="header">
                                            <ul class="nav nav-tabs">
                                                <!-- <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#inventor">Inventor Information</a></li> -->
                                                <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#device">User Info</a></li>
                                                <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#withdraw">User Withdraw Info</a></li>
                                                <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#referral">User Daily/Referral Info</a></li>
                                                <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#get_user_subscription">Get User Subscription Info</a></li>
                                            </ul>
                                        </div>
                                        <div class="body">
                                            <div class="tab-content">
                                                <!-- property-start -->
                                                <div role="tabpanel" class="tab-pane active" id="device">

                                                    <div class="row clearfix">
                                                        <?php if (!empty($result)) {
                                                        ?>

                                                            <div class="col-5">
                                                                <strong>Fullname</strong>
                                                            </div>
                                                            <div class="col-7">
                                                                <p class="text-muted">: <strong><?php echo $result['fullname'] ?></strong></p>
                                                            </div>

                                                            <div class="col-5">
                                                                <strong>Email</strong>
                                                            </div>
                                                            <div class="col-7">
                                                                <p class="text-muted">: <strong><?php echo $result['email'] ?></strong></p>
                                                            </div>

                                                            <div class="col-5">
                                                                <strong>Phone</strong>
                                                            </div>
                                                            <div class="col-7">
                                                                <p class="text-muted">: <strong><?php echo $result['country_code'] ?> <?php echo $result['phone'] ?></strong></p>
                                                            </div>

                                                            <div class="col-5">
                                                                <strong>National ID</strong>
                                                            </div>
                                                            <div class="col-7">
                                                                <p class="text-muted">: <strong><?php echo $result['national_id'] ?> </strong></p>
                                                            </div>

                                                            <div class="col-5">
                                                                <strong>Total Withdraw</strong>
                                                            </div>
                                                            <div class="col-7">
                                                                <p class="text-muted">: <strong>BDT <?php if(isset($result['total_withdraw'])){ echo $result['total_withdraw']; }else{ echo "0";} ?> </strong></p>
                                                            </div>

                                                            <div class="col-5">
                                                                <strong>Total Referral</strong> 
                                                            </div>
                                                            <div class="col-7">
                                                                <p class="text-muted">: <strong>BDT <?php if(isset($result['total_referral'])){ echo $result['total_referral']; }else{ echo "0";} ?></strong></p>
                                                            </div>

                                                            <div class="col-5">
                                                                <strong>Avaiable Balance</strong>
                                                            </div>
                                                            <div class="col-7">
                                                                <p class="text-muted">: <strong>BDT <?php if(isset($result['earning'])){ echo $result['earning']; }else{ echo "0";} ?></strong></p>
                                                            </div>

                                                            <div class="col-5">
                                                                <strong>Total Step </strong><input type="date" id="myDate" onchange="get_total_step(this.value,<?php echo $result['id'] ?>)">
                                                            </div>
                                                            <div class="col-7" id="load_step">
                                                                <p class="text-muted">: <strong id="total_step"><?php echo $total_step; ?></strong></p>
                                                            </div>

                                                            <div class="col-5">
                                                                <strong>Admin Deduct Earn </strong>
                                                            </div>
                                                            <div class="col-7">
                                                                <p class="text-muted">: <input type="number" id="deductEarn"> <button type="submit" class="btn g-bg-blue waves-effect" id="deductSubmit" >Deduct</button> </p>
                                                            </div>


                                                        <?php
                                                        } else { ?>

                                                            <div class="container">
                                                                <center>
                                                                    <h3>No data found</h3>
                                                                </center>
                                                            </div>

                                                        <?php } ?>
                                                    </div>

                                                </div>
                                                <!-- property-end -->

                                                <div role="tabpanel" class="tab-pane" id="withdraw">
                                                    <div class="row clearfix">
                                                            <div class="modal-body">
                                                                <?php if(isset($withdraw) && count($withdraw) > 0 ){ ?>
                                                                <table class="table table-bordered mb-0">
                                                                <tbody>
                                                                    <?php foreach($withdraw as $key => $value){ ?>
                                                                    <tr>
                                                                    <th class=<?php if($value['status'] == "Active"){
                                                                        echo "bg-success";
                                                                    }else if($value['status'] == "Pending"){
                                                                        echo "bg-warning";
                                                                    }else if($value['status'] == "Reject"){
                                                                        echo "bg-danger";
                                                                    } ?>><?php if( $value['status']=="Active"){
                                                                        echo "Credited";
                                                                    }else{
                                                                        echo $value['status'];
                                                                    }  ?></th>
                                                                        
                                                                    <td>BDT <?php echo $value['amount'] ?></td>
                                                                    <td><?php echo $value['insertdate'] ?></td>
                                                                    </tr>
                                                                    <?php } ?>

                                                                </tbody>
                                                                </table>
                                                                <?php }else{ ?>
                                                                    <center><h4>No Data Found</h4></center>
                                                                <?php } ?>
                                                            </div>
                                                    </div>
                                                </div>

                                                <div role="tabpanel" class="tab-pane" id="referral">
                                                    <div class="row clearfix">
                                                            <div class="modal-body">
                                                                <?php if(isset($referral) && count($referral) > 0 ){ ?>
                                                                <table class="table table-bordered mb-0">
                                                                <tbody>
                                                                    <?php foreach($referral as $key => $value){ ?>
                                                                    <tr>
                                                                    <th><?php echo $value['referral_name'];?></th>
                                                                    <td>BDT <?php echo $value['amount'] ?></td>
                                                                    <td><?php echo $value['insertdate'] ?></td>
                                                                    </tr>
                                                                    <?php } ?>

                                                                </tbody>
                                                                </table>
                                                                <?php }else{ ?>
                                                                    <center><h4>No Data Found</h4></center>
                                                                <?php } ?>
                                                            </div>
                                                    </div>
                                                </div>

                                                <div role="tabpanel" class="tab-pane" id="get_user_subscription">
                                                    <div class="row clearfix">
                                                            <div class="modal-body">
                                                                <?php if(isset($get_user_subscription) && count($get_user_subscription) > 0 ){ ?>
                                                                <table class="table table-bordered mb-0">
                                                                <tbody>
                                                                    <?php foreach($get_user_subscription as $key => $value){ ?>
                                                                    <tr>
                                                                    <th class=<?php if($value['status'] == "Active"){
                                                                        echo "bg-success";
                                                                    }else if($value['status'] == "Inactive"){
                                                                        echo "bg-warning";
                                                                    }else if($value['status'] == "Reject" || $value['status'] == "Expire"){
                                                                        echo "bg-danger";
                                                                    } ?>><?php echo $value['status']; ?></th>
                                                                        
                                                                    <td><?php echo $value['sub_name'] ?></td>
                                                                    <?php if($value['is_free'] == '1'){ ?>
                                                                     <td>Free</td>
                                                                    <?php }else{?>
                                                                        <td>BDT <?php echo $value['bal'] ?></td>
                                                                    <?php } ?>
                                                                    <td><?php echo $value['insertdate'] ?></td>
                                                                    </tr>
                                                                    <?php } ?>

                                                                </tbody>
                                                                </table>
                                                                <?php }else{ ?>
                                                                    <center><h4>No Data Found</h4></center>
                                                                <?php } ?>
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
                    <!-- End View -->
                </div>
            </div>
            <?php $this->load->view('admin/inc/footer'); ?>
        </div>
    </section>
    <!-- Jquery Core Js -->
    <?php $this->load->view('admin/inc/scripts'); ?>
    <script src="<?php echo base_url(); ?>assets/plugins/magnific-popup/dist/jquery.magnific-popup.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.js"></script> <!--pop up-->
    <script type="text/javascript">

        $(function () {
            // Get today's date in YYYY-MM-DD format
            var today = new Date().toISOString().split("T")[0];
            $("#myDate").val(today);
        });

        $(".popimg").fancybox({
            openEffect: 'elastic',
            closeEffect: 'elastic',
            helpers: {
                title: {
                    type: 'inside'
                }
            }
        });

        $('#deductSubmit').click(function(){
            let deductAmount = $('#deductEarn').val();
            let earn = "<?php echo $result['earning'] ?? '0'; ?>";
            let user_id = `<?php echo $result['id'] ?>`;
            if(deductAmount && deductAmount > 0){
                if(Number(deductAmount) > Number(earn)){
                    swal(`Amount must be less than or equal to ${earn}`, "", "warning");
                }else{
                    $('#deductSubmit').prop('disabled', true);
                    $.ajax({
                        url: SITE_URL + "admin/user/deduct_amount",
                        type: "POST",
                        data: {deductAmount:deductAmount,user_id:user_id},
                        dataType: "json",
                        success: function(data) {

                            window.location.reload();

                        },
                        error: function(jqXHR, textStatus, errorThrown) {},
                        complete: function() {$('#deductSubmit').prop('disabled', false);}
                    }); // END OF AJAX CALL
                }
            }else{
                swal("Please Enter Valid Amount", "", "error");
            }
        });

        /*
         ** Function for remove details
         */
        function remove(id) {
            swal({
                title: "Remove Owner",
                text: "Are you sure you want to delete owner?",
                type: "error",
                showCancelButton: true,
                confirmButtonColor: "#2e93d9",
                confirmButtonText: "Confirm",
                closeOnConfirm: false
            }, function(isConfirm) {
                if (isConfirm) {
                    $.ajax({
                        url: SITE_URL + "admin/owner/remove/" + id,
                        type: "GET",
                        success: function(data) {

                            var url = SITE_URL + 'admin/owner/listing/';
                            window.location.href = url;

                        },
                        error: function(jqXHR, textStatus, errorThrown) {},
                        complete: function() {}
                    }); // END OF AJAX CALL
                }
            })
        }

        function get_total_step(val, id) {
            $.ajax({
                url: SITE_URL + "admin/user/get_total_step/" + val + '/' + id,
                type: "GET",
                dataType: "json",
                success: function(data) {

                    $('#total_step').text(data.total_step);



                },
                // error: function(jqXHR, textStatus, errorThrown) {},
                // complete: function() {}
            }); // END OF AJAX CALL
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