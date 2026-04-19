<!-- <1?php echo "<pre>"; print_r($result); die; ?> -->
<html class="no-js " lang="en">
   <head>
      <?php $data['title'] = "user";  $this->load->view('admin/inc/stylesheet',$data);  ?>
   </head>
   <body class="<?php echo THEME_COLOR; ?>">
      <!-- Top Bar -->
      <?php $this->load->view('admin/inc/header'); ?>
      <!-- Left Sidebar -->
      <?php $data['pagename'] = "user"; $data['subpagename'] = ""; $this->load->view('admin/inc/left-menu',$data); ?>
      <!-- Right Sidebar -->
      <?php $this->load->view('admin/inc/right-bar'); ?>
      <section class="content">
         <div class="block-header">
            <div class="row">
               <div class="col-lg-7 col-md-6 col-sm-12">
                  <h2>Edit User
                  </h2>
               </div>
               <div class="col-lg-5 col-md-6 col-sm-12">
                  <ul class="breadcrumb float-md-right">
                     <li class="breadcrumb-item"><a href="<?php echo site_url();?>admin/dashboard"><i class="zmdi zmdi-home"></i>Dashboard</a></li>
                     <li class="breadcrumb-item"><a href="<?php echo site_url();?>admin/user/listing">user List</a></li>
                     <li class="breadcrumb-item active">Edit User</li>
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
                                 <a href="<?php echo site_url('admin/user/listing');?>" class="btn btn-raised waves-effect waves-float waves-red text-left bg-blue"><i class="zmdi zmdi-arrow-left"></i></a>
                              </div>
                           </div>
                           <div class="bg-custom bg-profile  button-color-css">
                           </div>
                           <?php echo form_open('admin/user/edit/',array('id'=>'edit_user', 'name'=>'edit_user', 'class' => 'form-horizontal group-border-dashed', 'method' => 'post', 'enctype'=>'multipart/form-data', 'onsubmit' => 'return submit_form();')); ?>
                           <div class="form-group">
                              <div class="text-center preview_holder" >
                                 <img id="imagePreview" class="img-responsive img-thumbnail" />
                              </div>
                              <div class="text-center m-b-10">
                                 <div class="form-group text-center">
                                    <div class="">
                                       <span class="btn g-bg-blue waves-effect m-b-15 btn-file">
                                       Change <input type="file" id="profile_image" name="profile_image" class="filestyle" data-parsley-pattern="[^.]+(.png|.jpg|.jpeg)$" data-parsley-pattern-message="Please upload image with valid extension" data-parsley-trigger="change" data-parsley-errors-container=".profile_error"/>
                                       </span>
                                       <?php echo form_error('image'); ?>
                                    </div>
                                    <span class="profile_error"></span>
                                 </div>
                              </div>
                           </div>
                           <input type="hidden" value="<?php echo set_value('id',$result['id']); ?>" name="id">
                           <div class="body">
                              <hr>
                              <div class="row clearfix">
                                 <div class="col-md-6">
                                    <div class="form-group form-float">
                                       <div class="form-line focused">
                                          <input type="text" class="form-control" name="fullname" id="fullname" required value="<?php echo set_value('full_name',$result['fullname']); ?>" data-parsley-pattern="^[a-z\ A-Z]+$" data-parsley-pattern-message="Numbers, special characters and space are not allowed" data-parsley-required-message="Please enter first name" data-parsley-length="[3, 32]" data-parsley-length-message="Please enter valid first name">
                                          <label class="form-label">Full Name</label>
                                          <?php echo form_error('fullname'); ?>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="col-md-12">
                                    <div class="form-group form-float">
                                       <div class="form-line focused">
                                          <input type="email" class="form-control" name="email" id="email" value="<?php echo set_value('email',$result['email']); ?>" required data-parsley-type="email" data-parsley-required-message="Please enter email" data-parsley-type-message="Please enter valid email">
                                          <label class="form-label">Email</label>
                                          <?php echo form_error('email'); ?>
                                       </div>
                                    </div>
                                 </div>

                                 <div class="col-md-12">
                                    <div class="row clearfix">
                                      <div class="col-md-6">
                                          <div class="form-group form-float">
                                              <div class="form-line focused">
                                                  <select class="form-control" id="country_code" name="country_code" required data-parsley-required-message="Please select country code">
                                                      <option value="">Select Country Code</option>
                                                      <?php 
                                                      $country_list = $this->common->get_countrylist();
                                                      foreach($country_list as $countrykey => $countryvalue) { ?>
                                                        <option value="<?php echo $countryvalue['code']; ?>" <?php if(isset($result['country_code']) && $result['country_code'] == $countryvalue['code']) echo 'selected'; ?>><?php echo $countryvalue['code']," ( ".$countryvalue['name']." )";?></option>
                                                      <?php }?>
                                                  </select>
                                                  <?php echo form_error('country_code'); ?> 
                                              </div>
                                          </div>
                                      </div>
                                      <div class="col-md-6">
                                          <div class="form-group form-float">
                                              <div class="form-line focused">
                                                  <input type="text" class="form-control" name="phone" id="phone" required data-parsley-minlength="8" data-parsley-maxlength="11" data-parsley-type="number" value="<?php echo set_value('phone',$result['phone']); ?>" data-parsley-required-message="Please enter phone number" data-parsley-minlength-message="Please enter valid phone number" data-parsley-maxlength-message="Please enter valid phone number" >
                                                  <label class="form-label">Phone</label>
                                                  <?php echo form_error('phone'); ?>
                                              </div>
                                          </div>
                                      </div>
                                    </div>
                                 </div>
                                
                                 
                                 <?php if(!empty($result['signup_type']) && $result['signup_type'] == "Normal"){ ?> 
                                 <!-- <div class="col-md-12">
                                    <div class="form-group form-float">
                                       <div class="form-line focused">
                                          <input type="password" style="display: none;">
                                          <input type="password" class="form-control" name="password" id="password" data-parsley-minlength="6">
                                          <label class="form-label">Change Password</label>
                                          <?php echo form_error('password'); ?>
                                       </div>
                                    </div>
                                 </div> -->
                                 <?php } ?>
                                 <div class="clearfix"></div>
                                 <div class="col-md-6 offset-md-3">
                                    <div class="form-group">
                                       <button type="submit" class="btn g-bg-blue waves-effect btn-file m-t-20">Update</button>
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
      <script type="text/javascript"> $("#country_code").select2();</script>
      <script type="text/javascript">
         $(document).ready(function(e) {
             $("#imagePreview").css("background-image", "url('<?php echo $result['profile_image']; ?>')");
             $(document).on('click','input[type=checkbox]',function() 
             {
                 $(this).parent().find('li input[type=checkbox]').prop('checked', $(this).is(':checked'));
                 var sibs = false;
                 $(this).closest('ul').children('li').each(function () {
                     if($('input[type=checkbox]', this).is(':checked')) sibs=true;
                 })
                 $(this).parents('ul').prev().prev().prop('checked', sibs);
             });
         });
         function readURL(input) {
             if (input.files && input.files[0]) {
                 var reader = new FileReader();
         
                 reader.onload = function (e) {
                     $("#imagePreview").css("background-image", "url("+e.target.result+")");
                 }
         
                 reader.readAsDataURL(input.files[0]);
             }
         }
         $("#profile_image").change(function () {
             readURL(this);
         });
      </script>
   </body>
</html>