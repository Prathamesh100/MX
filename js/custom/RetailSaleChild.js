// JavaScript Document
var EditMode = 0;

$(document).ready(function() {				   
	var BtnType 		= $('#BtnType').val();
	var LogDes 			= $('#LogInDesignationRecID').val();
	var totalChildRow 	= $('#totalChildRow').val();
	
	MainChildDataTableLoad();
	
	if(((LogDes==3 && totalChildRow<=0) && (BtnType=='New' || BtnType=='Edit')) || ((LogDes==3) && (BtnType=='AddP')))
	{
		$('#largeModal').modal('show');
		$("#largeModal").appendTo("body");
		DisplayModalDataTable('','');
	}
	
});

function openModal()
{
	$("#largeModal").appendTo("body");
	DisplayModalDataTable('','');
}

function FilterResetFunc()
{
	document.getElementById('FilDistributorRecID').selectedIndex 	= 0;
	document.getElementById('FilProductSegmentRecID').selectedIndex = 0;
	document.getElementById('FilInvoiceNo').value		 			= '';
	document.getElementById('FilProductRecID').selectedIndex 		= 0;
	MainChildDataTableLoad();
}




function MainChildDataTableLoad()
{
	var RetailSaleRecID			= document.getElementById('RetailSaleRecID').value.trim();
	var FilDistributorRecID		= document.getElementById('FilDistributorRecID').value.trim();
	var FilProductSegmentRecID	= document.getElementById('FilProductSegmentRecID').value.trim();
	var FilInvoiceNo	 		= document.getElementById('FilInvoiceNo').value.trim();
	var FilProductRecID			= document.getElementById('FilProductRecID').value.trim();
	var Edit					= document.getElementById('Edit').value.trim();
	
	$('#ChildMainTable').DataTable( {
		scrollCollapse: true,
		destroy:true,
		processing: true,
		"order": false,
		"sDom": "<'row mb-1'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6 center'p>>",
		renderer: 'bootstrap',
		"select": {style: 'single'},
		columns: [
					{class: "Viewtd resultstdleft", width: "10%" },
					{class: "Viewtd resultstdleft", width: "8%" },
					{class: "Viewtd resultstdleft", width: "10%" },
					{class: "Viewtd resultstdleft" , width: "16%"},
					{class: "Viewtd resultstdright", width: "6%" },
					{class: "Viewtd resultstdright", width: "6%" },
					{class: "Viewtd resultstdright", width: "6%" },
					{class: "Viewtd resultstdleft" , width: "6%"},
					
					{class: "Viewtd resultstdright", width: "8%" },
					{class: "Viewtd resultstdright", width: "8%" },
					{class: "Viewtd resultstdcenter", width: "8%" }
					
				  ],
		ajax:{
				url :"getRetailSaleChild.php", // json datasource
				type: "post",  // method  , by default get
				data:{RetailSaleRecID:RetailSaleRecID,FilDistributorRecID:FilDistributorRecID,FilProductSegmentRecID:FilProductSegmentRecID,FilInvoiceNo:FilInvoiceNo,FilProductRecID:FilProductRecID,Edit:Edit},
				
				error: function(jxhr){ // error handling
				alert(jxhr.responseText);
					$(".history-grid-error").html("");
					$(".datatable").append('<tbody class="history-grid-error"><tr><th colspan="5" style="text-align:left">No data found in the server</th></tr></tbody>');					 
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
function DisplayModalDataTable(FocusFieldid,Focusival)
{
	var RetailSaleRecID			= document.getElementById('RetailSaleRecID').value.trim();
	var ModalDistributorRecID	= document.getElementById('ModalDistributorRecID').value.trim();
	var ModalProductSegmentRecID= document.getElementById('ModalProductSegmentRecID').value.trim();
	var ModalInvoiceNo 			= document.getElementById('ModalInvoiceNo').value.trim();
	var ModalProductText		= document.getElementById('ModalProductText').value.trim();
	//alert(ModalInvoiceNo);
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
		scrollCollapse: true,
		destroy:true,
		processing: true,
		"order": false,
		"iDisplayStart": StartRow,
		"iDisplayLength": TotalLength,
		"sDom": "<'row mb-1'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6 center'p>>",
		renderer: 'bootstrap',
		"select": {style: 'single'},
		columns: [
					{class: "Viewtd resultstdleft", width: "7%" },
					{class: "Viewtd resultstdleft", width: "8%" },
					{class: "Viewtd resultstdleft", width: "12%" },
					{class: "Viewtd resultstdleft", width: "5%" },
					{class: "Viewtd resultstdright", width: "8%" },
					{class: "Viewtd resultstdright", width: "7%" },
					{class: "Viewtd resultstdright", width: "7%" },
					{class: "Viewtd resultstdright", width: "7%" },
					{class: "Viewtd resultstdright", width: "7%" },
					{class: "Viewtd resultstdcenter", width: "10%" }
					
				  ],
		ajax:{
				url :"getRetailSaleModalChild.php", // json datasource
				type: "post",  // method  , by default get
				data:{RetailSaleRecID:RetailSaleRecID,ModalDistributorRecID:ModalDistributorRecID,ModalProductSegmentRecID:ModalProductSegmentRecID,ModalInvoiceNo:ModalInvoiceNo,ModalProductText:ModalProductText},
				
				
				error: function(jxhr){ // error handling
				alert(jxhr.responseText);
					$(".history-grid-error").html("");
					$(".datatable").append('<tbody class="history-grid-error"><tr><th colspan="9" style="text-align:left">No data found in the server</th></tr></tbody>');					 
					$(".datatable_processing").css("display","none");
					
				}
				
			},
		serverSide: true,
		paging: true,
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
	
	//editable textbox for packsize
	var TmpHeaderid					= document.getElementById('RetailSaleRecID').value.trim();
	var ModalDistributorRecID 		= document.getElementById('ModalDistributorRecID').value;
	var ModalInvoiceNo 				= document.getElementById('ModalInvoiceNo').value;
	var ModalProductSegmentRecID 	= document.getElementById('ModalProductSegmentRecID').value;
	var ModalProductText 			= document.getElementById('ModalProductText').value;
	//alert(ModalDistributorRecID);
	$.ajax({
		url:'getModalChildCount.php',
		type:'GET',
		data:{TmpHeaderid:TmpHeaderid,distid:ModalDistributorRecID,invoice:ModalInvoiceNo,psid:ModalProductSegmentRecID,product:ModalProductText},
		dataType:'json',
		cache:false,
		success:function(data){
		
		if(data['TempCount']==undefined)
		{
			var x=0;
		}
		else
		{
			var	x=data['TempCount'];
		}
		//alert(x);
				for(var c=0;c<x;c++)
				{ 
					var qtyval		= document.getElementById('ModalQuantity'+c).value.trim();
			
					var MUnitSaleAllowed = document.getElementById('ModalUnitSaleAllowedVal'+c).value.trim();
			
					var MListPrice = document.getElementById('ModalListPriceVal'+c).value.trim();
					var MPackSizeMaster = document.getElementById('ModalPacksizeMasterVal'+c).value.trim();
			
					var MPackSizeEntered = document.getElementById('ModalPackSizeVal'+c).value.trim();
					
					if(qtyval==1 && MUnitSaleAllowed==1)
					{
						document.getElementById('ModalPackSizelblVal'+c).style.display= 'none';
						document.getElementById('ModalPackSizeVal'+c).style.display= 'inline';
							
						var NR= (parseFloat(MListPrice)*parseFloat(MPackSizeEntered))/parseFloat(MPackSizeMaster);
						 document.getElementById('ModalNR'+c).value = NR;
					}
					else
					{
						document.getElementById('ModalPackSizelblVal'+c).innerHTML= MPackSizeMaster;
						document.getElementById('ModalPackSizelblVal'+c).style.display= 'inline';
						document.getElementById('ModalPackSizeVal'+c).style.display= 'none';
					}
	
					
			
				}
		},
		
		}); 
}
/**************************************************************************************************************************/

/*****************************Edit Retail sale child Details **************************************************/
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
		
		
		document.getElementById(savebutton).style.display 		= "inline";
		document.getElementById(cancelbutton).style.display 	= "inline";
		
		CalMainAmt(ID);
	}
}
/*****************************************************************************************/



/************************************Cancel Retail Sale Child Details************************************/
function MainChildCancelFunc()
{
	EditMode = 0;
	MainChildDataTableLoad();
}
/******************************************************************************************************/



/********************Delete Retail sale Child details*******************************************************/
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
/**********************************************************************************************/

/************Validate Retail Sale child edit ************************************************/
function ValidateMainChildEditedData(mainchildid,ival,primarysaleqty,qtysold,rsqty,rsps)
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
/*******************************************************************************************************/


/****************Check Duplication of Retail Sale Child Details******************************************/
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

/****************************************************************************************************/


/*************Save Retail Sale Child details**********************************************************/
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
/***********************************************************************************************************/



/****************************Retail Sale Modal Reset********************************************************/

function ModalResetBtnFunction()
{
	document.getElementById('ModalDistributorRecID').selectedIndex 		= 0;
	document.getElementById('ModalProductSegmentRecID').selectedIndex 	= 0;
	document.getElementById('ModalInvoiceNo').selectedIndex				= 0;
	document.getElementById('ModalProductText').value 					= '';
	
	document.getElementById('ModalDistributorChk').checked = false; 
	$('#ModalInvoiceNo').trigger('change');
	document.getElementById('ModalProductSegmentChk').checked = false; 
	document.getElementById('ModalProductChk').checked = false; 
	//$('#ModalProductSegmentRecID').trigger('change');
	
	DisplayModalDataTable('','');
}

/****************************************************************************************/

/*************** Retail Sale Modal Search *********************************************/
function ModalSearchBtnFunction()
{
	var ModalDistributorRecID 	= document.getElementById('ModalDistributorRecID').value.trim();
	var ModalProductSegmentRecID= document.getElementById('ModalProductSegmentRecID').value.trim();
	var ModalInvoiceNo 			= document.getElementById('ModalInvoiceNo').value.trim();
	var ModalProductText 		= document.getElementById('ModalProductText').value.trim();
	
//	alert(ModalInvoiceNo);
	if(ModalDistributorRecID=='')
	{
		toastr.error("Select Distributor");
	}
	else if(ModalInvoiceNo=='')
	{
		toastr.error("Select Invoice No");
	}
	else
	{
		DisplayModalDataTable('','');
	}
}




/****************************************************************************/


function OnModalClose()
{
	var RetailSaleRecID	= document.getElementById('RetailSaleRecID').value.trim();
	var Edit			= document.getElementById('Edit').value.trim();
	
	window.location.href = 'RetailSaleChild.php?Edit='+Edit+'&RetailSaleRecID='+RetailSaleRecID+'&BtnType=';
	//$("#RetailSalePage").submit();
	/*ModalResetBtnFunction();
	MainChildDataTableLoad();*/
}

$("#largeModal").on("hide.bs.modal", function () {
	OnModalClose();
});


$("#ModalDistributorRecID").change(function(){
 	 var id = $(this).find("option:selected").attr('value'); // returns value
	 
	 if(id!='')
	 {
		document.getElementById('ModalDistributorChk').checked = true; 
	 }
	 else
	 {
		 document.getElementById('ModalDistributorChk').checked = false; 
	 }
});

$("#ModalProductSegmentRecID").change(function(){
 	 var id = $(this).find("option:selected").attr('value'); // returns value
	 
	 if(id!='')
	 {
		document.getElementById('ModalProductSegmentChk').checked = true; 
	 }
	 else
	 {
		 document.getElementById('ModalProductSegmentChk').checked = false; 
	 }
});



$("#ModalInvoiceNo").change(function(){
 	 var Invoiceid = $(this).find("option:selected").attr('value');  // returns value
	// document.getElementById('ModalProductSegmentChk').checked = false; 
	 //document.getElementById('ModalProductChk').checked = false; 
	 
	 if(Invoiceid!='')
	 {
		document.getElementById('ModalInvoiceNoChk').checked = true; 
	 }
	 else
	 {
		 document.getElementById('ModalInvoiceNoChk').checked = false; 
	 }
});

$('#ModalProductText').on('input',function(e){
 	 var id = $(this).val(); // returns value
	 
	 if(id!='')
	 {
		document.getElementById('ModalProductChk').checked = true; 
	 }
	 else
	 {
		 document.getElementById('ModalProductChk').checked = false; 
	 }
});


function ResetModalRowValue(tmprecid,ival)
{
	var tmprecid 	= tmprecid;
	var ival		= ival;
	
	document.getElementById('ModalQuantity'+ival).value = '';
	document.getElementById('ModalNR'+ival).value 		= '';
	document.getElementById('ModalAmount'+ival).value 		= '';
	
	
	var nrval = '';
	CheckDuplicateComboOnModalChild(tmprecid,ival,nrval,'reset');
}


function CallModalRowPlusCheck(tmprecid,ival)
{
	var nrval 	= 0;
	CheckDuplicateComboOnModalChild(tmprecid,ival,nrval,'plus');
}

function CallModalNRValChangeCheck(tmprecid,ival)
{
	var nrval 	= document.getElementById('ModalNR'+ival).value.trim();
	
/*	var OldModalNRVal	=document.getElementById('OldModalNRVal'+ival).value.trim();
	var ModalPacksizeMasterVal	=document.getElementById('ModalPacksizeMasterVal'+ival).value.trim();
	
	var ModalPackSizeVal	=document.getElementById('ModalPackSizeVal'+ival).value.trim();
	
	NRVal = (parseFloat(OldModalNRVal)/parseFloat(ModalPacksizeMasterVal))*parseFloat(ModalPackSizeVal);
	SaveModalChildValuesInTemp('ModalNR',NRVal,tmprecid,ival);
	DisplayModalDataTable('ModalNR',ival);
	*/
	CheckDuplicateComboOnModalChild(tmprecid,ival,nrval,'change');
}


function CheckDuplicateComboOnModalChild(tmprecid,ival,nrval,type)
{
	var tmprecid 	= tmprecid;
	var ival 		= ival;
	
	$.ajax({
		url:'CheckDuplicateCombinationModal.php',
		type:'GET',
		data:{tmprecid:tmprecid,nrval:nrval},
		dataType:'json',
		cache:false,
		success:function(data){
			
		for(var c=0;c<data.length;c++)
		{ 
			var DuplicateCountVal = data[c].DuplicateCount;	
			
			if(DuplicateCountVal>0)
			{
				toastr.error('Record present for Distributor,Product,NR!','',{"closeButton": true,'positionClass' :'toast-top-center'});
			}
			else
			{	
				if(type=='plus')
				{
					PlusModalRowValue(tmprecid,ival);
				}
				else if(type=='change' || type=='reset')
				{
					if(type=='reset')
					{
						document.getElementById('ModalNR'+ival).value = '';
						
					}
					SaveModalQtyInTemp(tmprecid,ival);
					SaveModalPackSizeInTemp(tmprecid,ival);
					SaveModalNRInTemp(tmprecid,ival);	
					SaveModalAmountInTemp(tmprecid,ival);	
				}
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



function SaveModalChildValuesInTemp(Fieldid,FieldVal,tmprecid,ival)
{
	//alert(Fieldid);
	//alert(FieldVal);
	//do the ajax call
	$.ajax({
		url:'SaveRetailSaleModalChildInTmp.php',
		type:'GET',
		data:{Fieldid:Fieldid,FieldVal:FieldVal,tmprecid:tmprecid},
		dataType:'json',
		cache:false,
		success:function(data){
	},
		error:function(jxhr){
		alert(jxhr.responseText);

	},
	complete:function(){
		CalculateNRValuesInTemp(tmprecid,ival);
		CalculateAmountValuesInTemp(tmprecid,ival);
	}
	}); 
}


function SaveModalQtyInTemp(tmprecid,ival)
{
	var QtyVal = document.getElementById('ModalQuantity'+ival).value.trim();
	//var NRVal = document.getElementById('ModalNR'+ival).value.trim();
	
	SaveModalChildValuesInTemp('ModalQuantity',QtyVal,tmprecid,ival);
	//DisplayModalDataTable('ModalQuantity',ival);	
}

function SaveModalPackSizeInTemp(tmprecid,ival)
{
	var QtyVal = document.getElementById('ModalQuantity'+ival).value.trim();
	var UnitSaleAllowed = document.getElementById('ModalUnitSaleAllowedVal'+ival).value.trim();
	
	var PackSizeVal = document.getElementById('ModalPackSizeVal'+ival).value.trim();
	
	if(QtyVal==1 && UnitSaleAllowed==1)
	{
		SaveModalChildValuesInTemp('ModalPackSizeVal',PackSizeVal,tmprecid,ival);	
	}
	/*else
	{
		SaveModalChildValuesInTemp('ModalPackSizelblVal',QtyVal,tmprecid,ival);	
	}*/
	//var NRVal = document.getElementById('ModalNR'+ival).value.trim();
	
	
	//DisplayModalDataTable('ModalQuantity',ival);	
}

function SaveModalNRInTemp(tmprecid,ival)
{
	var NRVal = document.getElementById('ModalNR'+ival).value.trim();
	var OldModalNRVal	=document.getElementById('OldModalNRVal'+ival).value.trim();
	var ModalPacksizeMasterVal	=document.getElementById('ModalPacksizeMasterVal'+ival).value.trim();
	
	var ModalPackSizeVal	=document.getElementById('ModalPackSizeVal'+ival).value.trim();
	
var	NR = ((parseFloat(OldModalNRVal)/parseFloat(ModalPacksizeMasterVal))*parseFloat(ModalPackSizeVal));

	NR			= NR.toFixed(2);
	
	var NRVal = NR;
	
	SaveModalChildValuesInTemp('ModalNR',NRVal,tmprecid,ival);
	DisplayModalDataTable('ModalNR',ival);
}

function CalculateAmountValuesInTemp(tmprecid,ival)
{
	var x=tmprecid;
	
	var idval=ival;
	
	var output='';
	 $.ajax({
        url:'CalculateAmount.php',
        type:'GET',
        data:{RecID:x},
        dataType:'json',
		async:true,
        cache:false,
        success:function(data){
		

		var output = data['Amount'];

		var AmtTxt = document.getElementById('ModalAmount'+idval);  	
		AmtTxt.value = output;
		
		
		
		
		return true;	                         
	//alert(AmtTxt.value);
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
}


function CalculateNRValuesInTemp(tmprecid,ival)
{
	var x=tmprecid;
	
	var idval=ival;
	
	var outputNR='';
	 $.ajax({
        url:'CalculateNR.php',
        type:'GET',
        data:{RecID:x},
        dataType:'json',
		async:true,
        cache:false,
        success:function(data){
		
		var outputNR = data['NR'];
	
		var NRTxt = document.getElementById('ModalNR'+idval);  	
		NRTxt.value = outputNR;
		
	
		
		
		
		return true;	                         
	//alert(AmtTxt.value);
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
}



function SaveModalAmountInTemp(tmprecid,ival)
{
	var qtyval		= document.getElementById('ModalQuantity'+ival).value.trim();
	var nrval		= document.getElementById('ModalNR'+ival).value.trim();
	var amtval		= (parseFloat(qtyval)*parseFloat(nrval));
	amtval			= amtval.toFixed(2);
	
	var AmtVal = amtval;
	
	
	SaveModalChildValuesInTemp('ModalAmount',AmtVal,tmprecid,ival);
	DisplayModalDataTable('ModalAmount',ival);
	
	
}

function CalMainAmt(ival) //,primarysaleqty,qtysold,rsqty
{
	/*var TotalQty = primarysaleqty;
	var QtySold  = qtysold;
	var RSQty    = rsqty;
	alert(TotalQty);
	alert(QtySold);
	alert(RSQty);*/
	var qtyval		= document.getElementById('MainQuantityVal'+ival).value.trim();
	var UnitSaleAllowed = document.getElementById('MainUnitSaleAllowedVal'+ival).value.trim();
	
	var ListPrice = document.getElementById('MainListPriceVal'+ival).value.trim();
	var PackSizeMaster = document.getElementById('MainPacksizeMasterVal'+ival).value.trim();
	
	var PackSizeEntered = document.getElementById('MainPackSizeVal'+ival).value.trim();
	
	//alert(qtyval);
	//alert(PackSizeMaster);
	if(qtyval==1 && UnitSaleAllowed==1)
	{
		document.getElementById('MainPackSizelblVal'+ival).style.display= 'none';
		document.getElementById('MainPackSizeVal'+ival).style.display= 'inline';
			
		var NR= (parseFloat(ListPrice)*parseFloat(PackSizeEntered))/parseFloat(PackSizeMaster);
		 document.getElementById('MainNRVal'+ival).value = NR;
	}
	else
	{
		document.getElementById('MainPackSizelblVal'+ival).innerHTML =PackSizeMaster;
		 document.getElementById('MainNRVal'+ival).value=ListPrice;
		document.getElementById('MainPackSizelblVal'+ival).style.display= 'inline';
		
		document.getElementById('MainPackSizeVal'+ival).style.display= 'none';
		
	}
	
		var nrval		= document.getElementById('MainNRVal'+ival).value.trim();
		var amtval		= (parseFloat(qtyval)*parseFloat(nrval));
		amtval			= amtval.toFixed(2);
		
		document.getElementById('MainAmountVal'+ival).value = amtval;
		//document.getElementById('MainNRVal'+ival).focus();
	/*}
	else
	{
	toastr.error("Quantity cannot be greater then Quantity in Primary Sale");
	return false;
	}*/
}


function CalModalAmt(ival)//,primarysaleqty,qtysold
{
	/*var TotalQty = primarysaleqty;
	var QtySold  = qtysold;*/
	var qtyval		= document.getElementById('ModalQuantity'+ival).value.trim();
	
	var MUnitSaleAllowed = document.getElementById('ModalUnitSaleAllowedVal'+ival).value.trim();
	
	var MListPrice = document.getElementById('ModalListPriceVal'+ival).value.trim();
	var MPackSizeMaster = document.getElementById('ModalPacksizeMasterVal'+ival).value.trim();
	
	var MPackSizeEntered = document.getElementById('ModalPackSizeVal'+ival).value.trim();
	
	//alert(qtyval);
	//alert(UnitSaleAllowed);
	if(qtyval==1 && MUnitSaleAllowed==1)
	{
		document.getElementById('ModalPackSizelblVal'+ival).style.display= 'none';
		document.getElementById('ModalPackSizeVal'+ival).style.display= 'inline';
			
		/*var NR= (parseFloat(MListPrice)*parseFloat(MPackSizeEntered))/parseFloat(MPackSizeMaster);
		 document.getElementById('ModalNR'+ival).value = NR;*/
	}
	else
	{
		/*document.getElementById('ModalPackSizelblVal'+ival).innerHTML= MPackSizeMaster;
		document.getElementById('ModalNR'+ival).value=MListPrice;*/
		document.getElementById('ModalPackSizelblVal'+ival).style.display= 'inline';
		document.getElementById('ModalPackSizeVal'+ival).style.display= 'none';
	}
	
	/*var nrval		= document.getElementById('ModalNR'+ival).value.trim();
	var amtval		= (parseFloat(qtyval)*parseFloat(nrval));
	amtval			= amtval.toFixed(2);
	
	document.getElementById('ModalAmount'+ival).value = amtval;*/
	if(qtyval==0)
	{
		toastr.error('Quantity cannot be zero');	
	}
	else if((qtyval==1 && MUnitSaleAllowed==1) && (parseInt(MPackSizeEntered) > parseInt(MPackSizeMaster)))
	{
		toastr.error('Entered PackSize is greater then Packsize in Master');	
	}
	
}

function PlusModalRowValue(tmprecid,ival)
{
	var nrval 	= 0;
	
	//do the ajax call
	$.ajax({
		url:'PlusRetailSaleModalChildInTmp.php',
		type:'GET',
		data:{tmprecid:tmprecid},
		dataType:'json',
		cache:false,
		success:function(data){		
	},
	complete: function (data) {
      ModalSearchBtnFunction();
     },
		error:function(jxhr){
		alert(jxhr.responseText);
	}
	});
}



/**************************Add (Modal value)***************************************************/

function AddModalEditedRecordsInChild()
{
	var TmpHeaderid = document.getElementById('RetailSaleRecID').value;
	//var valid=1;
	var valid = new Array();
// or var arr = [];
	//valid.push('1');

	var ModalDistributorRecID 		= document.getElementById('ModalDistributorRecID').value;
	var ModalInvoiceNo 				= document.getElementById('ModalInvoiceNo').value;
	var ModalProductSegmentRecID 	= document.getElementById('ModalProductSegmentRecID').value;
	var ModalProductText 			= document.getElementById('ModalProductText').value;
	//alert(ModalDistributorRecID);
	$.ajax({
		url:'getModalChildCount.php',
		type:'GET',
		data:{TmpHeaderid:TmpHeaderid,distid:ModalDistributorRecID,invoice:ModalInvoiceNo,psid:ModalProductSegmentRecID,product:ModalProductText},
		dataType:'json',
		cache:false,
		success:function(data){
		
		if(data['TempCount']==undefined)
		{
			var x=0;
		}
		else
		{
			var	x=data['TempCount'];
		}
		
		for(var c=0;c<x;c++)
		{ 
			var qtyval		= document.getElementById('ModalQuantity'+c).value.trim();
	
			var MUnitSaleAllowed = document.getElementById('ModalUnitSaleAllowedVal'+c).value.trim();
			
	
			var MListPrice = document.getElementById('ModalListPriceVal'+c).value.trim();
			var MPackSizeMaster = document.getElementById('ModalPacksizeMasterVal'+c).value.trim();
	
			var MPackSizeEntered = document.getElementById('ModalPackSizeVal'+c).value.trim();
			
			// 
			var MRSPackSizeVal = document.getElementById('ModalRSPackSizeVal'+c).value.trim();
			var MRSQuantityVal = document.getElementById('ModalRSQuantityVal'+c).value.trim();
			var MQuantitySoldVal = document.getElementById('ModalQuantitySoldVal'+c).value.trim();
			var MPrimarySaleQuantityVal = document.getElementById('ModalPrimarySaleQuantityVal'+c).value.trim();
			//
			
			if(qtyval==0)
			{
				toastr.error('Quantity cannot be zero');
				//var valid=0;
				
				valid.push(0);
			}
			else if((qtyval==1 && MUnitSaleAllowed==1) && (parseInt(MPackSizeEntered) > parseInt(MPackSizeMaster)))
			{
				toastr.error('Entered PackSize is greater then Packsize in Master');	
				//var valid=0;
				valid.push(0);
			}
			/////
			else if((qtyval*(MPackSizeEntered)) > (MPrimarySaleQuantityVal-MQuantitySoldVal-MRSQuantityVal))
			{
				toastr.error('Quantity cannot be greater then Total Quantity Present in Primary Sale Master</br></br></br> Total Quantity in PS : '+MPrimarySaleQuantityVal+'</br>Quantity Sold : '+MQuantitySoldVal+'</br>Unposted Quantity : '+MRSQuantityVal);
				valid.push(0);
			}
			//////
			else
			{
				valid.push(1);	
			}
			
	
		}
		//alert(valid);
		//var y=jQuery.inArray(1,valid);
		var y=valid.includes(0);
		//alert(y);
		if(y==false)
		{
			//do the ajax call
				$.ajax({
					url:'SaveRetailSaleModalChildInMainTable.php',
					type:'GET',
					data:{TmpHeaderid:TmpHeaderid},
					dataType:'json',
					cache:false,
					success:function(data){
				},
				complete: function (data) {
				  //toastr.success("Done!","",{"closeButton": true,"positionClass" :'toast-top-center'});
				  toastr.success("Done!","",{"closeButton": true,"positionClass" :'toast-top-center'});
				 
			
					if(!document.getElementById('ModalDistributorChk').checked)
					{
						document.getElementById('ModalDistributorRecID').selectedIndex = 0;
					}
					if((!document.getElementById('ModalInvoiceNoChk').checked) && (document.getElementById('ModalInvoiceNo').value!=''))
					{
						document.getElementById('ModalInvoiceNo').selectedIndex 		=0;
						document.getElementById('ModalProductSegmentRecID').selectedIndex = 0;
						$("#ModalInvoiceNo").trigger("change");
						document.getElementById('ModalProductSegmentChk').checked 		= false; 
						document.getElementById('ModalProductChk').checked 				= false; 
					}
					if(!document.getElementById('ModalProductSegmentChk').checked)
					{
						document.getElementById('ModalProductSegmentRecID').selectedIndex = 0;
					}
					if(!document.getElementById('ModalProductChk').checked)
					{
						$('#ModalProductText').val('');
					}
					
					DisplayModalDataTable('','');
				 },
					error:function(jxhr){
					alert(jxhr.responseText);
			
				}
				}); 
			 }//if close(valid)
			
		},
		error:function(jxhr){
			alert(jxhr.responseText);
	
		}
		}); 
		  
	
	
	//CalModalAmt();
	
}

/***********************************************************************************************/




$("#ModalDistributorRecID").change(function(){
	 $('#ModalInvoiceNo').find('option').remove().end(); //clear the customer ddl
	
	/* var UserOption = new Option('SELECT', '', false, false);
	 window.document.getElementById('ModalInvoiceNo').options.add(UserOption);
	 */
	 var LoggedInUser=document.getElementById('LoggedInUser').value;
	 var MonthRecID=document.getElementById('MonthRecID').value;
 	 var distributorid = $(this).find("option:selected").attr('value'); // returns value
//	alert(distributorid);
    //do the ajax call
    $.ajax({
        url:'getInvoiceNoOnDistributor.php',
        type:'GET',
        data:{Distributor:distributorid,LoggedInUser:LoggedInUser,MonthRecID:MonthRecID},
        dataType:'json',
        cache:false,
        success:function(data){
	
		//data=JSON.parse(data); //no need if dataType is set to json
		var ddl = document.getElementById('ModalInvoiceNo');  	
				 
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			option.value = data[c].RTRecID;
			option.text  = data[c].InvoiceNo;
			                         
			ddl.appendChild(option);
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
	
});




$("#ModalInvoiceNo").change(function(){
	 $('#ModalProductSegmentRecID').find('option').remove().end(); //clear the customer ddl
	
	/* var UserOption = new Option('SELECT', '', false, false);
	 window.document.getElementById('ModalInvoiceNo').options.add(UserOption);
	 */
	 
 	 var invoiceno = $(this).find("option:selected").attr('value'); // returns value
//	alert(distributorid);
    //do the ajax call
    $.ajax({
        url:'getProductSegmentOnInvoiceNo.php',
        type:'GET',
        data:{InvoiceNo:invoiceno},
        dataType:'json',
        cache:false,
        success:function(data){
	
		//data=JSON.parse(data); //no need if dataType is set to json
		var ddl = document.getElementById('ModalProductSegmentRecID');  	
				 
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			option.value = data[c].RTRecID;
			option.text  = data[c].ProductSeg;
			                         
			ddl.appendChild(option);
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
	
});


$("#ModalInvoiceNo").change(function(){
	 $('#ModalProductList').find('option').remove().end(); //clear the customer ddl
	
	/* var UserOption = new Option('SELECT', '', false, false);
	 window.document.getElementById('ModalInvoiceNo').options.add(UserOption);
	 */
	 
 	 var invoiceno = $(this).find("option:selected").attr('value'); // returns value
//	alert(distributorid);
    //do the ajax call
    $.ajax({
        url:'getProductListOnInvoiceNo.php',
        type:'GET',
        data:{InvoiceNo:invoiceno},
        dataType:'json',
        cache:false,
        success:function(data){
	
		//data=JSON.parse(data); //no need if dataType is set to json
		var ddl = document.getElementById('ModalProductList');  	
				 
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			option.text  = data[c].ProductName;
			                         
			ddl.appendChild(option);
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
	
});