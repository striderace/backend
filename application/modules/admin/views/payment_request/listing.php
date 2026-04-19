<!doctype html>
<html class="no-js " lang="en">

<head>
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/magnific-popup/dist/magnific-popup.css" />
  <?php $data['title'] = "Payment request";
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
  <?php $data['pagename'] = "payment_request";
  $data['subpagename'] = "";
  $this->load->view('admin/inc/left-menu', $data); ?>

  <!-- Right Sidebar -->
  <?php $this->load->view('admin/inc/right-bar'); ?>

  <section class="content">
    <div class="block-header">
      <div class="row">
        <div class="col-lg-7 col-md-6 col-sm-12">
          <h2>Payment List
          </h2>
        </div>
        <div class="col-lg-5 col-md-6 col-sm-12">
          <ul class="breadcrumb float-md-right">
            <li class="breadcrumb-item">
              <a href="<?php echo site_url(); ?>admin/dashboard"><i class="zmdi zmdi-home"></i> Dashboard</a>
            </li>
            <li class="breadcrumb-item active">
              <a>Payment List</a>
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
              <div class="text"><b>Total Payment : </b><?php echo $payment_request; ?></div>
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
                        <th>Date</th>
                        <th>User ID</th>
                        <th>Fullname</th>
                        <th>Amount</th>
                        <th>Action</th>
                        <th>Status</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                        <th>Date</th>
                        <th>User ID</th>
                        <th>Fullname</th>
                        <th>Amount</th>
                        <th>Action</th>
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


    <div class="modal fade" id="defaultModal" tabindex="-1" role="dialog" aria-modal="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="defaultModalLabel">Bank Details</h4>
      </div>
      <div class="modal-body">
        <table class="table table-bordered mb-0">
          <tbody>
            <tr>
              <th>Bank Name</th>
              <td id="bank_name"></td>
            </tr>
            <tr>
              <th>Account Number</th>
              <td id="account_number"></td>
            </tr>
            <tr>
              <th>Account Holder Name</th>
              <td id="account_holder_name"></td>
            </tr>
            <tr>
              <th>IBAN Number</th>
              <td id="iban_number"></td>
            </tr>
            <tr>
              <th>Nagad</th>
              <td id="nagad"></td>
            </tr>
            <tr>
              <th>Bkash</th>
              <td id="bkash"></td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-link waves-effect" data-dismiss="modal">CLOSE</button>
      </div>
    </div>
  </div>
</div>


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
            //       window.location.href = SITE_URL+"admin/payment_request/add";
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
        url: "<?php echo site_url(); ?>" + "admin/payment_request/ajax_list",
        type: 'POST'
      },
      // buttons: [
      //   // 'copy', 'csv', 'excel', 'pdf', 'print'
      // ],
      columns: [
        {
          "data": "insertdate",
          "width": "15%",
          'orderable': false
        },
        {
          "data": "user_id",
        },
        {
          "data": "fullname"
        },
        {
          "data": "amount"
        },
        {
          "data": "action"
        },
        {
          "data": "status"
        }
      ],
      'columnDefs': [ {
        'targets': [0,4], /* column index */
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
    function change_status(id, status, user_id , amount) {

      swal({
        title: "payment request",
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
            url: "<?php echo site_url(); ?>" + "admin/payment_request/change_state/" + id + "/" + status + "/" + user_id + "/" + amount,
            type: "GET",
            success: function(data) {
              table.ajax.reload();
            },
            error: function(jqXHR, textStatus, errorThrown) {},
            complete: function() {}
          }); // END OF AJAX CALL
        }
      });
    }


    /*Remove payment details*/
    function get_bank_detail(id) {
      // $('#defaultModal').modal('hide');
      
          $.ajax({
            url: "<?php echo site_url(); ?>" + "admin/payment_request/get_bank_detail/" + id,
            type: "GET",
            dataType:"json",
            success: function(data) {
              console.log(data);
              
              // $('#defaultModal').modal('show');
                // Fill modal fields
              $('#bank_name').text(data.bank_name);
              $('#account_number').text(data.account_number);
              $('#account_holder_name').text(data.account_holder_name);
              $('#iban_number').text(data.iban_number);

              if(data.nagad != undefined && data.nagad != null){
                $('#nagad').text(data.nagad);
              }else{
                $('#nagad').text('-');
              }

              if(data.bkash != undefined && data.bkash != null){
                $('#bkash').text(data.bkash);
              }else{
                $('#bkash').text('-');
              }

              // Show modal
              $('#defaultModal').modal('show');

            },
            error: function(jqXHR, textStatus, errorThrown) {},
            complete: function() {}
          }); // END OF AJAX CALL
       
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