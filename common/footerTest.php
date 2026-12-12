
        </main>
		<!--aside menu comes here-->
    </div>

    <footer class="app-footer">
  
    </footer>



    <!-- Plugins and scripts required by all views -->
    <script src="../../js/libs/Chart.min.js"></script>


    <!-- GenesisUI main scripts -->

    <script src="../../js/app.js"></script>





    <!-- Plugins and scripts required by this views -->
    <script src="../../js/libs/toastr.min.js"></script>
    <script src="../../js/libs/gauge.min.js"></script>
    <script src="../../js/libs/moment.min.js"></script>
    <script src="../../js/libs/daterangepicker.js"></script>
	


    <!-- Custom scripts required by this view -->
    <script src="../../js/views/main.js"></script>


	
	    <!-- Datatables scripts-->
    <script src="../../js/libs/jquery.dataTables.min.js"></script>
    <script src="../../js/libs/dataTables.bootstrap4.min.js"></script>
	<script src="../../js/views/tables.js"></script>
	
	<script> toastr.options = {
  "closeButton": true,
  "debug": false,
  "newestOnTop": false,
  "progressBar": false,
  "positionClass": "toast-top-right",
  "preventDuplicates": true,
  "onclick": null,
  "showDuration": "300",
  "hideDuration": "1000",
  "timeOut": "5000",
  "extendedTimeOut": "1000",
  "showEasing": "swing",
  "hideEasing": "linear",
  "showMethod": "fadeIn",
  "hideMethod": "fadeOut"
  }
  
/*daterange picker code starts here*/
$('#daterange').on('hide.daterangepicker', function(ev, picker) {
  //do something, like clearing an input
 //alert('calender hidden');
 
  $($($($($(this).parent()).parent()).parent()).parent()).parent().addClass("ccx");
  $($($($(this).parent()).parent()).parent()).parent().addClass("ccx");
  $('#FilterButton').attr('aria-expanded','true');
//  $($($(this).parent()).parent()).parent().addClass("show"); 
//$($($($(this).parent()).parent()).parent()).parent().addClass("show");
if ($('#FilterButton').attr('aria-expanded') === "true") {
alert('area expanded');

}
else if ($('#FilterButton').attr('aria-expanded') === "false") {
alert('area collapsed');

}
else
{
alert('something is wrong');
}

/*jQuery('#Dropdowndiv').accordion({
        alwaysOpen: true,
    });
	*/
//  $('#DropdownDiv').addClass("show"); 
$(document).find('#FilterButton').attr('aria-expanded','true');
$('#FilterButton').removeClass('btn-warning');
$('#FilterButton').addClass('btn-danger');
  // $('#FilterButton').attr('aria-expanded','true');
 // $('#daterange').val('');
});


/*daterange picker code ends here*/
  </script>
	
	

</body>

</html>