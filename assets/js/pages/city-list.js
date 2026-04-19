
/*
** Data tables
*/
var table = $('#city_table');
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
$('#city_table').on('load-success.bs.table', function (data) {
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
** Function for change the city status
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
          url:  SITE_URL+"admin/city/city_state/"+id+"/"+status,
          type: "GET",
          success: function(data)
          {
            $('#city_table').bootstrapTable('refresh');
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
** Function for remove city details
*/
function remove(id) 
{
    swal({   
        title: "Remove city",   
        text: "Are you sure you want to delete city?",   
        type: "error",   
        showCancelButton: true, 
        confirmButtonColor: "#ff7736",   
        confirmButtonText: "Confirm",   
        closeOnConfirm: false 
    },function (isConfirm) {
        if(isConfirm){
          $.ajax({
              url:  SITE_URL+"admin/city/remove/"+id,
              type: "GET",
              success: function(data)
              {
                var url = SITE_URL+'admin/city/listing/';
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
  window.location.href = SITE_URL+'admin/city/export';
}

var placeSearch, autocomplete;  
var componentForm = {
  locality: 'long_name',

};


function initAutocomplete() {
  // Create the autocomplete object, restricting the search to geographical
  // location types.
  autocomplete = new google.maps.places.Autocomplete(
      /** @type {!HTMLInputElement} */
      (document.getElementById('autocomplete')),
      {types: ['geocode']});

  // When the user selects an address from the dropdown, populate the address
  // fields in the form.
  autocomplete.addListener('place_changed', fillInAddress);
}

function fillInAddress() {
  // Get the place details from the autocomplete object.
  var place = autocomplete.getPlace();

  for (var component in componentForm) {
    document.getElementById(component).value = '';
    document.getElementById(component).disabled = false;
  }

  // Get each component of the address from the place details
  // and fill the corresponding field on the form.
  for (var i = 0; i < place.address_components.length; i++) {
    var addressType = place.address_components[i].types[0];
    if (componentForm[addressType]) {
      var val = place.address_components[i][componentForm[addressType]];
      document.getElementById(addressType).value = val;
    }
  }
}




