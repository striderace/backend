<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $this->site_name; ?></title>

    <link href="<?php echo base_url();?>assets/plugins/bootstrap-table/dist/bootstrap-table.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="<?php echo base_url();?>assets/plugins/magnific-popup/dist/magnific-popup.css" />
    <?php   $this->load->view('admin/inc/stylesheet');  ?>
</head>

<body class="fixed-left">
    <div id="wrapper">
        <?php $this->load->view('admin/inc/header');  ?>
        <?php $data['pagename'] = "admin"; $data['subpagename'] = ""; $this->load->view('admin/inc/left-menu',$data);  ?>
        <div class="content-page">
            <div class="content">
                <div class="container">
                    <div class="row">
                        <?php if ($this->session->flashdata('error_msg')) {
                            echo '<div class="alert alert-danger">'.$this->session->flashdata('error_msg').'</div>';
                            } ?>
                            <?php if (isset($error_msg) && $error_msg != '') {
                                echo '<div class="alert alert-danger">'.$error_msg.'</div>';
                            } ?>
                            <?php if ($this->session->flashdata('succ_msg')) {
                                echo '<div class="alert alert-success">'.$this->session->flashdata('succ_msg').'</div>';
                            } ?>
                        <div class="col-sm-12">
                            <h4 class="page-title">ADMIN LIST</h4>
                            <ol class="breadcrumb">
                                <li><a href="<?php echo site_url('admin/dashboard');?>">Dashboard</a></li>
                                <li class="active"> Admin List </li>
                            </ol>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="portlet"><!-- /primary heading -->
                                <div id="portlet2" class="panel-collapse collapse in">
                                    <div class="portlet-body p-t-0"
                                        <div class="table-responsive">
                                            <div id="toolbar">
                                                <a href="<?php echo site_url(); ?>admin/admin/add" id="demo-add-row" class="btn btn-app waves-effect waves-light btn-rounded"><span class="btn-label"><i class="fa fa-plus"></i></span>Add Admin </a>
                                                <a onclick="export_data();" id="demo-add-row" class="btn btn-app waves-effect waves-light btn-rounded"><span class="btn-label"><i class="fa fa-share"></i></span>Export </a>
                                            </div>
                                            <table id="user_table" data-toggle="table"
                                                data-toolbar="#toolbar"
                                                data-url="<?php echo site_url('admin/admin/ajax_list')?>"
                                                data-pagination="true"
                                                data-side-pagination="server"
                                                data-search="true"
                                                data-show-toggle="false"
                                                data-show-columns="false"
                                                data-sort-name="id"
                                                data-page-list="[5, 10, 20]"
                                                data-page-size="10"
                                                data-sort-order="desc"
                                                data-show-refresh="true"
                                                data-show-export="true"
                                                data-export-types="['excel','csv','pdf']"
                                                class="table-bordered"
                                                data-export-options='{
                                                    "fileName": "post", 
                                                    "worksheetName": "post",         
                                                    "jspdf": {                  
                                                    "autotable": {
                                                        "styles": { "rowHeight": 20, "fontSize": 10 },
                                                        "headerStyles": { "fillColor": 255, "textColor": 0 },
                                                        "alternateRowStyles": { "fillColor": [60, 69, 79], "textColor": 255 }
                                                        }
                                                    }
                                                }'
                                                >
                                                <thead>
                                                    <tr>
                                                        <th data-field="profile_image" data-sortable="true"> Profile Image </th>
                                                        <th data-field="email" data-sortable="true"> Email </th>
                                                        <th data-field="full_name" > Name </th>
                                                        <th data-field="mobile"> Mobile </th>
                                                        <th data-field="login" data-sortable="true"> Login </th>
                                                        <th data-field="status" data-align="center">Status</th>
                                                        <th data-field="permission_action" data-align="center">Access Role</th>
                                                        <th data-field="action" data-align="center">Action</th>
                                                    </tr>
                                                </thead>
                                                
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php   $this->load->view('admin/inc/footer');  ?>
        </div>
         <?php   $this->load->view('admin/inc/right-bar');  ?>
    </div>
    <?php   $this->load->view('admin/inc/scripts');  ?> 
    <script src="<?php echo base_url();?>assets/plugins/bootstrap-table/dist/bootstrap-table.min.js"></script>
    <script src="<?php echo base_url();?>assets/pages/jquery.bs-table.js"></script>
    <script type="text/javascript" src="<?php echo base_url();?>assets/plugins/magnific-popup/dist/jquery.magnific-popup.min.js"></script>
    <script>
        var table = $('#user_table');
        $(document).ready(function() {
            //datatables
            table.bootstrapTable({ 
                "processing": true, //Feature control the processing indicator.
                "serverSide": true, //Feature control DataTables' server-side processing mode.
            });
        });
        $('#user_table').on('load-success.bs.table', function (data) {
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
        });
        function change_state(id,status,) 
        {
            swal({   
                title: "Are you sure?",   
                text: "You want to change status!",   
                type: "warning",   
                showCancelButton: true,   
                confirmButtonColor: "#ed1c24",   
                confirmButtonText: "Confirm",   
                closeOnConfirm: false 
            }).then(function () {
                $.ajax({
                    url:  "<?php echo site_url();?>admin/admin/admin_state/"+id+"/"+status,
                    type: "GET",
                    success: function(data)
                    {
                        $('#user_table').bootstrapTable('refresh');
                      
                    },
                        error: function(jqXHR, textStatus, errorThrown){                
                    },
                        complete: function(){
                    }
                }); // END OF AJAX CALL
                
            });
        }
        function export_data() 
        {   
            var params = {};
            
            $('.search').find('input').each(function(){
                params['search'] = $(this).val();
            });
            $.ajax({
                url:  "<?php echo site_url();?>admin/customer/set_session/",
                type: "POST",
                data:params,
                success: function()
                {
                    window.location.href = '<?php echo site_url();?>admin/customer/export';
                },
                    error: function(jqXHR, textStatus, errorThrown){                
                },
                    complete: function(){
                }
            }); 
        }
    </script>  

</body>
</html>