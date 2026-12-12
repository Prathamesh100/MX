// JavaScript Document
var EditMode = 0;

$(document).ready(function() {				   
	var BtnType 		= $('#BtnType').val();
	
	var LogDes 			= $('#LogInDesignationRecID').val();
	var totalChildRow 	= $('#totalChildRow').val();
	
	$('#largeModal').modal({backdrop: 'static', keyboard: false})  
	
		$('#largeModal').modal('show');
		$("#largeModal").appendTo("body");
	
		//DisplayModalDataTable('','',0);
	
});

function openModal()
{
	
	$('#largeModal').modal('show');
	$("#largeModal").appendTo("body");
	//DisplayModalDataTable('','',0);
}

function FilterResetFunc()
{
	document.getElementById('FilCustomerRecID').selectedIndex 	= 0;
	
	MainChildDataTableLoad();
}




function MainChildDataTableLoad()
{
	var TargetRecID			= document.getElementById('TargetRecID').value.trim();
	var FilCustomerRecID		= document.getElementById('FilCustomerRecID').value.trim();
	var Edit					= document.getElementById('Edit').value.trim();
	
	$('#ChildMainTable').DataTable( {
		//
		scrollY:        "340px",
		scrollX:        true,
		scrollCollapse: true,
		destroy:true,
		processing: true,
		"order": false,
		
		"sDom": "<'row mb-1'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6 center'p>>",
		renderer: 'bootstrap',
		"select": {style: 'single'},
		columns: [
					{class: "Viewtd resultstdleft", width: "10%" ,"orderable": false },
					{class: "Viewtd resultstdright", width: "7%" ,"orderable": false },
					{class: "Viewtd resultstdright", width: "7%" ,"orderable": false },
					{class: "Viewtd resultstdright" , width: "7%" ,"orderable": false},
					{class: "Viewtd resultstdright", width: "7%" ,"orderable": false},
					{class: "Viewtd resultstdright", width: "7%" ,"orderable": false},
					{class: "Viewtd resultstdright", width: "7%" ,"orderable": false},
					{class: "Viewtd resultstdright", width: "7%","orderable": false },
					{class: "Viewtd resultstdright", width: "7%","orderable": false },
					{class: "Viewtd resultstdright", width: "7%","orderable": false },
					{class: "Viewtd resultstdright", width: "7%","orderable": false },
					{class: "Viewtd resultstdright", width: "7%","orderable": false },
					{class: "Viewtd resultstdright", width: "7%","orderable": false },
					{class: "Viewtd resultstdright", width: "7%","orderable": false },
					{class: "Viewtd resultstdright", width: "7%","orderable": false },
					{class: "Viewtd resultstdright", width: "7%","orderable": false },
					{class: "Viewtd resultstdright", width: "7%","orderable": false },
					{class: "Viewtd resultstdright", width: "7%","orderable": false },
					{class: "Viewtd resultstdright", width: "7%","orderable": false },
					{class: "Viewtd resultstdright", width: "7%","orderable": false },
					{class: "Viewtd resultstdright", width: "7%","orderable": false },
					{class: "Viewtd resultstdright", width: "7%","orderable": false },
					{class: "Viewtd resultstdright", width: "7%","orderable": false },
					{class: "Viewtd resultstdright", width: "7%","orderable": false },
					{class: "Viewtd resultstdright", width: "7%","orderable": false },
					{class: "Viewtd resultstdcenter", width: "7%","orderable": false }
					
				  ],
		ajax:{
				url :"getTargetChild.php", // json datasource
				type: "post",  // method  , by default get
				data:{TargetRecID:TargetRecID,FilCustomerRecID:FilCustomerRecID,Edit:Edit},
				
				error: function(jxhr){ // error handling
				alert(jxhr.responseText);
					$(".history-grid-error").html("");
					$(".datatable").append('<tbody class="history-grid-error"><tr><th colspan="25" style="text-align:left">No data found in the server</th></tr></tbody>');					 
					$(".datatable_processing").css("display","none");
					
				}
			},
		serverSide: true,
		paging: true,
		"language": { "emptyTable":     "No data available in table" },
		"drawCallback":function( settings ){
			EditMode = 0;
		},
		responsive: true	
 	});
}




/**********************MODAL FORM (GET TABLE DETAILS) ************************************************/
function DisplayModalDataTable(FocusFieldid,Focusival,SearchBtn)
{
	var TargetRecID					= document.getElementById('TargetRecID').value.trim();
	var ModalCustomerSegmentRecID	= document.getElementById('CustomerSegmentRecID').value.trim();
	
	var LoggedINRegionRecID			=  document.getElementById('LoggedINRegionRecID').value.trim();
	var LoggedINTerritoryRecID		=  document.getElementById('LoggedINTerritoryRecID').value.trim();
	var LoggedINHeadquarterRecID	=  document.getElementById('LoggedINHeadquarterRecID').value.trim();
	
	var Edit						=  document.getElementById('Edit').value.trim();
	var SORecID						=  document.getElementById('SORecID').value.trim();
	var FinYear						=  document.getElementById('FinYear').value.trim();
	// var ActiveTabValue = $('#ActiveTabValue').val();
	var TargetTypeRecID				=  document.getElementById('TargetTypeRecID').value.trim();
	//alert(TargetTypeRecID);
	if(FocusFieldid!='')
	{
		var FocusOn 	= FocusFieldid+Focusival;
		var ctl 		= document.getElementById(FocusOn);
		var nowcurpos 	= ctl.selectionEnd;
		var newcurpos	= nowcurpos+1;
		
		var startrowval = parseInt(document.getElementById('startrow'+Focusival).value);
		var totalrowval = parseInt(document.getElementById('totalrow'+Focusival).value);
		var endrowval	= parseInt(startrowval)+parseInt(totalrowval);
	}
	
	if(Focusival!='' || Focusival==0)
	{
		var StartRow 	= startrowval;
		var TotalLength = totalrowval;
	}
	else
	{
		var StartRow 	= 0;
		var TotalLength = 10;
	}
	if(TargetTypeRecID==1)
	{
		// $('#ChildModalTable2').hide();
		 //$('#ChildModalTable').show();
		
		// document.getElementById('note').innerHTML =' Note: Enter Number of Quantities in field below';
		 document.getElementById('ChildModalTable2Div').style.display = 'none';
		 document.getElementById('ChildModalTableDiv').style.display = 'block';
		 
	}
	if(TargetTypeRecID==2)
	{
		//$('#ChildModalTable').hide();
		//$('#ChildModalTable2').show();
		//document.getElementById('note').innerHTML =' Note: Enter Values in field below';
		document.getElementById('ChildModalTableDiv').style.display = 'none';
		document.getElementById('ChildModalTable2Div').style.display = 'block';
		 
		
	}
	
	if(TargetTypeRecID==1)
	{
		
			$('#ChildModalTable').DataTable( {
				scrollY:        "530px",
				scrollX:        true,
				scrollCollapse: true,
				destroy:true,
				processing: true,
				"order": false,
				 bFilter:false,
				 "bInfo" : false,
				 "paging":   false,
				"lengthMenu": [[12, 25, 50, -1], [12, 25, 50, "All"]],
			
				"sDom": "<'row mb-1'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6 center'p>>",
				renderer: 'bootstrap',
				"select": {style: 'single'},
				
				ajax:{
						url :"getTargetModalChild.php", // json datasource
						type: "post",  // method  , by default get
						data:{TargetRecID:TargetRecID,ModalCustomerSegmentRecID:ModalCustomerSegmentRecID,TargetTypeRecID:TargetTypeRecID,FinYear:FinYear,SORecID:SORecID,SearchBtn:SearchBtn,Edit:Edit},
						
						error: function(jxhr){ // error handling
						alert(jxhr.responseText);
							$(".history-grid-error").html("");
							$("#ChildModalTable").append('<tbody class="history-grid-error"><tr><th colspan="8" style="text-align:left">No data found in the server</th></tr></tbody>');					
							$(".datatable_processing").css("display","none");
							
						}
						
						
					},
		
				columns: [
							{class: "Viewtd resultstdleft", width: "15%" ,"orderable": false },
							{class: "Viewtd resultstdleft", width: "10%" ,"orderable": false },
							{class: "Viewtd resultstdleft", width: "10%" ,"orderable": false},
							{class: "Viewtd resultstdleft", width: "10%","orderable": false },
							{class: "Viewtd resultstdleft", width: "10%","orderable": false },
							{class: "Viewtd resultstdleft", width: "10%","orderable": false },
							{class: "Viewtd resultstdleft", width: "10%","orderable": false },
							{class: "Viewtd resultstdleft", width: "10%","orderable": false },
							{class: "Viewtd resultstdleft", width: "10%","orderable": false },
							{class: "Viewtd resultstdleft", width: "10%","orderable": false },
							{class: "Viewtd resultstdleft", width: "10%","orderable": false },
							{class: "Viewtd resultstdleft", width: "10%","orderable": false },
							{class: "Viewtd resultstdleft", width: "10%","orderable": false },
							{class: "Viewtd resultstdright", width: "8%","orderable": false },
							{class: "Viewtd resultstdright", width: "8%","orderable": false },
							{class: "Viewtd resultstdright", width: "8%","orderable": false }
							
						  ],
				fixedColumns: {leftColumns : 1},
				serverSide: true,
				"language": { "emptyTable":     "No data available in table" },
				"drawCallback":function( settings ){
				
							
								if(FocusFieldid!='')
								{
									var FocusOn = FocusFieldid+Focusival;
									var ctl 	= document.getElementById(FocusOn);
									
									if(ctl!=null)
									{
									ctl.focus();
									ctl.setSelectionRange(nowcurpos, nowcurpos);//character pos
									}
								}
								
								if(settings._iRecordsTotal<=0)
								{
									document.getElementById('ModalMainAddBtn').style.visibility = 'hidden';
								}
								else
								{
									document.getElementById('ModalMainAddBtn').style.visibility = 'visible';
								}
							},
							
				responsive: true
				
			});
			
			
			
			
			$('#ChildModalTable3').DataTable( {
				scrollY:        "400px",
				scrollX:        true,
				scrollCollapse: true,
				destroy:true,
				processing: true,
				"order": false,
				 bFilter:false,
				 "bInfo" : false,
				 "paging":   false,
				"lengthMenu": [[12, 25, 50, -1], [12, 25, 50, "All"]],
			
				"sDom": "<'row mb-1'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6 center'p>>",
				renderer: 'bootstrap',
				"select": {style: 'single'},
				
				ajax:{
						url :"getOverallSOTotal.php", // json datasource
						type: "post",  // method  , by default get
						data:{TargetRecID:TargetRecID,FinYear:FinYear,SORecID:SORecID,SearchBtn:SearchBtn},
						
						error: function(jxhr){ // error handling
						alert(jxhr.responseText);
							$(".history-grid-error").html("");
							$("#GrandTotalChildModalTable").append('<tbody class="history-grid-error"><tr><th colspan="14" style="text-align:left">No data found in the server</th></tr></tbody>');					
							$(".datatable_processing").css("display","none");
							
						}
						
						
					},
		
				columns: [
							{class: "Viewtd resultstdleft", width: "8%" ,"orderable": false },
							{class: "Viewtd resultstdright", width: "7%" ,"orderable": false },
							{class: "Viewtd resultstdright", width: "7%" ,"orderable": false},
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "8%","orderable": false }
							
						  ],
				fixedColumns: {leftColumns : 1},
				serverSide: true,
				"language": { "emptyTable":     "No data available in table" },
				
							
				responsive: true
				
			});
			
			/*}
					else
					{
						//var	x=data['ChildCount'];
						//alert(x);
					}
				},
				});*/
			/*****************************grand total table end*****************/
			
			
			
			/************************summary table**********************************/
			
		/*	$('#ChildModalSummaryTable').DataTable( {
				scrollY:        "410px",
				scrollX:        true,
				scrollCollapse: true,
				destroy:true,
				processing: true,
				"order": false,
				 bFilter:false,
				 "bInfo" : false,
				 "paging":   false,
				"lengthMenu": [[12, 25, 50, -1], [12, 25, 50, "All"]],
			
				"sDom": "<'row mb-1'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6 center'p>>",
				renderer: 'bootstrap',
				"select": {style: 'single'},
			
				ajax:{
						url :"getSummaryTargetModalChild.php", // json datasource
						type: "post",  // method  , by default get
						data:{TargetRecID:TargetRecID,ModalCustomerRecID:ModalCustomerRecID,TargetTypeRecID:TargetTypeRecID,FinYear:FinYear,SORecID:SORecID,SearchBtn:SearchBtn},
						
						error: function(jxhr){ // error handling
						alert(jxhr.responseText);
							$(".history-grid-error").html("");
							$("#ChildModalSummaryTable").append('<tbody class="history-grid-error"><tr><th colspan="6" style="text-align:left">No data found in the server</th></tr></tbody>');					
							$(".datatable_processing").css("display","none");
							
						}
						
						
					},
		
				columns: [
							{class: "Viewtd resultstdleft", width: "15%" ,"orderable": false },
							{class: "Viewtd resultstdright", width: "10%" ,"orderable": false },
							{class: "Viewtd resultstdright", width: "10%" ,"orderable": false},
							{class: "Viewtd resultstdright", width: "10%","orderable": false },
							{class: "Viewtd resultstdright", width: "10%","orderable": false },
							{class: "Viewtd resultstdright", width: "10%","orderable": false },
							{class: "Viewtd resultstdright", width: "10%","orderable": false },
							{class: "Viewtd resultstdright", width: "10%","orderable": false }
							
						  ],
				fixedColumns: {leftColumns : 1},
				serverSide: true,
				"language": { "emptyTable":     "No data available in table" },
				
				responsive: true
				
			});
			
			
			
			/***********grand total summary*******************/
			
		/*	$('#ChildModalGrandTotalSummaryTable').DataTable( {
				scrollY:        "360px",
				scrollX:        true,
				scrollCollapse: true,
				destroy:true,
				processing: true,
				"order": false,
				 bFilter:false,
				 "bInfo" : false,
				 "paging":   false,
				"lengthMenu": [[12, 25, 50, -1], [12, 25, 50, "All"]],
			
				"sDom": "<'row mb-1'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6 center'p>>",
				renderer: 'bootstrap',
				"select": {style: 'single'},
				
				ajax:{
						url :"getProductSegmentwiseTargetGrandTotalSummary.php", // json datasource
						type: "post",  // method  , by default get
						data:{TargetRecID:TargetRecID,ModalCustomerRecID:ModalCustomerRecID,TargetTypeRecID:TargetTypeRecID,FinYear:FinYear,SORecID:SORecID,SearchBtn:SearchBtn},
						
						error: function(jxhr){ // error handling
						alert(jxhr.responseText);
							$(".history-grid-error").html("");
							$("#ChildModalGrandTotalSummaryTable").append('<tbody class="history-grid-error"><tr><th colspan="6" style="text-align:left">No data found in the server</th></tr></tbody>');					
							$(".datatable_processing").css("display","none");
							
						}
						
						
					},
		
				columns: [
							{class: "Viewtd resultstdleft", width: "15%" ,"orderable": false },
							{class: "Viewtd resultstdright", width: "10%" ,"orderable": false },
							{class: "Viewtd resultstdright", width: "10%" ,"orderable": false},
							{class: "Viewtd resultstdright", width: "10%","orderable": false },
							{class: "Viewtd resultstdright", width: "10%","orderable": false },
							{class: "Viewtd resultstdright", width: "10%","orderable": false },
							{class: "Viewtd resultstdright", width: "10%","orderable": false },
							{class: "Viewtd resultstdright", width: "10%","orderable": false }
							
						  ],
				fixedColumns: {leftColumns : 1},
				serverSide: true,
				"language": { "emptyTable":     "No data available in table" },
				
				responsive: true
				
			});
		
		}
		*/	
			/*********************************************************/
			
			
	}//target type if condition
	else
	{
				$('#ChildModalTable2').DataTable( {
				scrollY:        "550px",
				scrollX:        true,
				scrollCollapse: true,
				destroy:true,
				processing: true,
				"order": false,
				 bFilter:false,
				 "bInfo" : false,
				 "paging":   false,
				"lengthMenu": [[12, 25, 50, -1], [12, 25, 50, "All"]],
			
				"sDom": "<'row mb-1'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6 center'p>>",
				renderer: 'bootstrap',
				"select": {style: 'single'},
				
				ajax:{
						url :"getTargetModalChild.php", // json datasource
						type: "post",  // method  , by default get
						data:{TargetRecID:TargetRecID,ModalCustomerSegmentRecID:ModalCustomerSegmentRecID,TargetTypeRecID:TargetTypeRecID,FinYear:FinYear,SORecID:SORecID,SearchBtn:SearchBtn,Edit:Edit},
						
						error: function(jxhr){ // error handling
						alert(jxhr.responseText);
							$(".history-grid-error").html("");
							$("#ChildModalTable2").append('<tbody class="history-grid-error"><tr><th colspan="16" style="text-align:left">No data found in the server</th></tr></tbody>');					
							$(".datatable_processing").css("display","none");
							
						}
						
						
					},
		
				columns: [
							{class: "Viewtd resultstdleft", width: "15%" ,"orderable": false },
							{class: "Viewtd resultstdright", width: "10%" ,"orderable": false },
							{class: "Viewtd resultstdright", width: "10%" ,"orderable": false},
							{class: "Viewtd resultstdright", width: "10%","orderable": false },
							{class: "Viewtd resultstdright", width: "10%","orderable": false },
							{class: "Viewtd resultstdright", width: "10%" ,"orderable": false},
							{class: "Viewtd resultstdright", width: "10%","orderable": false },
							{class: "Viewtd resultstdright", width: "10%","orderable": false },
							{class: "Viewtd resultstdright", width: "10%" ,"orderable": false},
							{class: "Viewtd resultstdright", width: "10%" ,"orderable": false},
							{class: "Viewtd resultstdright", width: "10%","orderable": false },
							{class: "Viewtd resultstdright", width: "10%","orderable": false },
							{class: "Viewtd resultstdright", width: "10%","orderable": false },
							{class: "Viewtd resultstdright", width: "8%","orderable": false },
							{class: "Viewtd resultstdright", width: "8%","orderable": false },
							{class: "Viewtd resultstdright", width: "8%","orderable": false }
							
						  ],
				fixedColumns: {leftColumns : 1},
				serverSide: true,
				"language": { "emptyTable":     "No data available in table" },
				"drawCallback":function( settings ){
				
							
								if(FocusFieldid!='')
								{
									var FocusOn = FocusFieldid+Focusival;
									var ctl 	= document.getElementById(FocusOn);
									
									if(ctl!=null)
									{
									ctl.focus();
									ctl.setSelectionRange(nowcurpos, nowcurpos);//character pos
									}
								}
								
								if(settings._iRecordsTotal<=0)
								{
									document.getElementById('ModalMainAddBtn').style.visibility = 'hidden';
								}
								else
								{
									document.getElementById('ModalMainAddBtn').style.visibility = 'visible';
								}
							},
							
				responsive: true
				
			});
				
			
			/*if(TargetRecID!='')
			{
			/************Reagent Product Segment Wise Total*********************************/
				
			$('#ChildModalTable4').DataTable( {
				scrollY:        "400px",
				scrollX:        true,
				scrollCollapse: true,
				destroy:true,
				processing: true,
				"order": false,
				 bFilter:false,
				 "bInfo" : false,
				 "paging":   false,
				"lengthMenu": [[12, 25, 50, -1], [12, 25, 50, "All"]],
			
				"sDom": "<'row mb-1'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6 center'p>>",
				renderer: 'bootstrap',
				"select": {style: 'single'},
				
				ajax:{
						url :"getOverallSOTotal.php", // json datasource
						type: "post",  // method  , by default get
						data:{TargetRecID:TargetRecID,FinYear:FinYear,SORecID:SORecID,SearchBtn:SearchBtn},
						
						error: function(jxhr){ // error handling
						alert(jxhr.responseText);
							$(".history-grid-error").html("");
							$("#ChildModalTable4").append('<tbody class="history-grid-error"><tr><th colspan="14" style="text-align:left">No data found in the server</th></tr></tbody>');					
							$(".datatable_processing").css("display","none");
							
						}
						
						
					},
		
				columns: [
							{class: "Viewtd resultstdleft", width: "8%" ,"orderable": false },
							{class: "Viewtd resultstdright", width: "7%" ,"orderable": false },
							{class: "Viewtd resultstdright", width: "7%" ,"orderable": false},
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "8%","orderable": false }
							
						  ],
				fixedColumns: {leftColumns : 1},
				serverSide: true,
				"language": { "emptyTable":     "No data available in table" },
				
							
				responsive: true
				
			});
				
				
				/*************Reagent Product Segment Wise Total end**********************/
				
				
				/*****************Reagent summary table***************************************************/
			/*alert('TargetRecID :'+TargetRecID);
			alert('ModalCustomerRecID :'+ModalCustomerRecID);
			alert('TargetTypeRecID :'+TargetTypeRecID);
			alert('FinYear :'+FinYear);
			alert('SORecID :'+SORecID);
			alert('SearchBtn :'+SearchBtn);
			alert('tab: '+ActiveTabValue);*/
		/*			$('#ChildModalSummaryTablex').DataTable( {
				scrollY:        "410px",
				scrollX:        true,
				scrollCollapse: true,
				destroy:true,
				processing: true,
				"order": false,
				 bFilter:false,
				 "bInfo" : false,
				 "paging":   false,
				"lengthMenu": [[12, 25, 50, -1], [12, 25, 50, "All"]],
			
				"sDom": "<'row mb-1'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6 center'p>>",
				renderer: 'bootstrap',
				"select": {style: 'single'},
				
				ajax:{
						url :"getSummaryTargetModalChild.php", // json datasource
						type: "post",  // method  , by default get
						data:{TargetRecID:TargetRecID,ModalCustomerRecID:ModalCustomerRecID,TargetTypeRecID:TargetTypeRecID,FinYear:FinYear,SORecID:SORecID,SearchBtn:SearchBtn},
						
						error: function(jxhr){ // error handling
						alert(jxhr.responseText);
							$(".history-grid-error").html("");
							$("#ChildModalSummaryTablex").append('<tbody class="history-grid-error"><tr><th colspan="23" style="text-align:left">No data found in the server</th></tr></tbody>');					
							$(".datatable_processing").css("display","none");
							
						}
						
						
					},
		
				columns: [
							{class: "Viewtd resultstdleft", width: "13%" ,"orderable": false },
							{class: "Viewtd resultstdright", width: "7%" ,"orderable": false },
							{class: "Viewtd resultstdright", width: "7%" ,"orderable": false},
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%" ,"orderable": false},
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%" ,"orderable": false},
							{class: "Viewtd resultstdright", width: "7%" ,"orderable": false},
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false }
							
						  ],
				fixedColumns: {leftColumns : 1},
				serverSide: true,
				"language": { "emptyTable":     "No data available in table" },
				
							
				responsive: true
				
			});
					/********reagent product segment wise grand total***********/
			/*		$('#ChildModalGrandTotalSummary2Table').DataTable( {
				scrollY:        "360px",
				scrollX:        true,
				scrollCollapse: true,
				destroy:true,
				processing: true,
				"order": false,
				 bFilter:false,
				 "bInfo" : false,
				 "paging":   false,
				"lengthMenu": [[12, 25, 50, -1], [12, 25, 50, "All"]],
			
				"sDom": "<'row mb-1'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6 center'p>>",
				renderer: 'bootstrap',
				"select": {style: 'single'},
				
				ajax:{
						url :"getProductSegmentwiseTargetGrandTotalSummary.php", // json datasource
						type: "post",  // method  , by default get
						data:{TargetRecID:TargetRecID,ModalCustomerRecID:ModalCustomerRecID,TargetTypeRecID:TargetTypeRecID,FinYear:FinYear,SORecID:SORecID,SearchBtn:SearchBtn},
						
						error: function(jxhr){ // error handling
						alert(jxhr.responseText);
							$(".history-grid-error").html("");
							$("#ChildModalGrandTotalSummary2Table").append('<tbody class="history-grid-error"><tr><th colspan="20" style="text-align:left">No data found in the server</th></tr></tbody>');					
							$(".datatable_processing").css("display","none");
							
						}
						
						
					},
		
				columns: [
							{class: "Viewtd resultstdleft", width: "13%" ,"orderable": false },
							{class: "Viewtd resultstdright", width: "7%" ,"orderable": false },
							{class: "Viewtd resultstdright", width: "7%" ,"orderable": false},
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%" ,"orderable": false},
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%" ,"orderable": false},
							{class: "Viewtd resultstdright", width: "7%" ,"orderable": false},
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false },
							{class: "Viewtd resultstdright", width: "7%","orderable": false }
							
						  ],
				fixedColumns: {leftColumns : 1},
				serverSide: true,
				"language": { "emptyTable":     "No data available in table" },
			
							
				responsive: true
				
			});
					
					/************reagent product segment wise grand total end***********/
					
					
			//}
					/*********************************************************************/
	
	}
	
	// var ActiveTabValue = $('#ActiveTabValue').val();
	// alert(ActiveTabValue);
	// tabchange(ActiveTabValue);
}
/**************************************************************************************************************************/

/*****************************Edit Retail sale child Details **************************************************/
/*
function MainChildEditBtnClick(ID)
{
	
	var savebutton			= "mainsavebtn"+ID;	
	var editbutton			= "maineditbtn"+ID;
	var cancelbutton		= "mainsavingcancelbtn"+ID;
	var deletebutton		= "maindelbtn"+ID;
	
	var MainQuantityLbl		= "MainQuantityLbl"+ID;	
	var MainNRLbl			= "MainNRLbl"+ID;
	var MainAmountLbl		= "MainAmountLbl"+ID;
	
	var MainQuantityVal		= "MainQuantityVal"+ID;	
	var MainNRVal			= "MainNRVal"+ID;
	var MainAmountVal		= "MainAmountVal"+ID;
	var MainPackSizelblVal 	= "MainPackSizelblVal"+ID;
	var MainPackSizeVal		= "MainPackSizeVal"+ID;
	var MainUnitSaleAllowed	= "MainUnitSaleAllowed"+ID;
	if(EditMode==1)
	{
		toastr.error("Save previous record");
	}
	else
	{
		EditMode=1;
	
		document.getElementById(editbutton).style.display 		= "none";
		document.getElementById(deletebutton).style.display 	= "none";
		
		
		document.getElementById(MainQuantityLbl).style.display 	= "none";
		document.getElementById(MainNRLbl).style.display 		= "none";
		document.getElementById(MainAmountLbl).style.display 	= "none";
		
		document.getElementById(MainQuantityVal).style.display 	= "inline";
		document.getElementById(MainNRVal).style.display 		= "inline";
		document.getElementById(MainAmountVal).style.display 	= "inline";
		if((document.getElementById(MainQuantityVal).value==1) && (document.getElementById(MainUnitSaleAllowed).value==1))
		{
			document.getElementById(MainPackSizelblVal).style.display 		= "none";
			document.getElementById(MainPackSizeVal).style.display 	= "inline";
		}
		
		document.getElementById(savebutton).style.display 		= "inline";
		document.getElementById(cancelbutton).style.display 	= "inline";
		
		
	}
}
*/
/*****************************************************************************************/



/************************************Cancel Retail Sale Child Details************************************/
/*
function MainChildCancelFunc(ID)
{
	EditMode = 0;
	//MainChildDataTableLoad();
	
    var savebutton			= "mainsavebtn"+ID;	
	var editbutton			= "maineditbtn"+ID;
	var cancelbutton		= "mainsavingcancelbtn"+ID;
	var deletebutton		= "maindelbtn"+ID;
	
	var MainQuantityLbl		= "MainQuantityLbl"+ID;	
	var MainNRLbl			= "MainNRLbl"+ID;
	var MainAmountLbl		= "MainAmountLbl"+ID;
	
	var MainQuantityVal		= "MainQuantityVal"+ID;	
	var MainNRVal			= "MainNRVal"+ID;
	var MainAmountVal		= "MainAmountVal"+ID;
	var MainPackSizeVal		= "MainPackSizeVal"+ID;
	var MainPackSizelblVal	= "MainPackSizelblVal"+ID;
	
	var QtyLblV=$('#'+MainQuantityLbl).html();
	var NRLblV=$('#'+MainNRLbl).html();
	var AmtLblV=$('#'+MainAmountLbl).html();
	var PackSizeLblV=$('#'+MainPackSizelblVal).html();
	
	
    document.getElementById(editbutton).style.display 		= "inline";
    document.getElementById(deletebutton).style.display 	= "inline";


    document.getElementById(MainQuantityLbl).style.display 	= "inline";
    document.getElementById(MainNRLbl).style.display 		= "inline";
    document.getElementById(MainAmountLbl).style.display 	= "inline";
	document.getElementById(MainPackSizelblVal).style.display 	= "inline";
	
	$('#'+MainQuantityLbl).html(QtyLblV); 
	$('#'+MainNRLbl).html(NRLblV); 
	$('#'+MainAmountLbl).html(AmtLblV); 
	$('#'+MainPackSizelblVal).html(PackSizeLblV); 
	
	
	document.getElementById(MainQuantityVal).value=QtyLblV;
	document.getElementById(MainNRVal).value=NRLblV;
	document.getElementById(MainAmountVal).value=AmtLblV;
	document.getElementById(MainPackSizeVal).value=PackSizeLblV;
	
    document.getElementById(MainQuantityVal).style.display 	= "none";
    document.getElementById(MainNRVal).style.display 		= "none";
    document.getElementById(MainAmountVal).style.display 	= "none";
	document.getElementById(MainPackSizeVal).style.display = "none";


    document.getElementById(savebutton).style.display 		= "none";
    document.getElementById(cancelbutton).style.display 	= "none";

}
*/
/******************************************************************************************************/



/********************Delete Retail sale Child details*******************************************************/
/*
function ConfirmMainChildDelete(mainchildid)
{
	var RetailSaleRecID	= document.getElementById('RetailSaleRecID').value.trim();
	var Edit			= document.getElementById('Edit').value.trim();
	
	var Result 			= confirm("Are you sure?");
	
	if(Result==true)
	{
		//do the ajax call
		$.ajax({
			url:'DeleteRetailSaleChild.php',
			type:'GET',
			data:{mainchildid:mainchildid},
			dataType:'json',
			cache:false,
			success:function(data){		
		},
		complete: function (data) {
			//MainChildDataTableLoad();
			//$("#RetailSalePage").submit();
			window.location.href = 'RetailSaleChild.php?Edit='+Edit+'&RetailSaleRecID='+RetailSaleRecID+'&BtnType=';
		 },
			error:function(jxhr){
			alert(jxhr.responseText);
		}
		});
	}
}
*/
/**********************************************************************************************/

/************Validate Retail Sale child edit ************************************************/
/*
function ValidateMainChildEditedData(mainchildid,ival,primarysaleqty,qtysold,rsqty,rsps) // to be deleted
{
	
	var mainchildid = mainchildid;
	var ival		= ival;
	var PSQty		= primarysaleqty;
	var QTYSold		= qtysold;
	var RSQty		= rsqty;
	var RSPackSize	= rsps;
	
	var MainQuantityVal = document.getElementById('MainQuantityVal'+ival);
	var MainNRVal		= document.getElementById('MainNRVal'+ival);
	var MainPackSizeVal = document.getElementById('MainPackSizeVal'+ival);
	//var TotalQtyRs = (parseFloat(MainQuantityVal.value)+parseFloat(RSQty));
	
	var qtyval		= document.getElementById('MainQuantityVal'+ival).value.trim();
	var UnitSaleAllowed = document.getElementById('MainUnitSaleAllowedVal'+ival).value.trim();
	
	var ListPrice = document.getElementById('MainListPriceVal'+ival).value.trim();
	var PackSizeMaster = document.getElementById('MainPacksizeMasterVal'+ival).value.trim();
	
	var PackSizeEntered = document.getElementById('MainPackSizeVal'+ival).value.trim();
	//alert(MainPackSizeVal.value*MainQuantityVal.value);
	//alert(PSQty);
	//alert(QTYSold);
	//alert(RSQty);
	
	if(MainQuantityVal.value.trim()=='')
	{
		toastr.error('Enter Quantity');
		return false;
	}
	else if(isNaN(MainQuantityVal.value.trim()))
	{
		toastr.error('Enter valid Quantity');
		return false;
	}
	else if(MainQuantityVal.value.trim()<=0)
	{
		toastr.error('Quantity should be greater than zero');
		return false;
	}
	else if((qtyval==1 && UnitSaleAllowed==1) && (parseInt(PackSizeEntered) > parseInt(PackSizeMaster)))
	{
		toastr.error('Entered PackSize is greater then Packsize in Master');
		return false;
	}
	
	else if((MainQuantityVal.value.trim()*(MainPackSizeVal.value.trim())) > (PSQty-QTYSold-RSQty))
	{
		toastr.error('Quantity cannot be greater then Total Quantity Present in Primary Sale Master</br></br></br> Total Quantity in PS : '+PSQty+'</br>Quantity Sold : '+QTYSold+'</br>Unposted Quantity : '+RSQty);
		return false;
	}
	else if(MainNRVal.value.trim()=='')
	{
		toastr.error('Enter NR');
		return false;
	}
	else if(isNaN(MainNRVal.value.trim()))
	{
		toastr.error('Enter valid NR');
		return false;
	}
	else if(MainNRVal.value.trim()<=0)
	{
		toastr.error('NR should be greater than zero');
		return false;
	}
	else
	{
		CheckDuplicateComboInMainChildTble(mainchildid,ival);
	}
}
*/
/*******************************************************************************************************/


/****************Check Duplication of Retail Sale Child Details******************************************/
/*
function CheckDuplicateComboInMainChildTble(mainchildid,ival)
{
	//check combination in main child table
	var mainchildid = mainchildid;
	var nrval		= document.getElementById('MainNRVal'+ival).value.trim();
	
	$.ajax({
		url:'CheckRetailSaleChildDuplication.php',
		type:'GET',
		data:{mainchildid:mainchildid,nrval:nrval},
		dataType:'json',
		cache:false,
		success:function(data){
			
		for(var c=0;c<data.length;c++)
		{ 
			var DuplicateCountVal = data[c].DuplicateCount;	
			
			if(DuplicateCountVal>0)
			{
				toastr.error('Record present for Distributor,Product,NR');
			}
			else
			{	
				//Save record in child
				MainChildSaveInChild(mainchildid,ival);
			}
		}
	},
	complete: function (data) {
      
     },
		error:function(jxhr){
		alert(jxhr.responseText);
	}
	});
}
*/
/****************************************************************************************************/


/*************Save Retail Sale Child details**********************************************************/
/*
function MainChildSaveInChild(mainchildid,ival)
{
	var qtyval		= document.getElementById('MainQuantityVal'+ival).value.trim();
	var nrval		= document.getElementById('MainNRVal'+ival).value.trim();
	
	var UnitSaleAllowed = document.getElementById('MainUnitSaleAllowedVal'+ival).value.trim();
	
	var ListPrice = document.getElementById('MainListPriceVal'+ival).value.trim();
	var PackSizeMaster = document.getElementById('MainPacksizeMasterVal'+ival).value.trim();
	
	var PackSizeEntered = document.getElementById('MainPackSizeVal'+ival).value.trim();
	
	//alert(qtyval);
	//alert(UnitSaleAllowed);
	if(qtyval==1 && UnitSaleAllowed==1)
	{
		var PS = document.getElementById('MainPackSizeVal'+ival).value.trim();
			
	}
	else
	{
		var PS = document.getElementById('MainPackSizelblVal'+ival).innerHTML;
	}

	
	//do the ajax call
	$.ajax({
		url:'SaveRetailSaleChildDetails.php',
		type:'GET',
		data:{mainchildid:mainchildid,qtyval:qtyval,nrval:nrval,psval:PS},
		dataType:'json',
		cache:false,
		success:function(data){		
	},
	complete: function (data) {
		EditMode = 0;
		MainChildDataTableLoad();
	 },
		error:function(jxhr){
		alert(jxhr.responseText);
	}
	});
}
*/
/***********************************************************************************************************/



/****************************Retail Sale Modal Reset********************************************************/

function ModalResetBtnFunction()
{
	document.getElementById('ModalCustomerRecID').selectedIndex 		= 0;
	document.getElementById('ModalCustomerChk').checked = false; 
	
	DisplayModalDataTable('','',0);
}

/****************************************************************************************/

/*************** Retail Sale Modal Search *********************************************/
function ModalSearchBtnFunction()
{
	
	/*var x=tab;
	if(x!=0)
	{
		document.getElementById('ActiveTabValue').value=x;
	
		if(x==1)
		{
			document.getElementById('ModalCustomerRecIDDiv').style.display="block";
		}
		else
		{
			document.getElementById('ModalCustomerRecIDDiv').style.display="none";
		}
	
	}
	else
	{
	 var ActiveTabValueX = $('#ActiveTabValue').val();
	document.getElementById('ActiveTabValue').value=ActiveTabValueX; 
	}
	*/
	//alert('active tab: '+tab);
	/////
	
	var ModalCustomerSegmentRecID 	= document.getElementById('CustomerSegmentRecID').value.trim();

	//var HeaderRecID 	= document.getElementById('HeaderRecID').value;
	var TargetTypeRecID = document.getElementById('TargetTypeRecID').value;
	
	var TargetRecID	 	= document.getElementById('TargetRecID').value;
	
	var SORecID	 	= document.getElementById('SORecID').value;
	//alert(HeaderRecID);
	
	if(ModalCustomerSegmentRecID=='')
	{
		toastr.error("Select Customer Segment");
	}
	else if(TargetTypeRecID=='')
	{
		toastr.error("Select Target Type");
	}
	else if(SORecID=='')
	{
		toastr.error("Select SO ");
	}
	else
	{
		if(TargetTypeRecID==1)
		{
			document.getElementById('ChildModalTable').style.visibility='visible';
			document.getElementById('ChildModalTable2').style.visibility='hidden';
		}
		
		if(TargetTypeRecID==2)
		{
			document.getElementById('ChildModalTable2').style.visibility='visible';	
			document.getElementById('ChildModalTable').style.visibility='hidden';
		}
	//	CheckDuplicateTargetHeader(TargetRecID);
		DisplayModalDataTable('','',1);
	}
}




/****************************************************************************/

function updateInput(value,j,TargetHeaderRecID,TargetTypeRecID,CustomerSegmentRecID,ProductSegmentRecID,monthnumber) {  
 //   document.getElementById('MainAmountVal'+j).value = ish;  
 
 var SORecID	 	= document.getElementById('SORecID').value;
 
	if(TargetTypeRecID==1)
	{
		$.ajax({
				url:'SaveTargetModalChildTemp.php',
				type:'GET',
				data:{TargetAmount:value,TargetChildTempRecID:j,TargetHeaderRecID:TargetHeaderRecID,TargetTypeRecID:TargetTypeRecID,CustomerSegmentRecID:CustomerSegmentRecID,SORecID:SORecID,ProductSegmentRecID:ProductSegmentRecID,monthnumber:monthnumber},
				dataType:'json',
				
				success:function(data){
					
					//var TotalAmount= data[1].TotalAmount;
					
					var SegmentTotalAmount= data[1].SegmentTotalAmount;
					/*var GrandTotal= data[3].GrandTotal;
					var OtherCustomerSegmentTotalAmount= data[2].OtherCustomerSegmentTotalAmount;
					if(OtherCustomerSegmentTotalAmount==undefined)
					{
					  OtherCustomerSegmentTotalAmount=0.00;	
					}*/
					//var GrandTotal=parseInt(TotalAmount)+parseInt(OtherCustomerSegmentTotalAmount);
				//	var GrandTotalDecimal =GrandTotal.toFixed(2);
					//var x= data;
					//alert(SegmentTotalAmount);
					
					/*document.getElementById('LABEL'+ProductSegmentRecID).innerHTML=TotalAmount;
					document.getElementById('OtherCustSegLABEL'+ProductSegmentRecID).innerHTML=OtherCustomerSegmentTotalAmount;
					document.getElementById('GrandTotalLABEL'+ProductSegmentRecID).innerHTML=GrandTotal;
					*/
					document.getElementById('LabelCOL'+monthnumber+''+j).value=SegmentTotalAmount;
			},
			complete: function (data) {
			//	toastr.success("Done!","",{"closeButton": true,"positionClass" :'toast-top-center'});
			 
			 },
				error:function(jxhr){
				alert(jxhr.responseText);
		
			}
			}); 
	}
	else
	{
		$.ajax({
				url:'SaveReagentTargetModalChildTemp.php',
				type:'GET',
				data:{TargetAmount:value,TargetChildTempRecID:j,TargetHeaderRecID:TargetHeaderRecID,TargetTypeRecID:TargetTypeRecID,CustomerSegmentRecID:CustomerSegmentRecID,SORecID:SORecID,ProductSegmentRecID:ProductSegmentRecID,monthnumber:monthnumber},
				dataType:'json',
				
				success:function(data){
					/*
					var TotalAmount=data[1].TotalAmount;
					var GrandTotal= data[3].GrandTotal;
					var OtherCustomerSegmentTotalAmount= data[2].OtherCustomerSegmentTotalAmount;
					if(OtherCustomerSegmentTotalAmount==undefined)
					{
					  OtherCustomerSegmentTotalAmount=0.00;	
					}
					document.getElementById('LABEL'+ProductSegmentRecID).innerHTML=TotalAmount;
					document.getElementById('OtherCustSegLABEL'+ProductSegmentRecID).innerHTML=OtherCustomerSegmentTotalAmount;
					document.getElementById('GrandTotalLABEL'+ProductSegmentRecID).innerHTML=GrandTotal;
					*/
					
					
					
				/*	var MXPAmount= data[1].TotalMXPAmount;
					var SDAmount= data[2].TotalSDAmount;
					var GrandTotalx= data[3].ReagentGrandTotal;
					
					//alert(GrandTotalx);
					document.getElementById('MXPLABEL'+MonthRecID).innerHTML=MXPAmount;
					document.getElementById('SDLABEL'+MonthRecID).innerHTML=SDAmount;
					document.getElementById('GrandLABEL'+MonthRecID).innerHTML=GrandTotalx;*/
			},
			complete: function (data) {
			//	toastr.success("Done!","",{"closeButton": true,"positionClass" :'toast-top-center'});
			 
			 },
				error:function(jxhr){
				alert(jxhr.responseText);
		
			}
			}); 
	}
}  

function AddModalEditedRecordsInChild()
{
	//alert(ModalDistributorRecID);
	
	
	var TargetTypeRecID		 			= document.getElementById('TargetTypeRecID').value;
	
	
			
					$.ajax({
						url:'SaveTargetModalChild.php',
						type:'post',
						data:{TargetTypeRecID:TargetTypeRecID},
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
							
	ModalSearchBtnFunction();
}

function OnModalClose()
{
	//var TargetRecID	= document.getElementById('TargetRecID').value.trim();
	//var Edit			= document.getElementById('Edit').value.trim();
	
	window.location.href = 'TargetView.php'; //?Edit='+Edit+'&TargetRecID='+TargetRecID+'&BtnType=
	//$("#RetailSalePage").submit();
	/*ModalResetBtnFunction();
	MainChildDataTableLoad();*/
}

$("#largeModal").on("hide.bs.modal", function () {
	OnModalClose();
});



$("#ModalCustomerRecID").change(function(){
	// $('#CustomerSegmentRecID').find('option').remove().end();
	 //$('#CustomerSubSegmentRecID').find('option').remove().end(); //clear the customer ddl
	// $('#StateRecID').find('option').remove().end();
	 //$('#DistrictRecID').find('option').remove().end();
	
	
 	 var custid = $(this).find("option:selected").attr('value'); // returns value
	
    //do the ajax call
    $.ajax({
        url:'getCustomerDetailsOnCustomerChange.php',
        type:'GET',
        data:{ModalCustomerRecID:custid},
        dataType:'json',
        cache:false,
        success:function(data){
	
		//data=JSON.parse(data); //no need if dataType is set to json
		var dl = document.getElementById('CustomerSegmentRecID');  	
		var d2 = document.getElementById('CustomerSubSegmentRecID');  	
		var d3 = document.getElementById('StateRecID');  	
		var d4 = document.getElementById('DistrictRecID');  	
				 
		for(var c=0;c<data.length;c++)
		{ 
			if(data[c].CustomerSegmentRecID!=0)
			{
				document.getElementById('CustomerSegmentRecID').value= data[c].CustomerSegmentRecID;
				/*var option = document.createElement('option');
				option.value = data[c].CustomerSegmentRecID;
				option.text  = data[c].CustomerSegment;                    
				dl.appendChild(option);*/
			}
			else
			{
				document.getElementById('CustomerSegmentRecID').value='';	
			}
			
			if(data[c].CustomerSubSegmentRecID!=0)
			{
				document.getElementById('CustomerSubSegmentRecID').value= data[c].CustomerSubSegmentRecID;
				/*	var option2 = document.createElement('option');
					option2.value = data[c].CustomerSubSegmentRecID;
					option2.text  = data[c].CustomerSubSegmentName;                         
					d2.appendChild(option2);
					*/
			}
			else
			{
				document.getElementById('CustomerSubSegmentRecID').value='';
			}
			
			if(data[c].StateRecID!=0)
			{
				document.getElementById('StateRecID').value= data[c].StateRecID;				
			/*	var option3 = document.createElement('option');
				option3.value = data[c].StateRecID;
				option3.text  = data[c].StateName;
				d3.appendChild(option3);*/
			}
			else
			{
				document.getElementById('StateRecID').value= '';
			}
			
			if(data[c].DistrictRecID!=0)
			{
				document.getElementById('DistrictRecID').value= data[c].DistrictRecID;
			/*	var option4 = document.createElement('option');
				option4.value = data[c].DistrictRecID;
				option4.text  = data[c].DistrictName;
				d4.appendChild(option4);
			*/
			}
			else
			{
				document.getElementById('DistrictRecID').value='';	
			}
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
	
});




/*
$("#CustomerSegmentRecID").change(function(){
	 $('#CustomerSubSegmentRecID').find('option').remove().end(); //clear the customer ddl
	 
	
	 
 	 var custsegid = $(this).find("option:selected").attr('value'); // returns value
	
    //do the ajax call
    $.ajax({
        url:'getSubSegmentOnCustSeg.php',
        type:'GET',
        data:{CustomerSegmentRecID:custsegid},
        dataType:'json',
        cache:false,
        success:function(data){
	
		//data=JSON.parse(data); //no need if dataType is set to json
		var dl = document.getElementById('CustomerSubSegmentRecID');  	
				 
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			option.value = data[c].SRecID;
			option.text  = data[c].SubSegName;
			                         
			dl.appendChild(option);
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
	
});

$("#StateRecID").change(function(){
	 $('#DistrictRecID').find('option').remove().end(); //clear the customer ddl


 	 var stateid = $(this).find("option:selected").attr('value'); // returns value
	
    //do the ajax call
    $.ajax({
        url:'getDistrictOnCustomer.php',
        type:'GET',
        data:{State:stateid},
        dataType:'json',
        cache:false,
        success:function(data){
	
		//data=JSON.parse(data); //no need if dataType is set to json
		var ddl = document.getElementById('DistrictRecID');  	
				 
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			option.value = data[c].DRecID;
			option.text  = data[c].DistrictName;
			                         
			ddl.appendChild(option);
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
	
});

*/
/*
function HideShowMachineSummaryTable(value,TargetType)
{
	if(TargetType==1)
	{
		if(value==1)
		{
			document.getElementById('ChildModalSummaryTablediv').style.display='block';
			document.getElementById('toggleup').style.display='inline';
			document.getElementById('toggledown').style.display='none';
			
		
			
		}
		else
		{
			document.getElementById('ChildModalSummaryTablediv').style.display='none';
			document.getElementById('toggleup').style.display='none';
			document.getElementById('toggledown').style.display='inline';
			
		
		}
		
	}
	else
	{
		if(value==1)
		{
			document.getElementById('ChildModalSummaryTable2div').style.display='block';
			document.getElementById('Reagenttoggleup').style.display='block';
			document.getElementById('Reagenttoggledown').style.display='none';
		}
		else
		{
			document.getElementById('ChildModalSummaryTable2div').style.display='none';
			document.getElementById('Reagenttoggleup').style.display='none';
			document.getElementById('Reagenttoggledown').style.display='block';
		}	
	}
}
*/
/*
$("#ModalCustomerRecID").change(function(){
 	 var id = $(this).find("option:selected").attr('value'); // returns value
	 console.log(id);
	 if(id!='')
	 {
		document.getElementById('ModalCustomerChk').checked = true; 
	 }
	 else
	 {
		 document.getElementById('ModalCustomerChk').checked = false; 

	 }
});
*/

/*function CheckDuplicateTargetHeader(TargetRecID)
{
	//check combination in main child table
	alert(TargetRecID);
	var HeaderRecID = TargetRecID
	var LoggedInUser	= document.getElementById('LoggedInUser').value.trim();
	
	var FinYear	= document.getElementById('FinYear').value.trim();
	
	var LoggedINRegionRecID			= document.getElementById('LoggedINRegionRecID').value.trim();
	var LoggedINTerritoryRecID		= document.getElementById('LoggedINTerritoryRecID').value.trim();
	var LoggedINHeadquarterRecID	= document.getElementById('LoggedINHeadquarterRecID').value.trim();
	
	$.ajax({
		url:'CheckTargetDuplication.php',
		type:'GET',
		data:{FinYear:FinYear,LoggedINRegionRecID:LoggedINRegionRecID,LoggedINTerritoryRecID:LoggedINTerritoryRecID,LoggedINHeadquarterRecID:LoggedINHeadquarterRecID},
		dataType:'json',
		cache:false,
		success:function(data){
			
		for(var c=0;c<data.length;c++)
		{ 
			var DuplicateCountVal = data[c].DuplicateCount;	
			
			if(DuplicateCountVal>0)
			{
				toastr.error('Record present for Year,Region,Territory,HQ');
			}
			else
			{	
				//Save record in child
				//MainChildSaveInChild(mainchildid,ival);
				//window.location.href = 'TargetCheckRouting.php?TargetRecID=&Edit=&BtnType=New'; //?Edit='+Edit+'&TargetRecID='+TargetRecID+'&BtnType=
				DisplayModalDataTable('','',HeaderRecID,1);
			}
		}
	},
	complete: function (data) {
      
     },
		error:function(jxhr){
		alert(jxhr.responseText);
	}
	});
}
*/

/*
function tabchange(tabvalue)
{
	var TargetTypeRecID			= document.getElementById('TargetTypeRecID').value;
	 var ActiveTabValueX = $('#ActiveTabValue').val();
	// alert('tabchange:' +ActiveTabValue);
	if(TargetTypeRecID==1)
	{
		if(ActiveTabValueX==1)
		{
			//$("#ChildModalTableDiv").show();
			document.getElementById('ChildModalTableDiv').style.display='inherit';
			document.getElementById('GrandTotalChildModalTablediv').style.display='inherit';
			document.getElementById('ChildModalSummaryTablediv').style.display='none';
			
			document.getElementById('ChildModalTable2Div').style.display='none';
			document.getElementById('GrandTotalReagentChildModalTablediv').style.display='none';
			document.getElementById('ChildModalSummaryTable2div').style.display='none';
			document.getElementById('ActiveTabValue').value=1;
			
			
		}
		
		if(ActiveTabValueX==2)
		{
			document.getElementById('ChildModalTableDiv').style.display='none';
			document.getElementById('GrandTotalChildModalTablediv').style.display='none';
			document.getElementById('ChildModalSummaryTablediv').style.display='inherit';
			
			document.getElementById('ChildModalTable2Div').style.display='none';
			document.getElementById('GrandTotalReagentChildModalTablediv').style.display='none';
			document.getElementById('ChildModalSummaryTable2div').style.display='none';
			document.getElementById('ActiveTabValue').value=2;
			
			
		}
	}
	
	if(TargetTypeRecID==2)
	{
		if(ActiveTabValueX==1)
		{
			document.getElementById('ChildModalTableDiv').style.display='none';
			document.getElementById('GrandTotalChildModalTablediv').style.display='none';
			document.getElementById('ChildModalSummaryTablediv').style.display='none';
			
			document.getElementById('ChildModalTable2Div').style.display='inherit';
			document.getElementById('GrandTotalReagentChildModalTablediv').style.display='inherit';
			document.getElementById('ChildModalSummaryTable2div').style.display='none';
			document.getElementById('ActiveTabValue').value=1;
			
		}
		
		if(ActiveTabValueX==2)
		{
			document.getElementById('ChildModalTableDiv').style.display='none';
			document.getElementById('GrandTotalChildModalTablediv').style.display='none';
			document.getElementById('ChildModalSummaryTablediv').style.display='none';
			
			document.getElementById('ChildModalTable2Div').style.display='none';
			document.getElementById('GrandTotalReagentChildModalTablediv').style.display='none';
			document.getElementById('ChildModalSummaryTable2div').style.display='block';
			document.getElementById('ActiveTabValue').value=2;
			//alert('R Summary');
			
		}
	}
	
	
}

*/
