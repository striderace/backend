<html class="no-js " lang="en">
   <head>
      <?php $data['title'] = "Terms privacy policy";  $this->load->view('admin/inc/stylesheet',$data);  ?>
   </head>
   <body class="<?php echo THEME_COLOR;?>">
      <!-- Top Bar -->
      <?php $this->load->view('admin/inc/header'); ?>
      <!-- Left Sidebar -->
      <?php $data['pagename'] = "page"; $data['subpagename'] = "terms_privacy_policy"; $this->load->view('admin/inc/left-menu',$data); ?>
      <!-- Right Sidebar -->
      <?php $this->load->view('admin/inc/right-bar'); ?>
      <section class="content">
         <div class="block-header">
            <div class="row">
               <div class="col-lg-7 col-md-6 col-sm-12">
                  <h2>Terms & Conditions</h2>
               </div>
               <div class="col-lg-5 col-md-6 col-sm-12">
                  <ul class="breadcrumb float-md-right">
                     <li class="breadcrumb-item"><a href="<?php echo site_url();?>admin/dashboard"><i class="zmdi zmdi-home"></i>Dashboard</a></li>
                     <li class="breadcrumb-item active">Edit Terms & Conditions</li>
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
                     <div class="col-lg-12 col-md-12">
                        <div class="card member-card">
                           <div class="header l-app">
                              <div class="col-12 text-left">
                                 <a onclick="history.go(-1)" id="back" class="btn btn-raised waves-effect waves-float waves-red text-left col-white bg-blue"><i class="zmdi zmdi-arrow-left"></i></a>
                              </div>
                           </div>
                           <?php echo form_open('admin/page/terms_privacy_policy/',array('id'=>'edit_terms_privacy_policy', 'name'=>'edit_terms_privacy_policy', 'class' => 'form-horizontal group-border-dashed', 'method' => 'post', 'enctype'=>'multipart/form-data', 'onsubmit' => 'return submit_form();')); ?>
                           
                             <div class="body">
                                <div class="row">
                                  <div class="col-md-12"><h3>Terms & Conditions</h3></div>

                                  <div class="col-md-12">
                                    <div class="form-group">
                                    <label>Contents (english)</label>
                                          <textarea id="contents" name="contents" class="form-control" placeholder="Enter Terms & Conditions" ><?php if(isset($contents['contents'])) echo $contents['contents']; ?></textarea>
                                          <?php echo form_error('contents'); ?>
                                      </div>
                                  </div>


                                  <div class="clearfix"></div>
                                  <div class="col-md-6 offset-md-3">
                                      <div class="form-group">
                                         <button type="submit" value="update" name="edit_terms_privacy_policy" class="btn g-bg-blue waves-effect btn-file m-t-20" <?php $admin_permission = $this->common->get_admin_permission($this->session->userdata('admin_id'), '9');
                                             if ($admin_permission['is_edit'] == '0') { ?> disabled <?php } ?> >Update</button>
                                         <!-- <a href="javascript:;" onclick="history.go(-1); return false;" class="btn btn-raised btn-default waves-effect m-t-20">Cancel</a> -->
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
        <script type="text/javascript" src="<?php echo base_url();?>assets/plugins/tinymce/tinymce.min.js"></script>
        <script type="text/javascript">
        $(document).ready(function () {
            if($("#contents").length > 0){
                tinymce.init({
                    selector: "textarea#contents",
                    theme: "modern",
                    height:200,
                    plugins: [
                        "advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker",
                        "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime nonbreaking",
                        "save table contextmenu directionality emoticons paste textcolor"
                    ],
                    toolbar: 'undo redo | styleselect | bold italic | fontselect | fontsizeselect | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | print preview fullpage | forecolor backcolor emoticons',
                    style_formats: [
                        {title: 'Header 1', format: 'h1'},
                        {title: 'Header 2', format: 'h2'},
                        {title: 'Header 3', format: 'h3'},
                        {title: 'Header 4', format: 'h4'},
                        {title: 'Header 5', format: 'h5'},
                        {title: 'Header 6', format: 'h6'}
                    ],
                    image_title: true, 
                    // enable automatic uploads of images represented by blob or data URIs
                    automatic_uploads: true,
                    // add custom filepicker only to Image dialog
                    file_picker_types: 'image',
                    // file_picker_callback: function(cb, value, meta) {
                    //     var input = document.createElement('input');
                    //     input.setAttribute('type', 'file');
                    //     input.setAttribute('name', 'editor_image');
                    //     input.setAttribute('accept', 'image/*');

                    //     input.onchange = function() {
                    //         var file = this.files[0];
                    //         var reader = new FileReader();
                          
                    //         reader.onload = function () {
                    //             var id = 'blobid' + (new Date()).getTime();
                    //             var blobCache =  tinymce.activeEditor.editorUpload.blobCache;
                    //             var base64 = reader.result.split(',')[1];
                    //             var blobInfo = blobCache.create(id, file, base64);
                    //             blobCache.add(blobInfo);

                    //             // call the callback and populate the Title field with the file name
                    //             cb(blobInfo.blobUri(), { title: file.name });
                    //         };
                    //         reader.readAsDataURL(file);
                    //     };
                    //     input.click();
                    // },
                });    
            }

            if($("#ar_contents").length > 0){
                tinymce.init({
                    selector: "textarea#ar_contents",
                    theme: "modern",
                    height:200,
                    plugins: [
                        "advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker",
                        "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime nonbreaking",
                        "save table contextmenu directionality emoticons paste textcolor"
                    ],
                    toolbar: 'undo redo | styleselect | bold italic | fontselect | fontsizeselect | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | print preview fullpage | forecolor backcolor emoticons',
                    style_formats: [
                        {title: 'Header 1', format: 'h1'},
                        {title: 'Header 2', format: 'h2'},
                        {title: 'Header 3', format: 'h3'},
                        {title: 'Header 4', format: 'h4'},
                        {title: 'Header 5', format: 'h5'},
                        {title: 'Header 6', format: 'h6'}
                    ],
                    image_title: true, 
                    // enable automatic uploads of images represented by blob or data URIs
                    automatic_uploads: true,
                    // add custom filepicker only to Image dialog
                    file_picker_types: 'image',
                    // file_picker_callback: function(cb, value, meta) {
                    //     var input = document.createElement('input');
                    //     input.setAttribute('type', 'file');
                    //     input.setAttribute('name', 'editor_image');
                    //     input.setAttribute('accept', 'image/*');

                    //     input.onchange = function() {
                    //         var file = this.files[0];
                    //         var reader = new FileReader();
                          
                    //         reader.onload = function () {
                    //             var id = 'blobid' + (new Date()).getTime();
                    //             var blobCache =  tinymce.activeEditor.editorUpload.blobCache;
                    //             var base64 = reader.result.split(',')[1];
                    //             var blobInfo = blobCache.create(id, file, base64);
                    //             blobCache.add(blobInfo);

                    //             // call the callback and populate the Title field with the file name
                    //             cb(blobInfo.blobUri(), { title: file.name });
                    //         };
                    //         reader.readAsDataURL(file);
                    //     };
                    //     input.click();
                    // },
                });    
            }     
        });
        </script>
   </body>
</html>