<!--Left Sidebar Header -->
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Jewellery CMS">
    <meta name="author" content="Jewellery">
    <title><?php  echo $this->site_name; ?></title>

    <link href="<?php echo base_url(); ?>admin_assets/plugins/bootstrap-table/dist/bootstrap-table.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="<?php echo base_url(); ?>admin_assets/plugins/magnific-popup/dist/magnific-popup.css" />
    <link href="<?php echo base_url();?>admin_assets/plugins/bootstrap-table/dist/bootstrap-table.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url();?>admin_assets/plugins/select2/select2.css" rel="stylesheet"/>
    <?php $this->load->view('admin/inc/stylesheet'); ?>
     <style>
        #imagePreview {

            background: repeat scroll 0 0 #ddd;
            height: 150px;width: 150px;
            background-position: center center;
            background-size: cover;
            -webkit-box-shadow: 0 0 1px 1px rgba(0, 0, 0, .3);
            display: inline-block;
            padding: 4px;
            transition: all 0.2s ease-in-out 0s;
        }
    </style>
</head>
<div id="wrapper">
        <?php $this->load->view('admin/inc/header'); ?>
        <?php $data['pagename'] = "admin";
        $data['subpagename'] = "";
        $this->load->view('admin/inc/left-menu', $data); ?>
        <div class="content-page">
  <!-- Start content -->
  <div class="content">
    <div class="container">
            <!-- Page-Title -->
            <div class="row">
                <div class="col-sm-12">
                    <h4 class="page-title">ADD ADMIN</h4>
                    <ol class="breadcrumb">
                        <li><a href="<?php echo site_url('admin/dashboard');?>">Dashboard</a></li>
                        <li><a href="<?php echo site_url('admin/admin/listing/');?>">Admin List</a></li>
                        <li class="active">Add Admin</li>
                    </ol>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6">
                   <?php if($this->session->flashdata('error_msg')){
                        echo '<div class="alert alert-danger">'.$this->session->flashdata('error_msg').'</div>'; 
                    } ?>
                    <?php if(isset($error_msg) && $error_msg != ''){
                        echo '<div class="alert alert-danger">'.$error_msg.'</div>'; 
                    } ?>
                    <?php if($this->session->flashdata('succ_msg')){
                        echo '<div class="alert alert-success">'.$this->session->flashdata('succ_msg').'</div>'; 

                    } ?>
                    <div class="card-box">
                        <div class="row">
                            <div class="col-lg-12">
                                <?php echo form_open('admin/admin/add/',array('id'=>'add_admin', 'name'=>'add_admin', 'class' => 'form-horizontal group-border-dashed', 'method' => 'post', 'enctype'=>'multipart/form-data','onsubmit'=>'return submitForm();')); 
                                ?>  
                                <div class="form-group m-b-20">
                                    <div class="col-sm-offset-5 col-sm-12 m-b-20">
                                        <img id="imagePreview" class="img-responsive img-thumbnail" />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group">
                                        <label class="col-sm-3">Name <span class="text-danger">*</span></label>
                                        <div class="col-sm-9">
                                        <input type="hidden" value="<?php echo set_value('id',$result['id']); ?>" name="id" id="id">
                                            <input type="text" class="form-control" data-parsley-pattern="^[a-zA-z\s]+$" placeholder="Please enter name" name="name" id="name" required data-parsley-required-message="Please enter name" value="<?php echo set_value('name',$result['name']); ?>"  >
                                            <?php echo form_error('name'); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group">
                                        <label class="col-sm-3">Email <span class="text-danger">*</span> </label>
                                        <div class="col-sm-9">
                                            <input type="email" class="form-control" required="" placeholder="Please enter email" name="email" id="email" value="<?php echo set_value('email',$result['email']); ?>"  >
                                            <?php echo form_error('email'); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group m-b-20">
                                        <label class="col-sm-3">Mobile Number <span class="text-danger">*</span></label>
                                        <div class="col-sm-3">
                                            <select class="form-control" id="country_code" name="country_code" required>
                                                <option value="">Select country code</option>
                                                <?php 
                                                $country_list = $this->common->get_countrylist();
                                                foreach($country_list as $countrykey => $countryvalue) { ?>
                                                  <option value="<?php echo $countryvalue['code']; ?>" <?php if(!empty($result['country_code']) && $result['country_code'] == $countryvalue['code']) echo 'selected'; ?> data-id = "<?php  echo $countryvalue['code']; ?>"><?php echo $countryvalue['code']." ( ".$countryvalue['name']." )";?></option>
                                                <?php }?>
                                            </select>
                                        </div>
                                        <div class="col-sm-6">
                                            <input type="text" class="form-control" required="" placeholder="Please enter mobile number"  name="mobile" id="mobile" value="<?php echo set_value('mobile',$result['mobile']); ?>" maxlength="11" minlength = "8" data-parsley-type="number" >
                                            <?php echo form_error('mobile'); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group m-b-20">
                                        <label class="col-sm-3">Password <span class="text-danger">*</span> </label>
                                        <div class="col-sm-9">
                                            <input type="password" name="password" required="" id="password" class="form-control" placeholder="Enter Password "  minlength="6" data-parsley-minlength="6" data-parsley-minlength-message="Password must be 6 characters long" >
                                            <?php echo form_error('password'); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group m-b-20">
                                        <label class="col-sm-3">Profile Image <span class="text-danger">*</span> </label>
                                         <div class="col-sm-9">
                                            <input type="file" class="filestyle" required="" id="profile_image" name="profile_image" data-parsley-pattern="[^.]+(.png|.jpg|.jpeg)$" data-parsley-pattern-message="Please upload image with valid extension" data-parsley-trigger="change" >
                                            <?php echo form_error('profile_image'); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <hr />
                                        <div class="text-center p-20">
                                           <button class="btn w-sm btn-app waves-effect waves-light" name="add_admin" type="submit" value="submit">Update</button>
                                           <a href="<?php echo site_url();?>admin/dashboard" class="btn w-sm btn-inverse waves-effect">Cancel</a>
                                        </div>
                                    </div>
                                </div>
                                <?php echo form_close(); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php   $this->load->view('admin/inc/footer');  ?>
   </div>
   <?php   $this->load->view('admin/inc/right-bar.php');    ?>
</div>
<?php   $this->load->view('admin/inc/scripts.php');?>

<script src="<?php echo base_url(); ?>assets/plugins/bootstrap-filestyle/src/bootstrap-filestyle.min.js" type="text/javascript"></script>
<script>
    $(document).ready(function(e) {
        $("#imagePreview").css("background-image", "url('<?php echo $result['profile_image']; ?>')");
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
    //validate form
    function submitForm(){
        if($("#add_admin").parsley().isValid() == true)
          $("#loader_container").css("display", "block"); 
        else
          return false;
    }
</script>
<script type="text/javascript"> $("#country_code").select2();</script>
</body>
</html>