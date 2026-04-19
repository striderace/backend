

<script src="<?php echo base_url();?>assets/bundles/libscripts.bundle.js"></script> <!-- Lib Scripts Plugin Js --> 
<script src="<?php echo base_url();?>assets/bundles/vendorscripts.bundle.js"></script> <!-- Lib Scripts Plugin Js --> 
<script src="<?php echo base_url();?>assets/bundles/mainscripts.bundle.js"></script>

<script src="<?php echo base_url();?>assets/plugins/sweetalert/sweetalert.min.js"></script> <!-- SweetAlert Plugin Js --> 
<script src="<?php echo base_url();?>assets/plugins/parsley/parsley.min.js"></script><!-- Parsley Js -->
<script src="<?php echo base_url();?>assets/plugins/select2/dist/js/select2.min.js" type="text/javascript"></script>
<script src="<?php echo base_url();?>assets/js/jquery.datetimepicker.js" type="text/javascript"></script>
<script type="text/javascript">$('form').parsley();</script>
<script type="text/javascript">
    function check_logout() 
    {
        swal({   
            title: "Are you sure",   
            text: "you want to logout ?",   
            type: "warning",   
            showCancelButton: true,   
            confirmButtonColor: "#2e93d9",
            confirmButtonText: "YES",  
            cancelButtonText: "NO",
            closeOnConfirm: false
        }, function () {

            var url = '<?php echo site_url();?>admin/login/logout';
            window.location.href = url;
        });
    }

    function isNumber(evt) 
    {
      evt = (evt) ? evt : window.event;
      var charCode = (evt.which) ? evt.which : evt.keyCode;
      if (charCode > 31 && (charCode < 48 || charCode > 57 )) {
          return false;
      }
      return true;
  }
</script>
<?php if($this->session->tempdata('succ_msg1')){ ?>
    <script type="text/javascript">swal({   
        title: "",   
        text: "<?php echo trim($this->session->tempdata('succ_msg1')); ?>",   
        type: "success",
        html: true
    });
</script>
<?php } $this->session->unset_tempdata('succ_msg1'); ?>
<?php 
if($this->session->flashdata('success_msg')){ ?>
    <script type="text/javascript">swal({   
        title: "",   
        text: "<?php echo trim($this->session->flashdata('success_msg')); ?>",   
        type: "success",
        html: true
    });
</script>
<?php   unset($_SESSION['success_msg']); } ?>
<?php if($this->session->flashdata('error_msg')){ ?>
    <script type="text/javascript">swal({
        title: '',
        text: '<?php echo trim($this->session->flashdata('error_msg')); ?>',
        type: "error",
        html: true
    })
</script>
<?php unset($_SESSION['error_msg']); } ?>
<?php if($this->session->tempdata('err_msg1')){ ?>
    <script type="text/javascript">swal({   
        title: "",   
        text: "<?php echo trim($this->session->tempdata('err_msg1')); ?>",   
        type: "error",
        html: true
    });
</script>
<?php $this->session->unset_tempdata('err_msg1'); } ?>
<script type="text/javascript">
          /*Reset the count value on dashboard*/
  resetSidebarCounts();
          //For counter animation
  function CounterAnimation(counterid, x) {
    $('#'+counterid).addClass(x + ' animated').one('webkitAnimationEnd mozAnimationEnd MSAnimationEnd oanimationend animationend', function(){
      $(this).removeClass(x + ' animated');
  });
};
          //Set sidebar counts
function resetSidebarCounts()
{   
  var url = '<?php echo site_url();?>admin/dashboard/getDashboardCounts';
  $.ajax({
    type: "GET",
    url: url,
    success:function(results)
    {   
        counts = JSON.parse(results);
                    /*Set Sidebar counts*/
        $('#user_counts').html(counts['user']);
        // $('#notification_counts').html(counts['notification']);
    }
});
}
          /*Reset the count value on sidebar*/
setInterval(function () {
            //Reset sidebar counts
    resetSidebarCounts();
}, 15000);
</script>

<!-- select-currency -->
<script>
    function select_currency(curr){

        $.ajax({
            url: "<?php echo site_url(); ?>" + "admin/earning/set_earning",
            type: "POST",
            data: {
              temp: curr
          },
          success: function(data) {
            // table.ajax.reload();
            // $('#show_earn').load(' #show_earn');
            location.reload();
        },
        error: function(jqXHR, textStatus, errorThrown) {},
        complete: function() {}
    });
    }
</script>