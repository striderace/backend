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
                    <?php if ($this->session->flashdata('error_msg')) {
                    echo '<div class="alert alert-danger">'.$this->session->flashdata('error_msg').'</div>';
                    } ?>
                    <?php if (isset($error_msg) && $error_msg != '') {
                        echo '<div class="alert alert-danger">'.$error_msg.'</div>';
                    } ?>
                    <?php if ($this->session->flashdata('succ_msg')) {
                        echo '<div class="alert alert-success">'.$this->session->flashdata('succ_msg').'</div>';
                    } ?>
                    <h4 class="page-title">ADD ADMIN</h4>
                    <ol class="breadcrumb">
                        <li><a href="<?php echo site_url('admin/dashboard');?>">Dashboard</a></li>
                        <li><a href="<?php echo site_url('admin/admin/listing/');?>">Admin List</a></li>
                        <li class="active">Edit Permission</li>
                    </ol>
                </div>
            </div>
            <div class="col-lg-12 col-md-12">
                <div class="card-box">
                    <h3 class="m-t-0 page-header text-center"><b>Update Permission Menu</b></h3>
                    <div class="row">
                        <div class="col-md-12">
                            <?php echo form_open('admin/admin/update_permission',array('id'=>'edit_permission', 'name'=>'edit_permission', 'class' => 'form-horizontal group-border-dashed', 'method' => 'post', 'enctype'=>'multipart/form-data')); ?>

                                <input name="id" type="hidden" value="<?php echo $result['id']; ?>" />

                                <div class="form-group" style="height: 450px;width: 100%;overflow-y: scroll;">
                                    <label class="col-md-1">Menus</label>
                                    <div class="perm-groups-wrapper margin-top15 col-md-10">
                                        <?php
                                        foreach($menus as $record){
                                        $menu_id=$record['id'];
                                        if(in_array($menu_id,$admin_menus)){
                                            $checked="checked='checked'";
                                        }else{
                                            $checked='';
                                        }
                                        $admin_menu_parent_id=$record['menu_parent_id'];
                                        ?>
                                       <div class="col-md-3">
                                            <div class="perm-group block-one">
                                                 <ul id="treeList<?php echo $menu_id;?>" class="chkall">
                                                    <li class='test checkbox checkbox-primary widget-inline-box'>
                                                        <input type="checkbox" name="menu_id[]" value="<?php echo $menu_id;?>"  class="adm_menu parentchk" menu_id="<?php echo $menu_id;?>" id='<?php echo $menu_id;?>' <?php echo $checked;?> style="margin-bottom:-25px;margin-top:10px;">

                                                        <label class="width100 hoveradd adm_menu" for="<?php echo $menu_id;?>">
                                                            <span class="page-row tier1 text-pink">
                                                                <span class="bold"><?php echo $record['menu_page_title'];?></span>
                                                             </span>
                                                        </label>
                                                        <?php 
                                                        $data='';
                                                        $data.= $this->common->getChildMenu($menu_id,$admin_menus,1,'');
                                                        echo $data;
                                                        ?> 
                                                    </li>
                                                </ul>                  
                                            </div>
                                       </div>
                                        <?php } ?>
                                    </div>
                                </div>
                                <div class="form-group m-b-0">
                                    <div class="col-sm-offset-5 col-sm-6">
                                        <button name="edit_permission" class="btn btn-default waves-effect waves-light" type="submit" value="update">Update</button>
                                        <a onclick="history.go(-1)" class="btn btn-primary waves-effect waves-light m-l-5">Back</a>
                                    </div>
                                </div>
                            <?php echo form_close(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> 
    <?php   $this->load->view('admin/inc/footer');  ?>
   </div>
   <?php   $this->load->view('admin/inc/right-bar.php');    ?>
</div>
<?php   $this->load->view('admin/inc/scripts.php');    ?>

<script type="text/javascript">
    $(document).on('click', '.setchk' ,function() {
        var id=$(this).attr('mid'); 
        var check=$(this).attr('check'); 
        var $this=$(this).parentsUntil('.chkall').siblings('.chkall :checkbox');
        if(check==0){
            $("#"+id).prop('checked', true);
            $this.siblings('ul').find(':checkbox').prop('checked', true);
        }else{
            $("#"+id).prop('checked', false);
            $this.siblings('ul').find(':checkbox').prop('checked', false);
        }
        if ($this.siblings('ul').find(':checkbox').prop("checked")) {
           $(this).attr('check','1');
        }else{
            $(this).attr('check','0');
        }
    });
    $(document).on('change', '.chkall :checkbox' ,function() {
        var id=$(this).attr('id');
        $(this).siblings('ul').find(':checkbox').prop('checked', this.checked);
        if (this.checked) {
            $(this).parentsUntil('#'+id, 'ul').siblings(':checkbox').prop('checked', true);
        } else {
            $(this).parentsUntil('#'+id, 'ul').each(function(){
                var $this = $(this);
                var childSelected = $this.find(':checkbox:checked').length;
                if (!childSelected) {
                    $this.prev(':checkbox').prop('checked', false);
                }
            });
        }
    });

    $(document).ready(function(){
        "use strict";
        function setEqualHeight(){
            var blockOne = 0;
            $(".block-one").each(function(){
                if ($(this).height() > blockOne) { blockOne = $(this).height(); }
            });
            $(".block-one").height(blockOne);

            var blockTwo = 0;
            $(".block-two").each(function(){
                if ($(this).height() > blockTwo) { blockTwo = $(this).height(); }
            });
            $(".block-two").height(blockTwo);

            var blockThree = 0;
            $(".block-three").each(function(){
                if ($(this).height() > blockThree) { blockThree = $(this).height(); }
            });
            $(".block-three").height(blockThree);

            var blockFour = 0;
            $(".block-four").each(function(){
                if ($(this).height() > blockFour) { blockFour = $(this).height(); }
            });
            $(".block-four").height(blockFour);

        }
        //setEqualHeight();
        setTimeout(function(){ setEqualHeight(); }, 1500);
    });
</script>