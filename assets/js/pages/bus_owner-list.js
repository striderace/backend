
/*
** Data tables
*/
var table = $('#bus_owner_table');
$(document).ready(function() {
    //datatables
    table.bootstrapTable({ 
        "processing": true, //Feature control the processing indicator.
        "serverSide": true, //Feature control DataTables' server-side processing mode.
    });
});

/*
** Load the magnafic popup
*/
$('#bus_owner_table').on('load-success.bs.table', function (data) {
    $('.image-popup').magnificPopup({
      type: 'image',
      closeOnContentClick: true,
      mainClass: 'mfp-fade',
      gallery: {
        enabled: false,
        navigateByImgClick: true,
        preload: [0,1] // Will preload 0 - before current, and 1 after the current image
      }
    });
});

/*
** Function for change the customer status
*/
function change_state(id,status) 
{
  swal({   
      title: "Are you sure?",   
      text: "You want to change status!",   
      type: "warning",   
      showCancelButton: true,   
      confirmButtonColor: "#52B7E0",   
      confirmButtonText: "Confirm",   
      closeOnConfirm: true,
      closeOnCancel: true
  }, function (isConfirm) {
    if (isConfirm) {
      $.ajax({
          url:  SITE_URL+"admin/bus_owner/bus_owner_state/"+id+"/"+status,
          type: "GET",
          success: function(data)
          {
            $('#bus_owner_table').bootstrapTable('refresh');
          },
            error: function(jqXHR, textStatus, errorThrown){                
          },
            complete: function(){
          }
      }); // END OF AJAX CALL
    }
  });
}

/*
** Function for remove customer details
*/
function remove(id) 
{
    swal({   
        title: "Remove customer",   
        text: "Are you sure you want to delete customer?",   
        type: "error",   
        showCancelButton: true, 
        confirmButtonColor: "#ff7736",   
        confirmButtonText: "Confirm",   
        closeOnConfirm: false 
    },function (isConfirm) {
        if(isConfirm){
          $.ajax({
              url:  SITE_URL+"admin/customer/remove/"+id,
              type: "GET",
              success: function(data)
              {
                  
                var url = SITE_URL+'admin/customer/listing/';
                window.location.href = url;
                
              },
                  error: function(jqXHR, textStatus, errorThrown){                
              },
                  complete: function(){
              }
          }); // END OF AJAX CALL
        }
    });
}

/*
** Function for export the data
*/
function export_data() 
{   
    var params = {};
    
    $('.search').find('input').each(function(){
        params['search'] = $(this).val();
    });
    $.ajax({
        url:  SITE_URL+"admin/bus_owner/set_session/",
        type: "POST",
        data:params,
        success: function()
        {
            window.location.href = SITE_URL+'admin/bus_owner/export';
        },
            error: function(jqXHR, textStatus, errorThrown){                
        },
            complete: function(){
        }
    }); 
}

/*
** Function for send the query params
*/
function queryParams(params)
{
    $('#toolbar').find('input[name]').each(function(){
        params[$(this).attr('name')] = $(this).val();
    });
    $('#toolbar').find('select[name]').each(function(){
     params[$(this).attr('name')] = $(this).val();
   });
    return params;
}

/*
** Refresh tabel on change fileter
*/
$('#filter_status').change(function(){
  $('#bus_owner_table').bootstrapTable('refresh');
});
$('#filter_login').change(function(){
  $('#bus_owner_table').bootstrapTable('refresh');
});

/*
** Function for reset the filter
*/
$("#reset").click(function(){
    $('#filter_status').val("").change();
    $('#filter_login').val("").change();
    $('#bus_owner_table').bootstrapTable('refresh');
});
