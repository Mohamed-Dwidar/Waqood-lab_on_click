 
$(document).ready(function(){
  
         //service container
         $('.service-container .customer-drop .group-rest .select-options li:last-child').click(function(){
          $('.new-field').toggleClass('hide');
     });
     
     $('.service-container .customer-drop .group-mat .select-options li:last-child').click(function(){
      $('.new-field-2').toggleClass('hide');
     });

    // drag orders 
    $('#sortable-div .sortable-list').sortable({
      connectWith: '#sortable-div .sortable-list',
       placeholder: 'placeholder',
      });





//tooltip
$('a[data-toggle=tooltip]').tooltip();





//show map 
$('.change-loc').click(function(){
$(this).hide();
$('.uncheck-add-delivery').removeClass("hide");
$('.check-add-delivery').hide();
$('.block-map').removeClass("hide");
});


//show chat
$('.view-chat').click(function(){
$('.modal-chat').toggleClass("hide").toggleClass("animated").toggleClass("zoomIn");
});
$('.modal-chat .close').click(function(){
$('.modal-chat').toggleClass("hide");
});
$('.change-status').click(function(){
$('.modal-change-status').toggleClass("hide").toggleClass("animated").toggleClass("zoomIn");
});
//to close move in order info
$('#order-info .modal-dialog .modal-header .close').click(function(){
if ($('.modal-change-status').is(':visible') ) {
    $('.modal-change-status').toggleClass("hide");
}
});
//to close main popup of sort dentist to show another popup for result dentists
$('.show-result-dentist').click(function(){
$('#sort-destist').modal('hide');
});

$('.show-result-services').click(function(){
$('#sort-by').modal('hide');
$('#sort-service').modal('hide');
});


$('.show-result-tech').click(function(){
$('#sort-tech').modal('hide');
});




  // if no Webkit browser
  (function(){
    let isChrome = /Chrome/.test(navigator.userAgent) && /Google Inc/.test(navigator.vendor);
    let isSafari = /Safari/.test(navigator.userAgent) && /Apple Computer/.test(navigator.vendor);
    let scrollbarDiv = document.querySelector('.scrollbar');
      if (!isChrome && !isSafari) {
        scrollbarDiv.innerHTML = 'You need Webkit browser to run this code';
      }
  })();
  

});




    
$("#tab1_content").hide();
$("#tab2_content").hide();
$("#tab3_content").hide();
$("#tab4_content").hide();
$("#tab5_content").hide();

$("#tab1").click(function() {
  $("#tab1_content").show();
  $("#tab1").addClass("active");
  $("#tab2").removeClass("active");
  $("#tab3").removeClass("active");
  $("#tab4").removeClass("active");
  $("#tab5").removeClass("active");
  $("#tab2_content").hide();
  $("#tab3_content").hide();
  $("#tab4_content").hide();
  $("#tab5_content").hide();
});

$("#tab2").click(function() {
  $("#tab2_content").show();
  $("#tab2").addClass("active");
  $("#tab1").removeClass("active");
  $("#tab3").removeClass("active");
  $("#tab4").removeClass("active");
  $("#tab5").removeClass("active");
  $("#tab1_content").hide();
  $("#tab3_content").hide();
  $("#tab4_content").hide();
  $("#tab5_content").hide();
});

$("#tab3").click(function() {
  $("#tab3_content").show();
  $("#tab3").addClass("active");
  $("#tab1").removeClass("active");
  $("#tab2").removeClass("active");
  $("#tab4").removeClass("active");
  $("#tab5").removeClass("active");
  $("#tab1_content").hide();
  $("#tab2_content").hide();
  $("#tab4_content").hide();
  $("#tab5_content").hide();
});

$("#tab4").click(function() {
  $("#tab4_content").show();
  $("#tab4").addClass("active");
  $("#tab1").removeClass("active");
  $("#tab2").removeClass("active");
  $("#tab3").removeClass("active");
  $("#tab5").removeClass("active");
  $("#tab1_content").hide();
  $("#tab2_content").hide();
  $("#tab3_content").hide();
  $("#tab5_content").hide();
});


$("#tab5").click(function() {
    $("#tab5_content").show();
    $("#tab5").addClass("active");
    $("#tab1").removeClass("active");
    $("#tab2").removeClass("active");
    $("#tab3").removeClass("active");
    $("#tab4").removeClass("active");
    $("#tab1_content").hide();
    $("#tab2_content").hide();
    $("#tab3_content").hide();
    $("#tab4_content").hide();
  });

  

//show card add admin and promo
$('.icon-add-admin').click(function(){
  $('.card-show').addClass("hide");
  $('.card-add-admin').removeClass("hide");
});
$('.btn-add-tech').click(function(){
  $('.card-add-admin').addClass("hide");
  $('.card-show').removeClass("hide");
});

$('.icon-add-promo').click(function(){
  $('.card-show-promo').addClass("hide");
  $('.card-add-promo').removeClass("hide");
});
$('.btn-add-tech').click(function(){
  $('.card-add-promo').addClass("hide");
  $('.card-show-promo').removeClass("hide");
});


$('.icon-add-service').click(function(){
  $('.card-show-service').addClass("hide");
  $('.card-add-service').removeClass("hide");
});
$('.btn-add-tech').click(function(){
  $('.card-add-service').addClass("hide");
  $('.card-show-service').removeClass("hide");
});

//show change password and phone

// $('.edit-phone').click(function(){
// $('.change-old-phone').removeClass("hide");
// });
$('.edit-pass').click(function(){
$('.change-old-pass').removeClass("hide");
$('.old-pass').toggleClass("hide");
});

$('.edit-email').click(function(){
$('.change-old-email').removeClass("hide");
$('.old-email').toggleClass("hide");
});



//cancel btn

  $('.btn-cancel-email').click(function(){
  $('.change-old-email').addClass("hide");
  $('.old-email').toggleClass("hide");
  });
  $('.btn-cancel-pass').click(function(){
    $('.change-old-pass').addClass("hide");
    $('.old-pass').toggleClass("hide");
    });
    
    // $('.btn-cancel-phone').click(function(){
    // $('.change-old-phone').addClass("hide");
    // });
  

//show lab content
$('.add-new-lab').click(function(){
  // $('.content-lab').toggleClass('hide');
  // $('.content-add-lab').toggleClass('hide');
  // $('.input-search').toggleClass('hide');
});

$('.btn-back-content-lab').click(function(){
$('.content-lab').toggleClass('hide');
$('.content-add-lab').toggleClass('hide');
$('.input-search').toggleClass('hide');
});

$('.lab-name').click(function(){
// $('.content-lab').toggleClass('hide');
// $('.content-existing-lab').toggleClass('hide');
// $('.input-search').toggleClass('hide');
});

$('.btn-back').click(function(){
$('.content-lab').toggleClass('hide');
$('.content-existing-lab').toggleClass('hide');
$('.input-search').toggleClass('hide');
});    

//checkbox dentist name
$('input[name="check-name"]').click(function () {
  $(".styled-checkbox").attr('checked', true)
});

$('input[name="check-name"]').on('change',function(){
   if(!$(this).is(':checked'))
     $(".styled-checkbox").removeAttr('checked', false)
 }); 




//custom drop order info
var x, i, j, selElmnt, a, b, c;
/* Look for any elements with the class "custom-select": */
x = document.getElementsByClassName("custom-select");
for (i = 0; i < x.length; i++) {
  selElmnt = x[i].getElementsByTagName("select")[0];
  /* For each element, create a new DIV that will act as the selected item: */
  a = document.createElement("DIV");
  a.setAttribute("class", "select-selected");
  a.innerHTML = selElmnt.options[selElmnt.selectedIndex].innerHTML;
  x[i].appendChild(a);
  /* For each element, create a new DIV that will contain the option list: */
  b = document.createElement("DIV");
  b.setAttribute("class", "select-items select-hide");
  for (j = 1; j < selElmnt.length; j++) {
    /* For each option in the original select element,
    create a new DIV that will act as an option item: */
    c = document.createElement("DIV");
    c.innerHTML = selElmnt.options[j].innerHTML;
    c.addEventListener("click", function(e) {
        /* When an item is clicked, update the original select box,
        and the selected item: */
        var y, i, k, s, h;
        s = this.parentNode.parentNode.getElementsByTagName("select")[0];
        h = this.parentNode.previousSibling;
        for (i = 0; i < s.length; i++) {
          if (s.options[i].innerHTML == this.innerHTML) {
            s.selectedIndex = i;
            h.innerHTML = this.innerHTML;
            y = this.parentNode.getElementsByClassName("same-as-selected");
            for (k = 0; k < y.length; k++) {
              y[k].removeAttribute("class");
            }
            this.setAttribute("class", "same-as-selected");
            break;
          }
        }
        h.click();
    });
    b.appendChild(c);
  }
  x[i].appendChild(b);
  a.addEventListener("click", function(e) {
    /* When the select box is clicked, close any other select boxes,
    and open/close the current select box: */
    e.stopPropagation();
    closeAllSelect(this);
    this.nextSibling.classList.toggle("select-hide");
    this.classList.toggle("select-arrow-active");
  });
}

function closeAllSelect(elmnt) {
  /* A function that will close all select boxes in the document,
  except the current select box: */
  var x, y, i, arrNo = [];
  x = document.getElementsByClassName("select-items");
  y = document.getElementsByClassName("select-selected");
  for (i = 0; i < y.length; i++) {
    if (elmnt == y[i]) {
      arrNo.push(i)
    } else {
      y[i].classList.remove("select-arrow-active");
    }
  }
  for (i = 0; i < x.length; i++) {
    if (arrNo.indexOf(i)) {
      x[i].classList.add("select-hide");
    }
  }
}

/* If the user clicks anywhere outside the select box,
then close all select boxes: */
document.addEventListener("click", closeAllSelect);
