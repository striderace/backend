
/*
** Data tables
*/
var table = $('#country_table');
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
$('#country_table').on('load-success.bs.table', function (data) {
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
** Function for change the country status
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
          url:  SITE_URL+"admin/country/country_state/"+id+"/"+status,
          type: "GET",
          success: function(data)
          {
            $('#country_table').bootstrapTable('refresh');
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
** Function for remove country details
*/
function remove(id) 
{
    swal({   
        title: "Remove country",   
        text: "Are you sure you want to delete country?",   
        type: "error",   
        showCancelButton: true, 
        confirmButtonColor: "#ff7736",   
        confirmButtonText: "Confirm",   
        closeOnConfirm: false 
    },function (isConfirm) {
        if(isConfirm){
          $.ajax({
              url:  SITE_URL+"admin/country/remove/"+id,
              type: "GET",
              success: function(data)
              {
                  
                var url = SITE_URL+'admin/country/listing/';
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
  window.location.href = SITE_URL+'admin/country/export';
}

