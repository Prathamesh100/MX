        </main>
		<!--aside menu comes here-->
    </div>

    <!--<footer class="app-footer">
  	<img src="../../img/yestologo.png"/> <b> YesToSystems </b>
    </footer>-->



    <!-- Plugins and scripts required by all views
    <script src="../../js/libs/Chart.min.js"></script> -->


    <!-- GenesisUI main scripts -->

    <script src="../../js/app.js"></script>





    <!-- Plugins and scripts required by this views -->
    <script src="../../js/libs/toastr.min.js"></script>
    <script src="../../js/libs/gauge.min.js"></script>
    <script src="../../js/libs/moment.min.js"></script>
    <script src="../../js/libs/daterangepicker.js"></script>
	<?php /*?><script src="../../js/libs/bootstrap-multiselect.js"></script>
	<script src="../../js/libs/bootstrap-multiselect.min.js"></script><?php */?>


    <!-- Custom scripts required by this view -->
    <script src="../../js/views/main.js"></script>
	 <!--<script src="../../js/views/charts.js"></script>-->


	
	    <!-- Datatables scripts-->
    <script src="../../js/libs/jquery.dataTables.min.js"></script>
    <script src="../../js/libs/dataTables.bootstrap4.min.js"></script>

	
	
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
  
  $(function () {
  $('[data-toggle="tooltip"]').tooltip();
})




	/*$(function() {
     var pgurl = window.location.href.substr(window.location.href.lastIndexOf("/")+1);
	var pgurlIndex=pgurl.indexOf(".php");
	var Finalpgurl=pgurl.substr(0,pgurlIndex+4); // after omitting variables
	
	//Masters
	if(Finalpgurl=='DistributorNew.php' )
	Finalpgurl='DistributorView.php';
	

	 $("#side-menu li ul li a ").each(function(){
	//alert(this);
	var LinkPgUrl=$(this).attr("href");
	var abc = LinkPgUrl.substr(LinkPgUrl.lastIndexOf("/")+1);
	var LinkpgurlIndex=LinkPgUrl.indexOf(".php");
	var FinalLinkpgurl=LinkPgUrl.substr(0,LinkpgurlIndex+4); // after omitting variables
	
	//alert(LinkPgUrl);
	
         if(abc == Finalpgurl)
		  {
          $(this).addClass("active");
		  //$($(this).parent()).parent().addClass("in");// ===================to make ModuleNames active New/Edit/Post=========
		  //$($($(this).parent()).parent()).parent().addClass("nav-dropdown active"); // ===================to make master/transaction active New/Edit/Post=====
		  }
     })
	 
//============================================================================================


});*/
</script>
	
	

</body>

</html>