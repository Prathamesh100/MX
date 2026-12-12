$(document).ready(function() {
var PriceListRecID			= document.getElementById('PriceListRecID').value.trim();
var Edit			= document.getElementById('Edit').value.trim();

var ProductSegmentRecID			= document.getElementById('ProductSegmentRecID').value.trim();

//alert(ProductSegmentRecID);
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
					{class: "Viewtd resultstdcenter" ,"orderable": false},
					{class: "Viewtd resultstdright" ,"orderable": false},
					{class: "Viewtd resultstdright" ,"orderable": false},
					{class: "Viewtd resultstdcenter","orderable": false}
					
				  ],
		ajax:{
				url :"getPriceListChild.php", // json datasource
				type: "post",  // method  , by default get
				data:{PriceList:PriceListRecID,Edit:Edit,ProductSegmentRecID:ProductSegmentRecID},
				
				error: function(jxhr){ // error handling
				alert(jxhr.responseText);
					$(".history-grid-error").html("");
					$(".datatable").append('<tbody class="history-grid-error"><tr><th colspan="7" style="text-align:left">No data found in the server</th></tr></tbody>');					 
					$(".datatable_processing").css("display","none");
					
				}
			},
		serverSide: true,
		paging: true,
		"language": { "emptyTable":     "No data available in table" },
		responsive: true	
 	});
});



function checkboxcheck(ID)
{	
	 var vcheck  = "check" + ID;	
	 document.getElementById(vcheck).checked = true;
}


function updateInput(value,j) {  
 //   document.getElementById('MainAmountVal'+j).value = ish;  

	$.ajax({
			url:'SavePriceListChildTemp.php',
			type:'GET',
			data:{NewListPrice:value,PriceListChildTempRecID:j},
			dataType:'json',
			
			success:function(data){
		},
		complete: function (data) {
		//	toastr.success("Done!","",{"closeButton": true,"positionClass" :'toast-top-center'});
		 
		 },
			error:function(jxhr){
			alert(jxhr.responseText);
	
		}
		}); 
}  



function AddEditedRecordsInChild()
{
	//alert(ModalDistributorRecID);
//var checked			= document.getElementById('check').value.trim();
		$.ajax({
			url:'SaveEditedPriceListInChild.php',
			type:'GET',
			data:{},
			dataType:'json',
			
			success:function(data){
		},
		complete: function (data) {
			toastr.success("Records Updated Successfully!","",{"closeButton": true,"positionClass" :'toast-top-center'});
		// OnModalClose();
		 },
			error:function(jxhr){
			alert(jxhr.responseText);
	
		}
		}); 

}
