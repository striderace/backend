<html class="no-js " lang="en">

<head>
   <?php $data['title'] = "Admin";
   $this->load->view('admin/inc/stylesheet', $data);  ?>
</head>

<body class="<?php echo THEME_COLOR; ?>">
   <!-- Top Bar -->
   <?php $this->load->view('admin/inc/header'); ?>
   <!-- Left Sidebar -->
   <?php $data['pagename'] = "profile";
   $data['subpagename'] = "";
   $this->load->view('admin/inc/left-menu', $data); ?>
   <!-- Right Sidebar -->
   <?php $this->load->view('admin/inc/right-bar'); ?>
   <section class="content">
      <div class="block-header">
         <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
               <h2>EDIT PROFILE</h2>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12">
               <ul class="breadcrumb float-md-right">
                  <li class="breadcrumb-item"><a href="<?php echo site_url(); ?>admin/dashboard"><i class="zmdi zmdi-home"></i>Dashboard</a></li>
                  <li class="breadcrumb-item active">Edit Profile</li>
               </ul>
            </div>
         </div>
      </div>
      <div class="container-fluid">
         <div class="row">
            <div class="col-md-12 col-lg-12 col-xl-12">
               <!-- <?php //if ($this->session->flashdata('success_msg')) { 
                     ?>
                  <div class="alert alert-success alert-dismissable zoomIn animated">
                     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button><?php echo $this->session->flashdata('success_msg') ?><a class="alert-link" href="#"></a>.
                  </div>
               <?php //} 
               ?>
               <?php //if ($this->session->flashdata('error_msg')) { 
               ?>
                  <div class="alert alert-danger alert-dismissable zoomIn animated">
                     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button><?php echo $this->session->flashdata('error_msg') ?><a class="alert-link" href="#"></a>.
                  </div>
               <?php //} 
               ?> <?php //if (isset($error_msg) && $error_msg != '') { 
                              ?>
                  <div class="alert alert-danger alert-dismissable zoomIn animated">
                     <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button><?php echo $error_msg; ?><a class="alert-link" href="#"></a>.
                  </div>
               <?php //} 
               ?> -->
               <!-- View -->
               <div class="row clearfix">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <div class="card member-card">
                        <div class="header l-app">
                           <div class="col-12 text-left">
                              <a href="javascript:void(0)" onclick="history.go(-1)" class="btn btn-raised waves-effect waves-float waves-red text-left bg-blue"><i class="zmdi zmdi-arrow-left"></i></a>
                           </div>
                        </div>
                        <div class="bg-custom bg-profile  button-color-css">
                        </div>
                        <?php echo form_open('admin/profile/edit_profile/', array('id' => 'edit_profile', 'name' => 'edit_profile', 'class' => 'form-horizontal group-border-dashed', 'method' => 'post', 'enctype' => 'multipart/form-data', 'onsubmit' => 'return submit_form();')); ?>
                        <div class="form-group">
                           <div class="text-center preview_holder">
                              <img id="imagePreview" class="img-responsive img-thumbnail" />
                           </div>
                           <div class="text-center m-b-10">
                              <div class="form-group text-center">
                                 <div class="">
                                    <span class="btn g-bg-blue waves-effect m-b-15 btn-file">
                                       <!-- Change <input type="file" id="profile_image" name="image" class="filestyle" data-parsley-pattern="[^.]+(.png|.jpg|.jpeg)$" data-parsley-pattern-message="Please upload image with valid extension" data-parsley-trigger="change" data-parsley-errors-container=".profile_error" /> -->
                                       Change <input type="file" id="profile_image" name="profile_image" class="filestyle" data-parsley-pattern="[^.]+(.png|.jpg|.jpeg)$" data-parsley-pattern-message="Please upload image with valid extension" data-parsley-trigger="change" data-parsley-errors-container=".profile_error" />
                                    </span>
                                    <?php echo form_error('profile_image'); ?>
                                 </div>
                                 <span class="profile_error"></span>
                                 <span class="error"><?php if (isset($error) && $error != '') {
                                                         echo $error;
                                                      } ?></span>
                              </div>
                           </div>
                        </div>
                        <input type="hidden" value="<?php echo set_value('id', $result['id']); ?>" name="id">
                        <div class="body">
                           <hr>
                           <div class="row clearfix">
                              <div class="col-md-12">
                                 <div class="form-group form-float">
                                    <div class="form-line focused">
                                       <input type="text" class="form-control" name="name" id="name" required data-parsley-required-message="Please enter name" value="<?php echo set_value('name', $result['name']); ?>">
                                       <label class="form-label">Name</label>
                                       <?php echo form_error('name'); ?>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-md-12">
                                 <div class="form-group form-float">
                                    <div class="form-line focused">
                                       <input type="email" class="form-control" name="email" id="email" required value="<?php echo set_value('email', $result['email']); ?>">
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
                                             <select class="form-control" id="country_code" name="country_code" required>
                                                <option value="">Select Country Code</option>
                                                <?php
                                                $country_list = $this->common->get_countrylist();
                                                foreach ($country_list as $countrykey => $countryvalue) { ?>
                                                   <option value="<?php echo $countryvalue['code']; ?>" <?php if (isset($result['country_code']) && $result['country_code'] == $countryvalue['code']) echo 'selected'; ?>><?php echo $countryvalue['code'], " ( " . $countryvalue['name'] . " )"; ?></option>
                                                <?php } ?>
                                             </select>
                                             <?php echo form_error('country_code'); ?>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="form-group form-float">
                                          <div class="form-line focused">
                                             <input type="text" class="form-control" name="phone" id="phone" required data-parsley-minlength="6" data-parsley-maxlength="15" data-parsley-type="number" value="<?php echo set_value('phone', $result['phone']); ?>">
                                             <label class="form-label">Phone</label>
                                             <?php echo form_error('phone'); ?>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>

                              <div class="col-md-12">
                                 <div class="form-group form-float">
                                    <div class="form-line focused">
                                       <input type="text" class="form-control" name="address" id="address" required value="<?php echo set_value('address', $result['address']); ?>">
                                       <label class="form-label">Address</label>
                                       <?php echo form_error('address'); ?>
                                    </div>
                                 </div>
                              </div>

                              <div class="col-md-12">
                                 <div class="row clearfix">
                                    <div class="col-md-6">
                                       <div class="form-group form-float">
                                          <div class="form-line focused">
                                             <input type="text" class="form-control" name="latitude" id="latitude" required data-parsley-type="number" value="<?php echo set_value('latitude', $result['latitude']); ?>">
                                             <label class="form-label">Latitude</label>
                                             <?php echo form_error('latitude'); ?>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="form-group form-float">
                                          <div class="form-line focused">
                                             <input type="text" class="form-control" name="longitude" id="longitude" required data-parsley-type="number" value="<?php echo set_value('longitude', $result['longitude']); ?>">
                                             <label class="form-label">Longitude</label>
                                             <?php echo form_error('longitude'); ?>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>


                              <div class="col-md-12">
                                 <div class="row clearfix">
                                    <div class="col-md-6">
                                       <div class="form-group form-float">
                                          <div class="form-line focused">
                                             <input type="text" class="form-control" name="bank_name" id="bank_name" value="<?php echo set_value('bank_name', $result['bank_name']); ?>">
                                             <label class="form-label">Bank Name</label>
                                             <?php echo form_error('bank_name'); ?>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="form-group form-float">
                                          <div class="form-line focused">
                                             <input type="text" class="form-control" name="account_number" id="account_number" data-parsley-type="number" value="<?php echo set_value('account_number', $result['account_number']); ?>">
                                             <label class="form-label">Account Number</label>
                                             <?php echo form_error('account_number'); ?>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>


                              <div class="col-md-12">
                                 <div class="row clearfix">
                                    <div class="col-md-6">
                                       <div class="form-group form-float">
                                          <div class="form-line focused">
                                             <input type="text" class="form-control" name="account_holder_name" id="account_holder_name" value="<?php echo set_value('account_holder_name', $result['account_holder_name']); ?>">
                                             <label class="form-label">Account Holder Name</label>
                                             <?php echo form_error('account_holder_name'); ?>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="form-group form-float">
                                          <div class="form-line focused">
                                             <input type="text" class="form-control" name="iban_number" id="iban_number" value="<?php echo set_value('iban_number', $result['iban_number']); ?>">
                                             <label class="form-label">Iban Number</label>
                                             <?php echo form_error('iban_number'); ?>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>

                              <div class="col-md-12">
                                 <div class="row clearfix">
                                    <div class="col-md-6">
                                       <div class="form-group form-float">
                                          <div class="form-line focused">
                                             <input type="text" class="form-control" name="nagad" id="nagad" value="<?php echo set_value('nagad', $result['nagad']); ?>">
                                             <label class="form-label">Nagad</label>
                                             <?php echo form_error('nagad'); ?>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="form-group form-float">
                                          <div class="form-line focused">
                                             <input type="text" class="form-control" name="bkash" id="bkash" value="<?php echo set_value('bkash', $result['bkash']); ?>">
                                             <label class="form-label">Bkash</label>
                                             <?php echo form_error('bkash'); ?>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>


                              <div class="col-md-12">
                                 <div class="row clearfix">
                                    <div class="col-md-6">
                                       <div class="form-group form-float">
                                          <div class="form-line focused">
                                             <input type="text" class="form-control" name="usdt" id="usdt" value="<?php echo set_value('usdt', $result['usdt']); ?>">
                                             <label class="form-label">USDT (TRC 20 only)</label>
                                             <?php echo form_error('usdt'); ?>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="form-group form-float">
                                          <div class="form-line focused">
                                             <input type="text" class="form-control" name="btc" id="btc" value="<?php echo set_value('btc', $result['btc']); ?>">
                                             <label class="form-label">BTC</label>
                                             <?php echo form_error('btc'); ?>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>


                              <div class="col-md-12">
                                 <div class="row clearfix">
                                    <div class="col-md-6">
                                       <div class="form-group form-float">
                                          <div class="form-line focused">
                                             <input type="text" class="form-control" name="eth" id="eth" value="<?php echo set_value('eth', $result['eth']); ?>">
                                             <label class="form-label">ETH</label>
                                             <?php echo form_error('eth'); ?>
                                          </div>
                                       </div>
                                    </div>

                                    <div class="col-md-6">
                                       <div class="form-group form-float">
                                          <div class="form-line focused">
                                             <input type="text" class="form-control" name="today_price" id="today_price" value="<?php echo set_value('today_price', $result['today_price']); ?>">
                                             <label class="form-label">Today USDT Price</label>
                                             <?php echo form_error('today_price'); ?>
                                          </div>
                                       </div>
                                    </div>
                                    
                                 </div>
                              </div>


                              <div class="col-md-12">
                                 <div class="form-group form-float">
                                    <div class="form-line focused">
                                       <input type="password" style="display: none;">
                                       <input type="password" class="form-control" name="password">
                                       <label class="form-label">Change Password</label>
                                       <?php echo form_error('password'); ?>
                                    </div>
                                 </div>
                              </div>
                              <div class="clearfix"></div>
                              <div class="col-md-6 offset-md-3">
                                 <div class="form-group">
                                    <button type="submit" value="update" name="edit_profile" class="btn g-bg-blue waves-effect btn-file m-t-20">Update</button>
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
   <script type="text/javascript">
      $("#country_code").select2();
   </script>
   <!-- google maps api -->
   <script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=<?php echo GOOGLE_API_KEY; ?>&libraries=places&sensor=false"></script>
   <!-- geocomplete -->
   <script src="<?php echo base_url(); ?>assets/js/jquery.geocomplete.js"></script>
   <script type="text/javascript">
      $("#address").focusout(function() {
         if ($("#address").val() == '') {
            $("#latitude").val('');
            $("#longitude").val('');
         }
      });
      $(function() {
         $("#address").geocomplete({
            address: ".geo-details",
            detailsAttribute: "data-geo"
         }).bind("geocode:result", function(event, result) {
            $("#latitude").val(result.geometry.location.lat().toFixed(8));
            $("#longitude").val(result.geometry.location.lng().toFixed(8));
         });
      });
   </script>

   <script type="text/javascript">
      $(document).ready(function(e) {
         $("#imagePreview").css("background-image", "url('<?php echo $result['profile_image']; ?>')");
         $(document).on('click', 'input[type=checkbox]', function() {
            $(this).parent().find('li input[type=checkbox]').prop('checked', $(this).is(':checked'));
            var sibs = false;
            $(this).closest('ul').children('li').each(function() {
               if ($('input[type=checkbox]', this).is(':checked')) sibs = true;
            })
            $(this).parents('ul').prev().prev().prop('checked', sibs);
         });
      });

      function readURL(input) {
         if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function(e) {
               $("#imagePreview").css("background-image", "url(" + e.target.result + ")");
            }

            reader.readAsDataURL(input.files[0]);
         }
      }
      $("#profile_image").change(function() {
         readURL(this);
      });
   </script>

</body>

</html>