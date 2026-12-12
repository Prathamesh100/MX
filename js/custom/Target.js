// JavaScript Document
$(document).ready(function() {
						   
	return RegionTerritoryHQHideShow();					   
						   
});

function OnModalClose()
{
	//var TargetRecID	= document.getElementById('TargetRecID').value.trim();
	//var Edit			= document.getElementById('Edit').value.trim();
	
	window.location.href = 'TargetView.php'; //?Edit='+Edit+'&TargetRecID='+TargetRecID+'&BtnType=
	//$("#RetailSalePage").submit();
	/*ModalResetBtnFunction();
	MainChildDataTableLoad();*/
}

function openModal(HeaderRecID) //
{
	
	if(HeaderRecID=='')
	{
		  $.ajax({
			url:'getTargetHeaderRecID.php',
			type:'GET',
			data:{},
			dataType:'json',
			cache:false,
			success:function(data){
			for(var c=0;c<data.length;c++)
			{	
				var TargetRecID = data[c].TargetRecID;
			}
	
			document.getElementById('HeaderRecID').value=TargetRecID;
		//	alert(TargetRecID);
			$('#largeModal').modal('show');
			$("#largeModal").appendTo("body");
		//	DisplayModalDataTable('','',TargetRecID,0);
		},
			error:function(jxhr){
			alert(jxhr.responseText);
	
		}
		});
	}
	else
	{
		
		$.ajax({
			url:'InsertProductSegmentInTemp.php',
			type:'GET',
			data:{},
			dataType:'json',
			cache:false,
			success:function(data){
			},
			error:function(jxhr){
			alert(jxhr.responseText);
	
		}
		});
		$('#largeModal').modal('show');
		$("#largeModal").appendTo("body");
		
		document.getElementById('HeaderRecID').value=HeaderRecID;
		//DisplayModalDataTable('','',HeaderRecID,0);
	}
}
function RegionTerritoryHQHideShow()
{

	var RegionApplicable = document.getElementById('RegionApplicableHdn').value;
	var TerritoryApplicable = document.getElementById('TerritoryApplicableHdn').value;
	var HeadquarterApplicable = document.getElementById('HeadquarterApplicableHdn').value;
	
	 if(RegionApplicable==1)
	 {
		 document.getElementById('RegionTextDiv').style.display= "block";	
		 document.getElementById('RegionDiv').style.display= "none";
	 }
	 else
	 {
		document.getElementById('RegionDiv').style.display= "block";
		document.getElementById('RegionTextDiv').style.display= "none";
	 }
	 
	 
	  if(TerritoryApplicable==1)
	 {
		 document.getElementById('TerritoryTextDiv').style.display= "block";	 
		 document.getElementById('TerritoryDiv').style.display= "none";
	 }
	 else
	 {
		document.getElementById('TerritoryDiv').style.display= "block";
		document.getElementById('TerritoryTextDiv').style.display= "none";	 
	 }
	 
	 if(HeadquarterApplicable==1)
	 {
		document.getElementById('HeadquarterTextDiv').style.display= "block";
		document.getElementById('HeadquarterDiv').style.display= "none";
	 }
	 else
	 {
		 document.getElementById('HeadquarterTextDiv').style.display= "none";
		 document.getElementById('HeadquarterDiv').style.display= "block";
	 }
}


function RegionChange(RegionID,Terr,Head)
{	
	 if(Head==1)
	 {
		 $('#RegionTerritoryHQRecID').find('option').remove().end(); //clear the customer ddl
	 }
	 
	 if(Terr==1)
	 {
	 $('#TerritoryRecID').find('option').remove().end(); //clear the customer ddl

	 var UserOption = new Option('SELECT', '', false, false);
	 window.document.getElementById('RegionTerritoryHQRecID').options.add(UserOption);
	 
 	 var rgionid = RegionID; //$('#RegionRecID').find("option:selected").attr('value'); // returns value
	
    //do the ajax call
    $.ajax({
        url:'getTerritoryOnEmployee.php',
        type:'GET',
        data:{Region:rgionid},
        dataType:'json',
        cache:false,
        success:function(data){
	
		//data=JSON.parse(data); //no need if dataType is set to json
		var ddl = document.getElementById('TerritoryRecID');  	
				 
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			option.value = data[c].RTRecID;
			option.text  = data[c].TerritoryName;
			                         
			ddl.appendChild(option);
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    });
	}
}


function TerritoryChange(RegionID,TerritoryID,Reg,Head)
{
	 if(Head==1)
	 {
	 $('#RegionTerritoryHQRecID').find('option').remove().end(); //clear the customer ddl
	 var rgionid 	= RegionID;
 	 var terid 		= TerritoryID;//$('#TerritoryRecID').find("option:selected").attr('value'); // returns value
	
    //do the ajax call
    $.ajax({
        url:'getHeadquarterOnEmployee.php',
        type:'GET',
        data:{Region:rgionid,Territory:terid,Reg:Reg},
        dataType:'json',
        cache:false,
        success:function(data){
	
		//data=JSON.parse(data); //no need if dataType is set to json
		var ddl = document.getElementById('RegionTerritoryHQRecID');  	
				 
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			option.value = data[c].HRecID;
			option.text  = data[c].HQName;
			                         
			ddl.appendChild(option);
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
	}

}



/**********************MODAL FORM (GET TABLE DETAILS) ************************************************/
function DisplayModalDataTable(FocusFieldid,Focusival,HeaderRecID,SearchBtn)
{
	var TargetRecID			= HeaderRecID;
	var ModalCustomerRecID	=  document.getElementById('ModalCustomerRecID').value.trim();
	
	var LoggedINRegionRecID			=  document.getElementById('LoggedINRegionRecID').value.trim();
	var LoggedINTerritoryRecID		=  document.getElementById('LoggedINTerritoryRecID').value.trim();
	var LoggedINHeadquarterRecID	=  document.getElementById('LoggedINHeadquarterRecID').value.trim();
	
	var FinYear						=  document.getElementById('FinYear').value.trim();
	
	var TargetTypeRecID				=  document.getElementById('TargetTypeRecID').value.trim();
	
	alert(TargetRecID);
	alert(ModalCustomerRecID);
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
	
	$('#ChildModalTable').DataTable( {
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
				url :"getTargetModalChild.php", // json datasource
				type: "post",  // method  , by default get
				data:{TargetRecID:TargetRecID,ModalCustomerRecID:ModalCustomerRecID,TargetTypeRecID:TargetTypeRecID,FinYear:FinYear,SearchBtn:SearchBtn},
				
				error: function(jxhr){ // error handling
				alert(jxhr.responseText);
					$(".history-grid-error").html("");
					$("#ChildModalTable").append('<tbody class="history-grid-error"><tr><th colspan="27" style="text-align:left">No data found in the server</th></tr></tbody>');					
					$(".datatable_processing").css("display","none");
					
				}
				
				
			},

		columns: [
					{class: "Viewtd resultstdleft", width: "20%" ,"orderable": false },
					{class: "Viewtd resultstdleft", width: "6%" ,"orderable": false },
					{class: "Viewtd resultstdleft", width: "6%" ,"orderable": false},
					{class: "Viewtd resultstdleft", width: "6%","orderable": false },
					{class: "Viewtd resultstdright", width: "6%","orderable": false },
					{class: "Viewtd resultstdright", width: "6%" ,"orderable": false},
					{class: "Viewtd resultstdright", width: "6%","orderable": false },
					{class: "Viewtd resultstdright", width: "6%","orderable": false },
					{class: "Viewtd resultstdright", width: "6%" ,"orderable": false},
					{class: "Viewtd resultstdright", width: "6%" ,"orderable": false},
					{class: "Viewtd resultstdright", width: "6%","orderable": false },
					{class: "Viewtd resultstdright", width: "6%","orderable": false },
					{class: "Viewtd resultstdright", width: "6%","orderable": false },
					{class: "Viewtd resultstdright", width: "6%","orderable": false },
					{class: "Viewtd resultstdright", width: "6%","orderable": false },
					{class: "Viewtd resultstdright", width: "6%","orderable": false },
					{class: "Viewtd resultstdright", width: "6%","orderable": false },
					{class: "Viewtd resultstdright", width: "6%","orderable": false },
					{class: "Viewtd resultstdright", width: "6%","orderable": false },
					{class: "Viewtd resultstdright", width: "6%","orderable": false },
					{class: "Viewtd resultstdright", width: "6%","orderable": false },
					{class: "Viewtd resultstdright", width: "6%","orderable": false },
					{class: "Viewtd resultstdright", width: "6%","orderable": false },
					{class: "Viewtd resultstdright", width: "6%","orderable": false },
					{class: "Viewtd resultstdright", width: "6%","orderable": false },
					{class: "Viewtd resultstdright", width: "6%" ,"orderable": false },
					{class: "Viewtd resultstdright", width: "6%" ,"orderable": false }
					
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
	
	
}
/**************************************************************************************************************************/


function ModalSearchBtnFunction()
{
	//////
	document.getElementById('ChildModalTable').style.visibility='visible';
	/////
	
	var ModalCustomerRecID 	= document.getElementById('ModalCustomerRecID').value.trim();

	var HeaderRecID 	= document.getElementById('HeaderRecID').value;
	var TargetTypeRecID = document.getElementById('TargetTypeRecID').value;
	
	var TargetRecID	 	= document.getElementById('TargetRecID').value;
	//alert(HeaderRecID);
	
	if(ModalCustomerRecID=='')
	{
		toastr.error("Select Customer");
	}
	else if(TargetTypeRecID=='')
	{
		toastr.error("Select Target Type");
	}
	else
	{
		CheckDuplicateTargetHeader(TargetRecID);
		//DisplayModalDataTable('','',HeaderRecID,1);
	}
}



function updateInput(value,j) {  
 //   document.getElementById('MainAmountVal'+j).value = ish;  
	$.ajax({
			url:'SaveTargetModalChildTemp.php',
			type:'GET',
			data:{TargetAmount:value,TargetChildTempRecID:j},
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



function AddModalEditedRecordsInChild()
{
	//alert(ModalDistributorRecID);

		$.ajax({
			url:'SaveTargetModalChild.php',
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

/*********************************************************/
function CheckDuplicateTargetHeader(TargetRecID)
{
	//check combination in main child table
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

/******************************/

function SubmitTarget(TargetRecID,value) {  
 //   document.getElementById('MainAmountVal'+j).value = ish;  
 
 	var TargetRecID=TargetRecID;
	var value=value;
	$.ajax({
			url:'SubmitUnsubmitPostTarget.php',
			type:'GET',
			data:{TargetRecID:TargetRecID,Value:value},
			dataType:'json',
			
			success:function(data){
		},
		complete: function (data) {
		location.reload();
		 
		 },
			error:function(jxhr){
			alert(jxhr.responseText);
	
		}
		}); 
}  

function TargetDownload(ID,SORecID)
{
	location.href='TargetDownload.php?TargetRecID='+ID+'&SORecID='+SORecID;	
}