

    
$(document).ready(function(){


	$("#tab1_content").hide();
	$("#tab2_content").hide();
	$("#tab3_content").hide();
	$("#tab4_content").hide();
	$("#tab5_content").hide();
	$("#tab6_content").hide();
  
	$("#tab1").click(function() {
	  $("#tab1_content").show();
	  $("#tab1").addClass("active");
	  $("#tab2").removeClass("active");
	  $("#tab3").removeClass("active");
	  $("#tab4").removeClass("active");
	  $("#tab5").removeClass("active");
	  $("#tab6").removeClass("active");
	  $("#tab2_content").hide();
	  $("#tab3_content").hide();
	  $("#tab4_content").hide();
	  $("#tab5_content").hide();
	  $("#tab6_content").hide();
	});
  
	$("#tab2").click(function() {
	  $("#tab2_content").show();
	  $("#tab2").addClass("active");
	  $("#tab1").removeClass("active");
	  $("#tab3").removeClass("active");
	  $("#tab4").removeClass("active");
	  $("#tab5").removeClass("active");
	  $("#tab6").removeClass("active");
	  $("#tab1_content").hide();
	  $("#tab3_content").hide();
	  $("#tab4_content").hide();
	  $("#tab5_content").hide();
	  $("#tab6_content").hide();
	});
  
	$("#tab3").click(function() {
	  $("#tab3_content").show();
	  $("#tab3").addClass("active");
	  $("#tab1").removeClass("active");
	  $("#tab2").removeClass("active");
	  $("#tab4").removeClass("active");
	  $("#tab5").removeClass("active");
	  $("#tab6").removeClass("active");
	  $("#tab1_content").hide();
	  $("#tab2_content").hide();
	  $("#tab4_content").hide();
	  $("#tab5_content").hide();
	  $("#tab6_content").hide();
	});
  
	$("#tab4").click(function() {
	  $("#tab4_content").show();
	  $("#tab4").addClass("active");
	  $("#tab1").removeClass("active");
	  $("#tab2").removeClass("active");
	  $("#tab3").removeClass("active");
	  $("#tab5").removeClass("active");
	  $("#tab6").removeClass("active");
	  $("#tab1_content").hide();
	  $("#tab2_content").hide();
	  $("#tab3_content").hide();
	  $("#tab5_content").hide();
	  $("#tab6_content").hide();
	});


	$("#tab5").click(function() {
		$("#tab5_content").show();
		$("#tab5").addClass("active");
		$("#tab1").removeClass("active");
		$("#tab2").removeClass("active");
		$("#tab3").removeClass("active");
		$("#tab4").removeClass("active");
		$("#tab6").removeClass("active");
		$("#tab1_content").hide();
		$("#tab2_content").hide();
		$("#tab3_content").hide();
		$("#tab4_content").hide();
		$("#tab6_content").hide();
	  });


	  $("#tab6").click(function() {
		$("#tab6").addClass("active");
		$("#tab1").removeClass("active");
		$("#tab2").removeClass("active");
		$("#tab3").removeClass("active");
		$("#tab4").removeClass("active");
		$("#tab5").removeClass("active");
		$("#tab6_content").show();
		$("#tab1_content").hide();
		$("#tab2_content").hide();
		$("#tab3_content").hide();
		$("#tab4_content").hide();
		$("#tab5_content").hide();
	  });



  //dropdown multi select
  $('.multiselect .dropdown-menu label').click(function(e) {
	e.stopPropagation();
});



	//tooltip
	$('a[data-toggle=tooltip]').tooltip();

	//show card add tech
	$('.icon-add').click(function(){
		$('.card-show').addClass("hide");
		$('.card-add-tech').removeClass("hide");
	});
	$('.btn-add-tech').click(function(){
		// $('.card-add-tech').addClass("hide");
		// $('.card-show').removeClass("hide");
	});

//show change password and phone
	// $('.edit-phone').click(function(){
	// 	$('.change-old-phone').removeClass("hide");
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
$('.btn-cancel-pass').click(function(){
	$('.change-old-pass').addClass("hide");
	$('.old-pass').toggleClass("hide");
 });
	
// $('.btn-cancel-phone').click(function(){
// 	$('.change-old-phone').addClass("hide");
//  });

 $('.btn-cancel-email').click(function(){
	$('.change-old-email').addClass("hide");
	$('.old-email').toggleClass("hide");
 });

//show map 
$('.change-loc').click(function(){
	$(this).hide();
	$('.uncheck-add-delivery').removeClass("hide");
	$('.check-add-delivery').hide();
  $('.block-map').removeClass("hide");
  $('#pac-input').removeClass("hide");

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
	$('.modal-change-status').toggleClass("hide");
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




		//check color status
		$('.status:contains("Paid")').css('color', '#029b0f');
		$('.status:contains("Unpaid")').css('color', '#ff0000');
		

  // drag orders 
  $('#sortable-div .sortable-list').sortable({
	connectWith: '#sortable-div .sortable-list',
	 placeholder: 'placeholder',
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




	// popup calender order
	// mobiscroll.settings = {
	// 	lang: 'en',            
	// 	theme: 'ios'     	       
	// };
	// $(function () {
	// 	var now = new Date(),
    //     week = [now, new Date(now.getFullYear(), now.getMonth(), now.getDate() + 6, 23, 59)];
	// 	// Mobiscroll Calendar initialization
	// 	$('#demo-two').mobiscroll().range({
	// 		display: 'center',  
	// 		months: 2,          
	// 		yearChange: false,
	// 		select: 'multiple',
	// 		setText:'Apply',
	// 		buttons: [ 'clear' ,'set'],
	// 		showSelector: false
	// 	});
	// });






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
    c.setAttribute("val", selElmnt.options[j].value);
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
			h.setAttribute("val", this.getAttribute('val'));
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




//custom multi select promo

Array.prototype.search = function(elem) {
    for(var i = 0; i < this.length; i++) {
        if(this[i] == elem) return i;
    }
    
    return -1;
};

var Multiselect = function(selector) {
    if(!$(selector)) {
        console.error("ERROR: Element %s does not exist.", selector);
        return;
    }

    this.selector = selector;
    this.selections = [];

    (function(that) {
        that.events();
    })(this);
};

Multiselect.prototype = {
    open: function(that) {
        var target = $(that).parent().attr("data-target");

        // If we are not keeping track of this one's entries, then
        // start doing so.
        if(!this.selections) {
            this.selections = [ ];
        }

        $(this.selector + ".multiselect").toggleClass("active");
    },

    close: function() {
        $(this.selector + ".multiselect").removeClass("active");
    },

    events: function() {
        var that = this;

        $(document).on("click", that.selector + ".multiselect > .title", function(e) {
            if(e.target.className.indexOf("close-icon") < 0) {
                that.open();
            }
        });

        $(document).on("click", that.selector + ".multiselect option", function(e) {
            var selection = $(this).html();
            var target = $(this).parent().parent().attr("data-target");

            var io = that.selections.search(selection);

            if(io < 0) that.selections.push(selection);
            else that.selections.splice(io, 1);

            that.selectionStatus();
            that.setSelectionsString();
        });

        $(document).on("click", that.selector + ".multiselect > .title > .close-icon", function(e) {
            that.clearSelections();
        });

        $(document).click(function(e) {
            if(e.target.className.indexOf("title") < 0) {
                if(e.target.className.indexOf("text") < 0) {
                    if(e.target.className.indexOf("-icon") < 0) {
                        if(e.target.className.indexOf("selected") < 0 ||
                           e.target.localName != "option") {
                            that.close();
                        }
                    }
                }
            }
        });
    },

    selectionStatus: function() {
        var obj = $(this.selector + ".multiselect");

        if(this.selections.length) obj.addClass("selection");
        else obj.removeClass("selection");
    },

    clearSelections: function() {
        this.selections = [];
        this.selectionStatus();
        this.setSelectionsString();
    },

    getSelections: function() {
        return this.selections;
    },

    setSelectionsString: function() {
        var selects = this.getSelectionsString().split(", ");
        $(this.selector + ".multiselect > .title").attr("title", selects);

        var opts = $(this.selector + ".multiselect option");

        if(selects.length > 6) {
            var _selects = this.getSelectionsString().split(", ");
            _selects = _selects.splice(0, 6);
            $(this.selector + ".multiselect > .title > .text")
                .text(_selects + " [...]");
        }
        else {
            $(this.selector + ".multiselect > .title > .text")
                .text(selects);
        }

        for(var i = 0; i < opts.length; i++) {
            $(opts[i]).removeClass("selected");
        }

        for(var j = 0; j < selects.length; j++) {
            var select = selects[j];

            for(var i = 0; i < opts.length; i++) {
                if($(opts[i]).html() == select) {
                    $(opts[i]).addClass("selected");
                    break;
                }
            }
        }
    },

    getSelectionsString: function() {
        if(this.selections.length > 0)
            return this.selections.join(", ");
        else return "Select";
    },

    setSelections: function(arr) {
        if(!arr[0]) {
            error("ERROR: This does not look like an array.");
            return;
        }

        this.selections = arr;
        this.selectionStatus();
        this.setSelectionsString();
    },
};

$(document).ready(function() {
	var multi = new Multiselect("#denites");
	
	var multi = new Multiselect("#denites-edit");
});
