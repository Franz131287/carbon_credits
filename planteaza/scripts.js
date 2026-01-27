

function make_cities(val){
    string="";

    $.ajax({
        url: "libs/ajax/ajax.php?make_cities="+val,
        type: 'POST',
        data: string,
        success:function(data){
            $('select[name="localitate"]').html(data);
        }
    });
}

function openModal(id)
{
    //inscriere
    $('#inscriere').modal('show');
    $('#santiere option[value="' + id + '"]').prop('selected', true);
}

function showHarta()
{
    document.getElementById('fixedMapCont').style = "";
   
}

function showHarta1()
{
    document.getElementById('fixedMapCont1').style = "";
   
}

function arbori()
{
    //inscriere
    $('#utilizator').modal('show');
     google.maps.event.trigger(map, "resize");
        map.setCenter(48.222742, 16.342201);
   
}

function sendForm(el){


//    var form = $('#formLocation');
    //var actionUrl = form.attr('action');
    el.preventDefault();
    $.ajax({
        type: "POST",
        crossDomain: true,
        url: 'https://crm.cri.org.ro/api/add.php',
        data: el.serialize(), // serializes the form's elements.
        success: function(data)
        {
          alert(data); // show response from the php script.
      }
  });
}

function AddMagazin()
{
    alert('ok');
}

function next()
{

    var el = $("#pop_img").attr("data-id");
 

        el = parseInt(el)+1;
          
        var expr = "img/" + el + ".jpg"; 
         $('#imagem').modal('show');
      
        //alert($(el).attr("data-src"));
        $("#pop_img").attr('src', expr);

        $("#pop_img").attr("data-id", el);
 
}

function previous()
{
    var el = $("#pop_img").attr("data-id");
 

        el = parseInt(el)-1;
             
        var expr = "img/" + el + ".jpg"; 
         $('#imagem').modal('show');
        
        //alert($(el).attr("data-src"));
        $("#pop_img").attr('src', expr);

        $("#pop_img").attr("data-id", el);
}

function openModalImage(el, id)
{
    //alert('ok');
    //el = this;
        $('#imagem').modal('show');
    //alert($(el).attr("data-src"));
   
    $("#pop_img").attr("src", $(el).attr("data-src"));
   
     $("#pop_img").attr("data-id", id);
}
$(document).ready(function() {
  $("#inscriere_voluntar").click(function(e) {
    e.preventDefault();
  var $form = $('#voluntar_add')[0];
    if ($form.checkValidity()) {
    console.log('valid');
    $("#inscriere_voluntar").html("Solicitare in curs");
    $('#inscriere_voluntar').attr('disabled', 'disabled');
  } 
  
  else {
    console.log('not valid');
    alert('Toate campurile sunt obligatorii');
    return false;
  }
   $.ajax({
      type: "POST",
      url: "https://crm.cri.org.ro/api/add.php",
      data: $('#voluntar_add').serialize(),
      success: function(result) {
         $('#inscriere').modal('hide');
        $('#thankyou').modal('show');
    },
    error: function(result) {
        alert('error');
    }
});
});

  $("#magazin").click(function(e) {
    e.preventDefault();
   var boxes = $('input[name=checkbox]:checked');
   if(!boxes.length){
    alert('Date obligatorii necompletate');
    return false;
   }
    $.ajax({
      type: "POST",
      url: "libs/ajax/ajax.php",
      data: $('#magazin_online').serialize(),
      success: function(result) {
        //     $('#magazin-alert').css("display", "");
        // $('#magazin').prop('disabled', true);
        // $('#magazin').css('background', 'grey');
        $('#inscriere2').modal('hide');
        $('#thankyou').modal('show');
    },
    error: function(result) {
        alert('error');
    }
});
});

    $("#pachete_btn").click(function(e) {
    e.preventDefault();
   // alert('ok');
   var boxes = $('input[name=checkbox]:checked');
   if(!boxes.length){
    alert('Date obligatorii necompletate');
    return false;
   }
    $.ajax({
      type: "POST",
      url: "libs/ajax/ajax.php",
      data: $('#pachete_frm').serialize(),
      success: function(result) {
        $('#pachete').modal('hide');
        $('#thankyou').modal('show');
    },
    error: function(result) {
        alert('error');
    }
});
});

        $("#50_send").click(function(e) {
    e.preventDefault();
    var boxes = $('input[name=checkbox]:checked');
   // if(boxes.length < 3){
   //  alert('Date obligatorii necompletate');
   //  return false;
   // }
    $.ajax({
      type: "POST",
      url: "libs/ajax/ajax.php",
      data: $('#50_arbori').serialize(),
      success: function(result) {
            $('#utilizator').modal('hide');
        $('#thankyou').modal('show');
    },
    error: function(result) {
        alert('error');
    }
});
});

                $("#50_edit").click(function(e) {
    e.preventDefault();
    if($('#check1').is(":checked") && $('#check2').is(":checked") && $('#check3').is(":checked")){


   console.log($('#edit_25_form').serialize());
    $.ajax({
      type: "POST",
      url: "libs/ajax/ajax.php",
      data: $('#edit_25_form').serialize(),
      success: function(result) {
            $('#utilizator').modal('hide');
        $('#thankyou_edit').modal('show');
    },
    error: function(result) {
        alert('error');
    }
});
}
else{
    alert('Nu ai acceptat toate conditiile!');
}
});

$("#50_imagini").click(function(e) {
    e.preventDefault();
  


   
//     $.ajax({
//       type: "POST",
//       url: "libs/ajax/ajax.php",
//       data: $('#imagini_25_form').serialize(),
//       success: function(result) {
//             $('#utilizator').modal('hide');
//         $('#thankyou_edit').modal('show');
//     },
//     error: function(result) {
//         alert('error');
//     }
// });
    var form = $('#imagini_25_form')[0];
        var formData = new FormData(form);
    e.preventDefault();
    var boxes = $('input[name=checkbox]:checked');
   // if(boxes.length < 3){
   //  alert('Date obligatorii necompletate');
   //  return false;
   // }
    $.ajax({
      type: "POST",
      url: "libs/ajax/ajax.php",
      data: formData,
      processData: false,
        contentType: false,
      success: function(result) {
         $('#imagini_25').modal('hide');
        $('#thankyou_edit').modal('show');
    },
    error: function(result) {
        alert('error');
    }
});


});                




                           $("#1000_edit").click(function(e) {
    e.preventDefault();
    var boxes = $('input[name=checkbox]:checked');
   // if(boxes.length < 3){
   //  alert('Date obligatorii necompletate');
   //  return false;
   // }
   console.log($('#edit_1000_form').serialize());
    $.ajax({
      type: "POST",
      url: "libs/ajax/ajax.php",
      data: $('#edit_1000_form').serialize(),
      success: function(result) {
            $('#utilizator').modal('hide');
        $('#thankyou').modal('show');
    },
    error: function(result) {
        alert('error');
    }
});
});



     $("#1000_send").click(function(e) {
    var form = $('#1000_arbori')[0];
        var formData = new FormData(form);
    e.preventDefault();
    var boxes = $('input[name=checkbox]:checked');
   // if(boxes.length < 3){
   //  alert('Date obligatorii necompletate');
   //  return false;
   // }
    $.ajax({
      type: "POST",
      url: "libs/ajax/ajax.php",
      data: formData,
      processData: false,
        contentType: false,
      success: function(result) {
         $('#puieti').modal('hide');
        $('#thankyou').modal('show');
    },
    error: function(result) {
        alert('error');
    }
});
});

             $("#modalImage").click(function(e) {
    e.preventDefault();
    $('#imagem').modal('show');
    
});
});
function formcheck(formID) {
  var fields = $('.ss-item-required').find('select, textarea, input').serializeArray();

  $.each(fields, function (i, field) {
    if (!field.value) alert(field.name + ' is required');
  });
  console.log(fields);
}

