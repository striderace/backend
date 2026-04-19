<html class="no-js " lang="en">
   <head>
      <?php $data['title'] = "settings";  $this->load->view('admin/inc/stylesheet',$data);  ?>
   </head>
   <body class="<?php echo THEME_COLOR; ?>">
      <!-- Top Bar -->
      <?php $this->load->view('admin/inc/header'); ?>
      <!-- Left Sidebar -->
      <?php $data['pagename'] = "settings"; $data['subpagename'] = ""; $this->load->view('admin/inc/left-menu',$data); ?>
      <!-- Right Sidebar -->
      <?php $this->load->view('admin/inc/right-bar'); ?>
      <section class="content">
         <div class="block-header">
            <div class="row">
               <div class="col-lg-7 col-md-6 col-sm-12">
                  <h2>Settings
                  </h2>
               </div>
               <div class="col-lg-5 col-md-6 col-sm-12">
                  <ul class="breadcrumb float-md-right">
                     <li class="breadcrumb-item"><a href="<?php echo site_url();?>admin/dashboard"><i class="zmdi zmdi-home"></i>Dashboard</a></li>
                     <li class="breadcrumb-item active">Settings</li>
                  </ul>
               </div>
            </div>
         </div>
         <div class="container-fluid">
            <div class="row">
               <div class="col-md-12">
                  <?php if($this->session->flashdata('success_msg')){ ?>
                  <div class="alert alert-success alert-dismissable zoomIn animated" >
                     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button><?php echo $this->session->flashdata('success_msg')?><a class="alert-link" href="#"></a>.
                  </div>
                  <?php } ?>
                  <?php if($this->session->flashdata('error_msg')){ ?>
                  <div class="alert alert-danger alert-dismissable zoomIn animated">
                     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button><?php echo $this->session->flashdata('error_msg')?><a class="alert-link" href="#"></a>.
                  </div>
                  <?php } ?> <?php if(isset($error_msg) && $error_msg != ''){ ?>
                  <div class="alert alert-danger alert-dismissable zoomIn animated">
                     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button><?php echo $error_msg; ?><a class="alert-link" href="#"></a>.
                  </div>
                  <?php } ?> 
                  <!-- View -->
                  <div class="row clearfix">
                     <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="card member-card">
                           <div class="header l-app">
                              <div class="col-12 text-left">
                                 <a href="<?php echo site_url('admin/dashboard');?>" class="btn btn-raised waves-effect waves-float waves-red text-left col-white bg-orange"><i class="zmdi zmdi-arrow-left"></i></a>
                              </div>
                           </div>
                           <div class="bg-custom bg-profile  button-color-css"> </div>
                           <?php echo form_open('admin/settings/edit/',array('id'=>'edit_settings', 'name'=>'edit_settings', 'class' => 'form-horizontal group-border-dashed', 'method' => 'post', 'enctype'=>'multipart/form-data')); ?>
                           
                              <div class="body">
                                    <div class="row clearfix">
                                    
                                    <div class="col-md-12">
                                       <h3>Commission</h3>
                                    </div>

                                    <div class="col-md-12">
                                       <div class="form-group form-float">
                                          <div class="form-line focused">
                                             <input type="number" class="form-control" min="0" max="100" name="commission" id="commission" required data-parsley-type="number" data-parsley-min="0" value="<?php echo set_value('commission',$result['commission']); ?>">
                                             <label class="form-label">Commission(%)</label>
                                             <?php echo form_error('commission'); ?>
                                          </div>
                                          <div class="help-info">This is the defualt Commission.</div>
                                       </div>
                                    </div>

                                    <div class="col-md-12">
                                       <h3>Taxes service Amount</h3>
                                    </div>

                                    <div class="col-md-6">
                                       <div class="form-group form-float">
                                          <div class="form-line focused">
                                             <input type="number" class="form-control" min="1" name="taxes_service" id="taxes_service" required data-parsley-type="number" data-parsley-min="1" value="<?php echo set_value('taxes_service',$result['taxes_service']); ?>">
                                             <label class="form-label">Taxes service Amount (USD)</label>
                                             <?php echo form_error('taxes_service'); ?>
                                          </div>
                                          <div class="help-info">This is the defualt Amount of Taxes Service.</div>
                                       </div>
                                    </div>

                                    <div class="col-md-6">
                                       <div class="form-group form-float">
                                          <div class="form-line focused">
                                             <input type="number" class="form-control" min="1" name="sar_taxes_service" id="sar_taxes_service" required data-parsley-type="number" data-parsley-min="1" value="<?php echo set_value('sar_taxes_service',$result['sar_taxes_service']); ?>">
                                             <label class="form-label">Taxes service Amount (SAR)</label>
                                             <?php echo form_error('sar_taxes_service'); ?>
                                          </div>
                                          <div class="help-info">This is the defualt Amount of Taxes Service.</div>
                                       </div>
                                    </div>

                                    <div class="col-md-12">
                                       <h3>Cancellation Amount</h3>
                                    </div>

                                    <div class="col-md-12">
                                       <div class="form-group form-float">
                                          <div class="form-line focused">
                                             <input type="number" class="form-control" min="0" max="100" name="cancellation_fee" id="cancellation_fee" required data-parsley-type="number" data-parsley-min="0" value="<?php echo set_value('cancellation_fee',$result['cancellation_fee']); ?>">
                                             <label class="form-label">Cancellation_fee(%)</label>
                                             <?php echo form_error('cancellation_fee'); ?>
                                          </div>
                                          <div class="help-info">This is the defualt Commission.</div>
                                       </div>
                                    </div>

                                    <!-- <div class="col-md-6">
                                       <div class="form-group form-float">
                                          <div class="form-line focused">
                                             <input type="number" class="form-control" min="1" name="cancellation_fee" id="cancellation_fee" required data-parsley-type="number" data-parsley-min="1" value="<?php echo set_value('cancellation_fee',$result['cancellation_fee']); ?>">
                                             <label class="form-label">Cancellation Amount (USD)</label>
                                             <?php echo form_error('cancellation_fee'); ?>
                                          </div>
                                          <div class="help-info">This is the defualt Amount of Cancellation.</div>
                                       </div>
                                    </div>

                                    <div class="col-md-6">
                                       <div class="form-group form-float">
                                          <div class="form-line focused">
                                             <input type="number" class="form-control" min="1" name="sar_cancellation_fee" id="sar_cancellation_fee" required data-parsley-type="number" data-parsley-min="1" value="<?php echo set_value('sar_cancellation_fee',$result['sar_cancellation_fee']); ?>">
                                             <label class="form-label">Cancellation Amount (SAR)</label>
                                             <?php echo form_error('sar_cancellation_fee'); ?>
                                          </div>
                                          <div class="help-info">This is the defualt Amount of Cancellation.</div>
                                       </div>
                                    </div> -->
                                  
                                    <div class="clearfix"></div>
                                    <div class="col-md-6 offset-md-3">
                                       <div class="form-group">
                                          <button type="submit" class="btn g-bg-blue waves-effect btn-file m-t-20" <?php $admin_permission = $this->common->get_admin_permission($this->session->userdata('admin_id'), '8');
                                             if ($admin_permission['is_edit'] == '0') { ?> disabled <?php } ?> >Update</button>
                                          <a href="javascript:;" onclick="history.go(-1); return false;" class="btn btn-raised btn-default waves-effect m-t-20">Back</a>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </form>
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
   </body>
</html>