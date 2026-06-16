<script>
// function overlay()
// {
// 	$('body').append('<div class="overlay"><div class="opacity"></div><i class="icon-spinner2 spin"></i></div>');
// 	$('.overlay').fadeIn(150);

// 	document.addEventListener("DOMContentLoaded", function() {
//     $('.overlay').fadeOut(150, function() {
//       $(this).remove();
//     });
//   });
// }

setTimeout(() => {
	$(".callout").fadeOut();
}, 3000);
</script>

@if($title == 'dashboard'  || $title == 'listDomesticCourier' || $title== 'listInternationalCourier' ||  $title == 'searchResultDomesticCourier' || $title == 'searchResultInternationalCourier' || $title == "listFirms")
<script>
const deleteForms = document.querySelectorAll('.delete-form');
deleteForms.forEach(form => {
    form.addEventListener('submit', (event) => {
        // Display a confirmation dialog
        const confirmation = confirm('Are you sure you want to delete this record?');
        if (!confirmation) {
            event.preventDefault(); 
        }
    });
});
</script>
@endif

@if($title == "addDomesticCourier" || $title == "addInternationalCourier" || $title == "editDomesticCourier" || $title == "editInternationalCourier" || $title == "listFirms")
<script>

function selectInputText(input) {
  input.select();
}

$(".numeric").on("keydown", function(event) 
{
  const allowedKeys = [46, 8, 9, 27, 13, 110, 190]; // Backspace, delete, tab, escape, enter, decimal point

  if (allowedKeys.includes(event.keyCode) || (event.keyCode >= 96 && event.keyCode <= 105)) {
    return; // Continue processing the key press
  } else {
    // Prevent key press if it is not a number
    if (event.shiftKey || (event.keyCode < 48 || event.keyCode > 57)) {
    event.preventDefault();
    }
  }
});

$(".numeric").on("keypress", function(event) 
{
  // Prevent decimal point (.) if it has already been entered
	if ((event.keyCode === 46 || event.keyCode === 110 || event.keyCode === 190) && event.target.value.indexOf(".") !== -1) {
		event.preventDefault();
	}
});

$(".numeric").on("input", function() 
{
	if ($(this).val() === "") {
		$(this).val("");
		$(this).attr("data-val", "");
		console.log("0")
	}
}).trigger("input");

</script>
@endif

@if($title == "addDomesticCourier" || $title == "editDomesticCourier" )
<script>

(function() {
	"use strict";

	  var firm_names = JSON.parse(`<?php echo $firmNames ;?>`);
    //console.log(firm_names);

	  $("#firm_names").autocomplete({
        source: firm_names,
        select: function (event, ui) 
        { 
          $("#price").val(ui.item.price); 
        } 
    });

	var courier_companies = JSON.parse(`<?php echo $courierCompanies ;?>`);
	$("#courier_company" ).autocomplete({
      source: courier_companies
    });

})();

</script>

@endif
@if($title == "addInternationalCourier" || $title == "editInternationalCourier")
<script>

  (function() {
    "use strict";
  
      var firm_names = JSON.parse(`<?php echo $firmNames ;?>`);
      //console.log(firm_names);
  
      $("#firm_names").autocomplete({
          source: firm_names,
      });
  
    var courier_companies = JSON.parse(`<?php echo $courierCompanies ;?>`);
    $("#courier_company" ).autocomplete({
        source: courier_companies
      });
  
  })();
  
</script>

@endif

@if($title == "listDomesticCourier" || $title == "listInternationalCourier" || $title == "searchResultDomesticCourier" || $title == "searchResultInternationalCourier")

<script>
$('#columnFilterForm select').change(function() 
{
  var selectedColumns = $(this).val();

  // Show all columns
  $('.table tr th, .table tr td').show();

  // Hide unselected columns
  $('.table tr th:not(:first-child), .table tr td:not(:first-child)').each(function() {
    var columnIndex = $(this).index();
    if (selectedColumns.indexOf(columnIndex.toString()) === -1) {
      $(this).hide();
    }
  });
});

$(document).ready(function() {
  // Form validation
  $("#searchForm").on("submit", function(e) {
    var keyword = $("[name='keyword']").val();
    var fieldNames = $("[name='field_names[]']").val();
    var startDate = $("[name='start_date']").val();
    var endDate = $("[name='end_date']").val();

    // Check if the form is empty
    if (!keyword && !fieldNames && !startDate && !endDate) {
      e.preventDefault();
      alert("Please enter search criteria.");
      return false;
    }

    // Check if keyword is selected and field_name is empty
    if (keyword && !fieldNames) {
      e.preventDefault();
      alert("Field Name is required when Keyword is selected.");
      return false;
    }

    // Check if keyword is not selected and field_name is selected
    if (!keyword && fieldNames) {
      e.preventDefault();
      alert("Keyword is required when Field Name is selected.");
      return false;
    }

    // Check if from_date is selected and to_date is empty
    if (startDate && !endDate) {
      e.preventDefault();
      alert("To Date is required when From Date is selected.");
      return false;
    }

    // Check if from_date is not selected and to_date is selected
    if (!startDate && endDate) {
      e.preventDefault();
      alert("From Date is required when To Date is selected.");
      return false;
    }
  });
});
</script>
@endif

@if($title == "searchResultDomesticCourier" || $title == "searchResultInternationalCourier")
<script>
$("#print").on("click", function() {
  var type = $(this).attr("data-type");
  var keyword = $("[name='keyword']").val();
  var fieldNames = $("[name='field_names[]']").val();
  var startDate = $("[name='start_date']").val();
  var endDate = $("[name='end_date']").val();

  // Disable the button
  $(this).prop("disabled", true);

  // Add a spinner
  $(this).find("i").removeClass("icon-print2").addClass("icon-spinner7 spin");

  $.ajax({
    url: "{{ route('generate-pdf') }}",
    type: "POST",
    data: {
      "type": type,
      "keyword": keyword,
      "field_names": fieldNames,
      "start_date": startDate,
      "end_date": endDate
    },
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    success: function(response) {
      var path = response.path;
      var url = '{{ route("download-pdf", ":id") }}';
      url = url.replace(':id', path);
      window.location.href = url;
    },
    error: function(xhr, status, error) {
      console.log('Error:', error);
    },
    complete: function() {
      // Remove the spinner and enable the button
      $("#print").find("i").removeClass("icon-spinner7 spin").addClass("icon-print2");
      $("#print").prop("disabled", false);
    }
  });
});
</script>

@endif