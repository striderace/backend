<!doctype html>
<html class="no-js " lang="en">

<head>
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/magnific-popup/dist/magnific-popup.css" />
  <?php $data['title'] = "Subscription request";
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
  <?php $data['pagename'] = "subscription_request";
  $data['subpagename'] = "";
  $this->load->view('admin/inc/left-menu', $data); ?>

  <!-- Right Sidebar -->
  <?php $this->load->view('admin/inc/right-bar'); ?>

  <section class="content">
    <div class="block-header">
      <div class="row">
        <div class="col-lg-7 col-md-6 col-sm-12">
          <h2>Subscription request List
          </h2>
        </div>
        <div class="col-lg-5 col-md-6 col-sm-12">
          <ul class="breadcrumb float-md-right">
            <li class="breadcrumb-item">
              <a href="<?php echo site_url(); ?>admin/dashboard"><i class="zmdi zmdi-home"></i> Dashboard</a>
            </li>
            <li class="breadcrumb-item active">
              <a>Subscription request List</a>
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
              <div class="text"><b>Total subscription request : </b><?php echo $subscription_request; ?></div>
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
                        <th>Action</th>
                        <th>start Date</th>
                        <th>end Date</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Subscription name</th>
                        <th>Image</th>
                        <th>Status</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                        <!-- <th>#</th> -->
                        <th>Action</th>
                        <th>start Date</th>
                        <th>end Date</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Subscription name</th>
                        <th>Image</th>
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
        [ 10, 25, 50 ],
        [ '10 rows', '25 rows', '50 rows' ]
      ],
      buttons: [
          'pageLength',{
            // text: 'Add',
            //   action: function ( e, dt, node, config ) {
            //       window.location.href = SITE_URL+"admin/subscription_request/add";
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
        url: "<?php echo site_url(); ?>" + "admin/subscription_request/ajax_list",
        type: 'POST'
      },
      // buttons: [
      //   // 'copy', 'csv', 'excel', 'pdf', 'print'
      // ],
      columns: [
        {
          "data": "action",
          "width": "15%",
          'orderable': false
        },
        {
          "data": "start_date"
        },
        {
          "data": "end_date"
        },
        {
          "data": "fullname"
        },
        {
          "data": "email"
        },
        {
          "data": "name"
        },
        {
          "data": "image"
        },
        {
          "data": "status"
        }
      ],
      'columnDefs': [ {
        'targets': [0,6], /* column index */
        'orderable': false, /* true or false */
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
    /*Change status*/
    // function change_status(id,status,user_id) {

    //   swal({
    //     title: "subscription request",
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
    //         url: "<?php echo site_url(); ?>" + "admin/subscription_request/change_state/" + id + "/" + status + "/" + user_id,
    //         type: "GET",
    //         dataType: 'json',
    //         success: function(data) {
    //           table.ajax.reload();
    //           console.log(data);

    //           $.ajax({
    //             url: "<?php echo site_url(); ?>" + "admin/subscription_request/change_status_notification",
    //             type: "POST",
    //             dataType: 'json',
    //             data:data,
    //             success: function(data) {
    //               console.log('datadadadadadad',data);
                  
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

    let isStatusChanging = false;

    function change_status(id, status, user_id) {
      if (isStatusChanging) return; // Prevent double click
      isStatusChanging = true;

      swal({
        title: "Subscription Request",
        text: "Are you sure you want to change status?",
        type: "warning",
        showCancelButton: true,
        confirmButtonColor: "#2e93d9",
        confirmButtonText: "Confirm",
        closeOnConfirm: true,
        closeOnCancel: true
      }, function(isConfirm) {
        if (isConfirm) {
          $.ajax({
            url: "<?php echo site_url(); ?>" + "admin/subscription_request/change_state/" + id + "/" + status + "/" + user_id,
            type: "GET",
            dataType: 'json',
            success: function(data) {
              table.ajax.reload();
              console.log(data);

              // $.ajax({
              //   url: "<?php echo site_url(); ?>" + "admin/subscription_request/change_status_notification",
              //   type: "POST",
              //   dataType: 'json',
              //   data: data,
              //   success: function(data) {
              //     console.log('Notification Response:', data);
              //     table.ajax.reload();
              //   },
              //   error: function(jqXHR, textStatus, errorThrown) {
              //     console.error("Notification error:", textStatus);
              //   },
              //   complete: function() {
              //     isStatusChanging = false; // Allow future clicks
              //   }
              // });

            },
            error: function(jqXHR, textStatus, errorThrown) {
              console.error("Status change error:", textStatus);
            },
            complete: function() {
              isStatusChanging = false; // In case second AJAX fails
              table.ajax.reload();
            }
          });
        } else {
          isStatusChanging = false; // Reset if canceled
        }
      });
    }

    /*Change status*/
    function change_sub_status(id, status,user_id,sub_name) {
      swal({
        title: "Subscription Request",
        text: "Are you sure you want to change status!",
        type: "warning",
        showCancelButton: true,
        confirmButtonColor: "#2e93d9",
        confirmButtonText: "Confirm",
        closeOnConfirm: true,
        closeOnCancel: true
      }, function(isConfirm) {
        if (isConfirm) {
          $.ajax({
            url: "<?php echo site_url(); ?>" + "admin/subscription_request/change_sub_status/" + id + "/" + status,
            type: "GET",
            success: function(data) {
              table.ajax.reload();

              $.ajax({
                url: "<?php echo site_url(); ?>" + "admin/subscription_request/send_inactive_notification/" + user_id + "/" + status + "/" + sub_name + "/" + id,
                type: "POST",
                dataType: 'json',
                success: function(data) {
                  console.log('Notification Response:', data);
                  table.ajax.reload();
                },
                error: function(jqXHR, textStatus, errorThrown) {
                  console.error("Notification error:", textStatus);
                },
                complete: function() {
                  table.ajax.reload();
                  isStatusChanging = false; // Allow future clicks
                }
              });
            },
            error: function(jqXHR, textStatus, errorThrown) {},
            complete: function() {
              table.ajax.reload();
            }
          }); // END OF AJAX CALL
        }
      });
    }


    /*Remove subscription details*/
    function remove(id) {
      swal({
        title: "Delete subscription",
        text: "Are you sure you want to delete subscription?",
        type: "error",
        showCancelButton: true,
        confirmButtonColor: "#2e93d9",
        confirmButtonText: "Confirm",
        closeOnConfirm: false
      }, function(isConfirm) {
        if (isConfirm) {
          $.ajax({
            url: "<?php echo site_url(); ?>" + "admin/subscription_request/remove/" + id,
            type: "GET",
            success: function(data) {

              var url = "<?php echo site_url(); ?>" + 'admin/subscription_request/listing/';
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
              if(sort == 'Action'){
                $(".sorting_asc").addClass("sorting_disabled").removeClass("sorting_asc")
              }
    }, 200);
    
  });
</script>
</body>

</html>