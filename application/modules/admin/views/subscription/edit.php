<html class="no-js " lang="en">
   <head>
      <?php $data['title'] = "Subscription";  $this->load->view('admin/inc/stylesheet',$data);  ?>
      <link rel="stylesheet" href="<?php echo base_url();?>assets/plugins/magnific-popup/dist/magnific-popup.css" />
   </head>
   <body class="<?php echo THEME_COLOR; ?>">
      <!-- Top Bar -->
      <?php $this->load->view('admin/inc/header'); ?>
      <!-- Left Sidebar -->
      <?php $data['pagename'] = "subscription"; $this->load->view('admin/inc/left-menu',$data); ?>
      <!-- Right Sidebar -->
      <?php $this->load->view('admin/inc/right-bar'); ?>
      <section class="content">
         <div class="block-header">
            <div class="row">
               <div class="col-lg-7 col-md-6 col-sm-12">
                  <h2>Edit Subscription
                  </h2>
               </div>
               <div class="col-lg-5 col-md-6 col-sm-12">
                  <ul class="breadcrumb float-md-right">
                     <li class="breadcrumb-item"><a href="<?php echo site_url();?>admin/dashboard"><i class="zmdi zmdi-home"></i>Dashboard</a></li>
                     <li class="breadcrumb-item active">Edit Subscription</li>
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
                                 <h4> Edit Subscription </h4>
                              </div>
                           
                          
                           <?php echo form_open('admin/subscription/edit/',array('id'=>'edit', 'name'=>'edit', 'class' => 'form-horizontal group-border-dashed', 'method' => 'post', 'enctype'=>'multipart/form-data')); ?>

                           <div class="body">
                              <hr>
                              <div class="row clearfix">
                                <div class="col-md-12">
                                  <div class="form-group form-float">
                                     <div class="form-line focused">
                                     <input type="hidden" name="id" value="<?php echo $result['id'] ?>">
                                        <input type="text" class="form-control" name="name" id="name" required value="<?php echo set_value('name',$result['name']); ?>" >
                                        <label class="form-label">Subscription name</label>
                                        <?php echo form_error('name'); ?>
                                     </div>
                                  </div>
                                </div>
                                <div class="col-md-12">
                                  <div class="form-group form-float">
                                     <div class="form-line focused">
                                        <input type="text" id="price" name="price" class="form-control" required data-parsley-pattern="/^(?:[1-9]\d*|0)?(?:\.\d+)?$/" value="<?php echo set_value('price',$result['price']); ?>" >
                                        <label class="form-label">Price Start</label>
                                        <?php echo form_error('price'); ?>
                                     </div>
                                  </div>
                                </div>

                                <?php if($result['is_free'] != '1'){ ?> 
                                    <div class="col-md-12">
                                       <div class="form-group form-float">
                                          <div class="form-line focused">
                                             <input type="text" id="price_end" name="price_end" class="form-control" required data-parsley-pattern="/^(?:[1-9]\d*|0)?(?:\.\d+)?$/" value="<?php echo set_value('price_end',$result['price_end']); ?>" >
                                             <label class="form-label">Price End</label>
                                             <?php echo form_error('price_end'); ?>
                                          </div>
                                       </div>
                                    </div>
                                <?php } ?>

                                <div class="col-md-12">
                                  <div class="form-group form-float">
                                     <div class="form-line focused">
                                        <input type="text" id="percentage" name="percentage" class="form-control" data-parsley-range="[0, 100]" required value="<?php echo set_value('percentage',$result['percentage']); ?>">
                                        <label class="form-label">Percentage</label>
                                        <?php echo form_error('percentage'); ?>
                                     </div>
                                  </div>
                                </div>

                                <?php if($result['is_free'] == '1'){ ?> 
                                <div class="col-md-12">
                                  <div class="form-group form-float">
                                     <div class="form-line focused">
                                     <input type="text" id="month" name="month" class="form-control"
                                          data-parsley-type="integer"
                                          data-parsley-min="1"
                                          required
                                          value="<?php echo set_value('month',$result['month']); ?>">
                                        <label class="form-label">Days</label>
                                        <?php echo form_error('month'); ?>
                                     </div>
                                  </div>
                                </div>
                                <?php } ?>

                            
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