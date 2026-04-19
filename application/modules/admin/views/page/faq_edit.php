<!-- <1?php  echo "hiiiie"; die; ?> -->
<html class="no-js " lang="en">
   <head>
      <?php $data['title'] = "FAQ";  $this->load->view('admin/inc/stylesheet',$data);  ?>
      <link rel="stylesheet" href="<?php echo base_url();?>assets/plugins/magnific-popup/dist/magnific-popup.css" />
   </head>
   <body class="<?php echo THEME_COLOR; ?>">
      <!-- Top Bar -->
      <?php $this->load->view('admin/inc/header'); ?>
      <!-- Left Sidebar -->
      <?php $data['pagename'] = "page"; $data['subpagename'] = "help_faqs"; $this->load->view('admin/inc/left-menu',$data); ?>
      <!-- Right Sidebar -->
      <?php $this->load->view('admin/inc/right-bar'); ?>
      <section class="content">
         <div class="block-header">
            <div class="row">
               <div class="col-lg-7 col-md-6 col-sm-12">
                  <h2>edit Faq
                  </h2>
               </div>
               <div class="col-lg-5 col-md-6 col-sm-12">
                  <ul class="breadcrumb float-md-right">
                     <li class="breadcrumb-item"><a href="<?php echo site_url();?>admin/dashboard"><i class="zmdi zmdi-home"></i>Dashboard</a></li>
                     <li class="breadcrumb-item active">Edit Faq</li>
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
                           
                              <div class="col-12 m-3 text-left">
                                 <h4> Edit Faq </h4>
                              </div>
                           
                          
                           <?php echo form_open('admin/page/faq_edit/',array('id'=>'edit_faq', 'name'=>'edit_faq', 'class' => 'form-horizontal group-border-dashed', 'method' => 'post', 'enctype'=>'multipart/form-data')); ?>

                           <div class="body">
                              <hr>
                              <div class="row clearfix">
                                <div class="col-md-12">
                                  <div class="form-group form-float">
                                     <div class="form-line focused">
                                       <input type="hidden" name="id" value="<?php echo $result['id'] ?>">
                                        <input type="text" class="form-control" name="question" id="question" required value="<?php echo set_value('question',$result['question']); ?>" >
                                        <label class="form-label">Question</label>
                                        <?php echo form_error('question'); ?>
                                     </div>
                                  </div>
                                </div>
                                <div class="col-md-12">
                                  <div class="form-group form-float">
                                     <div class="form-line focused">
                                        <textarea id="answer" name="answer" class="form-control" required ><?php echo set_value('answer',$result['answer']); ?></textarea>
                                        <label class="form-label">Answer</label>
                                        <?php echo form_error('answer'); ?>
                                     </div>
                                  </div>
                                </div>

                            
                                <div class="col-md-6 offset-md-3">
                                  <div class="form-group">
                                    <button type="submit" class="btn g-bg-blue waves-effect btn-file m-t-20">Edit</button>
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