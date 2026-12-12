$(document).ready(function() {

	$('.datatable').DataTable( {
		scrollCollapse: true,
		destroy:true,
		processing: true,
		"order": false,
		"sDom": "<'row mb-1'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6 center'p>>",
		renderer: 'bootstrap',
		"select": {style: 'single'},
		columns: [
					{class: "Viewtd resultstdleft" ,"orderable": false},
					{class: "Viewtd resultstdleft" ,"orderable": false},
					{class: "Viewtd resultstdcenter" ,"orderable": false},
					{class: "Viewtd resultstdcenter","orderable": false }
					
				  ],
		ajax:{
				url :"getPriceList.php", // json datasource
				type: "post",  // method  , by default get
				data:{},
				
				error: function(jxhr){ // error handling
				alert(jxhr.responseText);
					$(".history-grid-error").html("");
					$(".datatable").append('<tbody class="history-grid-error"><tr><th colspan="6" style="text-align:left">No data found in the server</th></tr></tbody>');					 
					$(".datatable_processing").css("display","none");
					
				}
			},
		serverSide: true,
		paging: true,
		"language": { "emptyTable":     "No data available in table" },
		responsive: true	
 	});
});


function PriceListConfirmBoxMsg(PriceListCount,MasterCount)
{
		if(PriceListCount==MasterCount)
		{
			var result = confirm("Are You Sure?");
			if(result==true)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		else
		{
			var result = confirm("All products not found in Price List. Do you want to post?");
			if(result==true)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
}
