<!doctype html>
<html class="no-js " lang="en">

<head>
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/magnific-popup/dist/magnific-popup.css" />
  <?php $data['title'] = "KYC request";
  $this->load->view('admin/inc/stylesheet', $data);  ?>
  <!-- JQuery DataTable Css -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/jquery-datatable/dataTables.bootstrap4.min.css">
  <style>
    .dt-button-collection.dropdown-menu {
      width: 100px !important;
      left: 296px !important;

    }
  </style>
</head>

<body class="<?php echo THEME_COLOR; ?>">
  <!-- Top Bar -->
  <?php $this->load->view('admin/inc/header'); ?>

  <!-- Left Sidebar -->
  <?php $data['pagename'] = "kyc_request";
  $data['subpagename'] = "";
  $this->load->view('admin/inc/left-menu', $data); ?>

  <!-- Right Sidebar -->
  <?php $this->load->view('admin/inc/right-bar'); ?>

  <section class="content">
    <div class="block-header">
      <div class="row">
        <div class="col-lg-7 col-md-6 col-sm-12">
          <h2>Kyc request List
          </h2>
        </div>
        <div class="col-lg-5 col-md-6 col-sm-12">
          <ul class="breadcrumb float-md-right">
            <li class="breadcrumb-item">
              <a href="<?php echo site_url(); ?>admin/dashboard"><i class="zmdi zmdi-home"></i> Dashboard</a>
            </li>
            <li class="breadcrumb-item active">
              <a>Kyc request List</a>
            </li>
          </ul>
        </div>
      </div>

    </div>

    <div class="container-fluid">
      <div class="row clearfix">
        <div class="col-xl-2 col-lg-4 col-md-4 col-6">
          <div class="card">
            <div class="content">
              <div class="text"><b>Total KYC request : </b><?php echo $kyc_request; ?></div>
            </div>
          </div>
        </div>
      </div>
      <div class="row clearfix">
        <div class="col-lg-12">
          <!-- Table -->
          <div class="row clearfix">
            <div class="col-lg-12 col-md-12 col-sm-12">
              <div class="card product_item_list">
                <div class="body table-responsive">
                  <table class="table table-hover m-b-0 js-exportable">
                    <thead>
                      <tr>
                        <!-- <th>#</th> -->
                        <th>User ID</th>
                        <th>Fullname</th>
                        <th>Phone</th>
                        <th>Country</th>
                        <th>Address</th>
                        <th>D.O.B</th>
                        <th>Upload Doc</th>
                        <th>Upload Doc Two</th>
                        <th>Selfie</th>
                        <th>Status</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                        <!-- <th>#</th> -->
                        <th>User ID</th>
                        <th>Fullname</th>
                        <th>Phone</th>
                        <th>Country</th>
                        <th>Address</th>
                        <th>D.O.B</th>
                        <th>Upload Doc</th>
                        <th>Upload Doc Two</th>
                        <th>Selfie</th>
                        <th>Status</th>
                      </tr>
                    </tfoot>
                  </table>
                </div>
              </div>
            </div>
          </div>
          <!-- End Table -->
        </div>
      </div>
      <?php $this->load->view('admin/inc/footer'); ?>
    </div>
  </section>
  <!-- Jquery Core Js -->
  <?php $this->load->view('admin/inc/scripts'); ?>
  <!-- Jquery DataTable Plugin Js -->
  <script src="<?php echo base_url(); ?>assets/bundles/datatablescripts.bundle.js"></script>
  <script src="<?php echo base_url(); ?>assets/plugins/jquery-datatable/buttons/dataTables.buttons.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/plugins/jquery-datatable/buttons/buttons.bootstrap4.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/plugins/jquery-datatable/buttons/buttons.colVis.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/plugins/jquery-datatable/buttons/buttons.flash.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/plugins/jquery-datatable/buttons/buttons.html5.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/plugins/jquery-datatable/buttons/buttons.print.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/plugins/magnific-popup/dist/jquery.magnific-popup.min.js"></script>

  <script>
    //Exportable table
    var table = $('.js-exportable').DataTable({
      dom: 'Bfrtip',
      processing: true,
      serverSide: true,
      order: [],
      //   "aoColumns": [
      // { "bSortable": false },
      // ],
      iDisplayLength: 10,
      lengthMenu: [
        [10, 25, 50],
        ['10 rows', '25 rows', '50 rows']
      ],
      buttons: [
        'pageLength', {
          // text: 'Add',
          //   action: function ( e, dt, node, config ) {
          //       window.location.href = SITE_URL+"admin/kyc_request/add";
          //   },
        }
      ],
      stateSave: true,
      "fnDrawCallback": function() {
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
      },
      ajax: {
        url: "<?php echo site_url(); ?>" + "admin/kyc_request/ajax_list",
        type: 'POST'
      },
      // buttons: [
      //   // 'copy', 'csv', 'excel', 'pdf', 'print'
      // ],
      columns: [{
          "data": "user_id",
        },
        {
          "data": "fullname"
        },
        {
          "data": "mobile"
        },
        {
          "data": "country"
        },
        {
          "data": "address"
        },
        {
          "data": "dob"
        },
        {
          "data": "image"
        },
        {
          "data": "image_two"
        },
        {
          "data": "selfie_image"
        },
        {
          "data": "status"
        }
      ],
      'columnDefs': [{
        'targets': [0, 7],
        /* column index */
        'orderable': false,
        /* true or false */
      }],


    });

    table.columns().every(function() {
      var table = this;
      $('input', this.header()).on('keyup change', function() {
        if (table.search() !== this.value) {
          table.search(this.value).draw();
        }
      });
    });
    // /*Change status*/
    function change_status(id, status, user_id) {

      if (status == false) {

        swal({
          title: "Reject KYC",
          text: "Enter rejection reason:",
          type: "input",
          showCancelButton: true,
          closeOnConfirm: false,
          confirmButtonText: "Submit"
        }, function(reason) {

          if (reason === false) return false;

          if (reason.trim() === "") {
            swal.showInputError("Reason is required!");
            return false;
          }

          sendStatus(id, status, user_id, reason);

        });

      } else {

        swal({
          title: "KYC Request",
          text: "Are you sure you want to approve?",
          type: "warning",
          showCancelButton: true
        }, function(isConfirm) {

          if (isConfirm) {
            sendStatus(id, status, user_id, "");
          }

        });

      }

    }


    function sendStatus(id, status, user_id, reason) {
      $.ajax({
        url: "<?php echo site_url(); ?>" + "admin/kyc_request/change_state/" + id + "/" + status + "/" + user_id,
        type: "POST",
        dataType: "json",
        data: {
          reason: reason
        },
        success: function(data) {

          table.ajax.reload();

          $.ajax({
            url: "<?php echo site_url(); ?>" + "admin/kyc_request/change_status_notification",
            type: "POST",
            dataType: "json",
            data: data,
            success: function() {
              table.ajax.reload();
            }
          });

          swal.close();
        }
      });
    }
    // function change_status(id, status,user_id) {

    //   swal({
    //     title: "kyc request",
    //     text: "Are you sure you want to change status!",
    //     type: "warning",
    //     showCancelButton: true,
    //     confirmButtonColor: "#2e93d9",
    //     confirmButtonText: "Confirm",
    //     closeOnConfirm: true,
    //     closeOnCancel: true
    //   }, function(isConfirm) {
    //     if (isConfirm) {
    //       $.ajax({
    //         url: "<?php echo site_url(); ?>" + "admin/kyc_request/change_state/" + id + "/" + status + "/" + user_id,
    //         type: "GET",
    //         dataType:'json',
    //         success: function(data) {
    //           table.ajax.reload();
    //           console.log(data);

    //           $.ajax({
    //             url: "<?php echo site_url(); ?>" + "admin/kyc_request/change_status_notification",
    //             type: "POST",
    //             dataType: 'json',
    //             data:data,
    //             success: function(data) {
    //               table.ajax.reload();

    //             },
    //             error: function(jqXHR, textStatus, errorThrown) {},
    //             complete: function() {}
    //           }); // END OF AJAX CALL
    //         },
    //         error: function(jqXHR, textStatus, errorThrown) {},
    //         complete: function() {}
    //       }); // END OF AJAX CALL
    //     }
    //   });
    // }

    /*Remove kyc details*/
    function remove(id) {
      swal({
        title: "Delete kyc",
        text: "Are you sure you want to delete kyc?",
        type: "error",
        showCancelButton: true,
        confirmButtonColor: "#2e93d9",
        confirmButtonText: "Confirm",
        closeOnConfirm: false
      }, function(isConfirm) {
        if (isConfirm) {
          $.ajax({
            url: "<?php echo site_url(); ?>" + "admin/kyc_request/remove/" + id,
            type: "GET",
            success: function(data) {

              var url = "<?php echo site_url(); ?>" + 'admin/kyc_request/listing/';
              window.location.href = url;

            },
            error: function(jqXHR, textStatus, errorThrown) {},
            complete: function() {}
          }); // END OF AJAX CALL
        }
      })
    }
  </script>
  <script>
    $(document).ready(function() {

      setTimeout(function() {
        let sort = $(".sorting_asc").attr('aria-label');
        if (sort == 'Action') {
          $(".sorting_asc").addClass("sorting_disabled").removeClass("sorting_asc")
        }
      }, 200);

    });
  </script>
</body>

</html>