<!-- <1?php print_r($result); die; ?> -->
<html class="no-js " lang="en">
   <head>
      <?php $data['title'] = "Notification";  $this->load->view('admin/inc/stylesheet',$data);  ?>
      <link rel="stylesheet" href="<?php echo base_url();?>assets/plugins/magnific-popup/dist/magnific-popup.css" />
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
                  <h2>Send Notification
                  </h2>
               </div>
               <div class="col-lg-5 col-md-6 col-sm-12">
                  <ul class="breadcrumb float-md-right">
                     <li class="breadcrumb-item"><a href="<?php echo site_url();?>admin/dashboard"><i class="zmdi zmdi-home"></i>Dashboard</a></li>
                     <li class="breadcrumb-item"><a href="<?php echo site_url();?>admin/notification/listing">Notification List</a></li>
                     <li class="breadcrumb-item active">Send Notification</li>
                  </ul>
               </div>
            </div>
         </div>
         <div class="container-fluid">
            <div class="row">
               <div class="col-md-12 col-lg-12 col-xl-12">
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
                                 <a href="<?php echo site_url('admin/notification/listing');?>" class="btn btn-raised waves-effect waves-float waves-red text-left bg-orange"><i class="zmdi zmdi-arrow-left"></i></a>
                              </div>
                           </div>
                           <div class="bg-custom bg-profile  button-color-css">
                           </div>
                           <?php echo form_open('admin/notification/add/',array('id'=>'add_notification', 'name'=>'add_notification', 'class' => 'form-horizontal group-border-dashed', 'method' => 'post', 'enctype'=>'multipart/form-data')); ?>

                           <div class="body">
                              <hr>
                              <div class="row clearfix">
                                <!-- <div class="col-md-6">
                                  <div class="form-group form-float">
                                     <div class="form-line focused">
                                        <input type="text" class="form-control" name="title" id="title" data-parsley-maxlength="50" required value="<?php echo set_value('title',$result['title']); ?>" >
                                        <label class="form-label">Title (Max 50 characters allowed)</label>
                                        <?php echo form_error('title'); ?>
                                     </div>
                                  </div>
                                </div> -->
                                <div class="col-md-12">
                                  <div class="form-group form-float">
                                     <div class="form-line focused">
                                        <textarea id="description" name="description" class="form-control" data-parsley-maxlength="800" ><?php echo set_value('description',$result['description']); ?></textarea>
                                        <label class="form-label">Message (Max 800 characters allowed)</label>
                                        <?php echo form_error('description'); ?>
                                     </div>
                                  </div>
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-md-12">
                                    <div class="form-group form-float">
                                          <div class="form-line focused">
                                             <div class="form-group form-float">
                                             <div class="demo-checkbox">
                                                <input type="checkbox" id="basic_checkbox_1">
                                                <label for="basic_checkbox_1">Select All User</label>
                                             </div>
                                       </div>
                                          <br>
                                             <select class="form-control"  multiple="multiple"  id="inventor_ids" name="user_ids[]">
                                                <?php 
                                                $customerlist = $this->notification_model->get_customerlist();
                                                foreach($customerlist as $userkey => $uservalue) { ?>
                                                   <option value="<?php echo $uservalue['id']; ?>" <?php if(isset($result['country_code']) && $result['country_code'] == $countryvalue['code']) echo 'selected'; ?>><?php echo $uservalue['fullname']," ( ".$uservalue['mobile']." )";?></option>
                                                <?php }?>
                                             </select>
                                             <label class="form-label">Select User</label>
                                             <?php echo form_error('user_ids'); ?>
                                          </div>
                                    </div>
                                 </div>

                             
                                <div class="col-md-6 offset-md-3">
                                  <div class="form-group">
                                    <button type="submit" class="btn g-bg-blue waves-effect btn-file m-t-20">Send</button>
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
      
      <script type="text/javascript"> $("#inventor_ids").select2(); $("#sponsor_ids").select2(); </script>
      <script type="text/javascript">
       
          $('#sent_date').datetimepicker({
                format:'Y/m/d h:i a',
                minDate: 0,
                step:10
            });

         $("#basic_checkbox_1").click(function(){
            if($("#basic_checkbox_1").is(':checked') ){ //select all
              $("#inventor_ids").find('option').prop("selected",true);
              $("#inventor_ids").trigger('change');
            } else { //deselect all
              $("#inventor_ids").find('option').prop("selected",false);
              $("#inventor_ids").trigger('change');
            }
         });

         $("#basic_checkbox_8").click(function(){
            if($("#basic_checkbox_8").is(':checked') ){ //select all
              $("#sponsor_ids").find('option').prop("selected",true);
              $("#sponsor_ids").trigger('change');
            } else { //deselect all
              $("#sponsor_ids").find('option').prop("selected",false);
              $("#sponsor_ids").trigger('change');
            }
         });
      </script>
   </body>
</html>