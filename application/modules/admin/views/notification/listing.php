<!doctype html>
<html class="no-js " lang="en">
<head>
  <link rel="stylesheet" href="<?php echo base_url();?>assets/plugins/magnific-popup/dist/magnific-popup.css" />
  <?php $data['title'] = "Notification";  $this->load->view('admin/inc/stylesheet',$data);  ?>
  <!-- JQuery DataTable Css -->
  <link rel="stylesheet" href="<?php echo base_url();?>assets/plugins/jquery-datatable/dataTables.bootstrap4.min.css">
</head>
<body class="<?php echo THEME_COLOR; ?>">
  <!-- Top Bar -->
  <?php $this->load->view('admin/inc/header'); ?>

  <!-- Left Sidebar -->
  <?php $data['pagename'] = "notification"; $this->load->view('admin/inc/left-menu',$data); ?>

  <!-- Right Sidebar -->
  <?php $this->load->view('admin/inc/right-bar'); ?>
  
  <section class="content">
    <div class="block-header">
      <div class="row">
        <div class="col-lg-7 col-md-6 col-sm-12">
          <h2>Notifications
          </h2>
        </div>
        <div class="col-lg-5 col-md-6 col-sm-12">
          <ul class="breadcrumb float-md-right">
            <li class="breadcrumb-item">
              <a href="<?php echo site_url();?>admin/dashboard"><i class="zmdi zmdi-home"></i> Dashboard</a>
            </li>
            <li class="breadcrumb-item active">
                <a>Notification List</a>
            </li>
          </ul>
        </div>
      </div>
    </div>
    <div class="container-fluid">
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
                                              <th>#</th>
                                              <!-- <th>Title</th> -->
                                              <th>message</th>
                                              <th>Sent Date</th>
                                              <th>Status</th>
                                         <!--      <th>Action</th> -->
                                          </tr>
                                      </thead>
                                      <tfoot>
                                          <tr>
                                              <th>#</th>
                                              <!-- <th>Title</th> -->
                                              <th>message</th>
                                              <th>Sent Date</th>
                                              <th>Status</th>
                                              <!-- <th>Action</th> -->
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
    <script src="<?php echo base_url();?>assets/bundles/datatablescripts.bundle.js"></script>
    <script src="<?php echo base_url();?>assets/plugins/jquery-datatable/buttons/dataTables.buttons.min.js"></script>
    <script src="<?php echo base_url();?>assets/plugins/jquery-datatable/buttons/buttons.bootstrap4.min.js"></script>
    <script src="<?php echo base_url();?>assets/plugins/jquery-datatable/buttons/buttons.colVis.min.js"></script>
    <script src="<?php echo base_url();?>assets/plugins/jquery-datatable/buttons/buttons.flash.min.js"></script>
    <script src="<?php echo base_url();?>assets/plugins/jquery-datatable/buttons/buttons.html5.min.js"></script>
    <script src="<?php echo base_url();?>assets/plugins/jquery-datatable/buttons/buttons.print.min.js"></script>
    <script src="<?php echo base_url();?>assets/plugins/magnific-popup/dist/jquery.magnific-popup.min.js"></script>
    
<script>
  //Exportable table
  var table = $('.js-exportable').DataTable({
      dom: 'Bfrtip',
      processing: true,
      serverSide: true,
      order: [[0, 'asc']],
      iDisplayLength:10,
      lengthMenu: [
        [ 10, 25, 50 ],
        [ '10 rows', '25 rows', '50 rows' ]
      ],
      stateSave: true,
      "fnDrawCallback": function () {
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
        url: "<?php echo site_url();?>"+"admin/notification/ajax_list",
        type: 'POST'
      },
      buttons: [
          'pageLength',
          <?php
          $role = $this->session->userdata('role');

          $admin_permission = $this->common->get_admin_permission($this->session->userdata('admin_id'), '4');
          if (($role == 'S') || ($admin_permission['is_add'] == '10')) { ?>
            {
              text: 'Send',
              action: function ( e, dt, node, config ) {
                  window.location.href = SITE_URL+"admin/notification/add";
              },
            }
        <?php } ?>
      ],
      columns: [
        { "data": "id","orderable": false },
        // { "data": "title" },
        { "data": "description" },
        { "data": "sent_date" },
        { "data": "status","orderable": false }
        // { "data": "action", "orderable": false,"width": "20%"}
      ]
  });
      
  table.columns().every(function () {
      var table = this;
      $('input', this.header()).on('keyup change', function () {
          if (table.search() !== this.value) {
               table.search(this.value).draw();
          }
      });
  });
  
 /*Remove Notification details*/
 function remove(id) 
    {
      swal({   
          title: "Remove Notification",   
          text: "Are you sure you want to delete notification?",   
          type: "error",   
          showCancelButton: true, 
          confirmButtonColor: "#2e93d9",   
          confirmButtonText: "Confirm",   
          closeOnConfirm: false 
      },function (isConfirm) {
          if(isConfirm){
            $.ajax({
                url:  "<?php echo site_url();?>"+"admin/notification/remove/"+id,
                type: "GET",
                success: function(data)
                {
                    
                  var url ="<?php echo site_url();?>"+'admin/notification/listing/';
                  window.location.href = url;
                  
                },
                    error: function(jqXHR, textStatus, errorThrown){                
                },
                    complete: function(){
                }
            }); // END OF AJAX CALL
          }
      })
    }
</script>  
<script>
  $(document).ready(function() {

    setTimeout(function() {
         let sort = $(".sorting_asc").attr('aria-label');
              if(sort == '#'){
                $(".sorting_asc").addClass("sorting_disabled").removeClass("sorting_asc")
              }
    }, 200);
    
  });
</script>
</body>
</html>