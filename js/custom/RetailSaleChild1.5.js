// JavaScript Document
var EditMode = 0;

$(document).ready(function() {				   
	var BtnType 		= $('#BtnType').val();
	var LogDes 			= $('#LogInDesignationRecID').val();
	var totalChildRow 	= $('#totalChildRow').val();
	
	MainChildDataTableLoad();
	
	if((((LogDes==3 || LogDes==7 || LogDes==8 || LogDes==9) && totalChildRow<=0) && (BtnType=='New' || BtnType=='Edit')) || ((LogDes==3 || LogDes==7 || LogDes==8 || LogDes==9) && (BtnType=='AddP')))
	{
		$('#largeModal').modal('show');
		$("#largeModal").appendTo("body");
		DisplayModalDataTable('','',0);
	}
	
});

function openModal()
{
	$("#largeModal").appendTo("body");
	DisplayModalDataTable('','',0);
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
function DisplayModalDataTable(FocusFieldid,Focusival,SearchBtn)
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
				data:{RetailSaleRecID:RetailSaleRecID,ModalDistributorRecID:ModalDistributorRecID,ModalProductSegmentRecID:ModalProductSegmentRecID,ModalInvoiceNo:ModalInvoiceNo,ModalProductText:ModalProductText,SearchBtn:SearchBtn},
				
				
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
		if((document.getElementById(MainQuantityVal).value==1) &&(document.getElementById(MainUnitSaleAllowed).value==1))
		{
			document.getElementById(MainPackSizelblVal).style.display 		= "none";
			document.getElementById(MainPackSizeVal).style.display 	= "inline";
		}
		
		document.getElementById(savebutton).style.display 		= "inline";
		document.getElementById(cancelbutton).style.display 	= "inline";
		
		
	}
}
/*****************************************************************************************/



/************************************Cancel Retail Sale Child Details************************************/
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
	

    document.getElementById(editbutton).style.display 		= "inline";
    document.getElementById(deletebutton).style.display 	= "inline";


    document.getElementById(MainQuantityLbl).style.display 	= "inline";
    document.getElementById(MainNRLbl).style.display 		= "inline";
    document.getElementById(MainAmountLbl).style.display 	= "inline";
	document.getElementById(MainPackSizelblVal).style.display 	= "inline";

    document.getElementById(MainQuantityVal).style.display 	= "none";
    document.getElementById(MainNRVal).style.display 		= "none";
    document.getElementById(MainAmountVal).style.display 	= "none";
	 document.getElementById(MainPackSizeVal).style.display = "none";


    document.getElementById(savebutton).style.display 		= "none";
    document.getElementById(cancelbutton).style.display 	= "none";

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
	
	DisplayModalDataTable('','',0);
}

/****************************************************************************************/

/*************** Retail Sale Modal Search *********************************************/
function ModalSearchBtnFunction()
{
	var ModalDistributorRecID 	= document.getElementById('ModalDistributorRecID').value.trim();
	var ModalProductSegmentRecID= document.getElementById('ModalProductSegmentRecID').value.trim();
	var ModalInvoiceNo 			= document.getElementById('ModalInvoiceNo').value.trim();
	var ModalProductText 		= document.getElementById('ModalProductText').value.trim();
	
	//alert(ModalDistributorRecID);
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
		DisplayModalDataTable('','',1);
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


function CalModalAmt(ival,tablename)//,primarysaleqty,qtysold
{
	if(tablename==1)//temp table
    {
        var QtyTxtVal		= 'ModalQuantity'+ival;
        var UnitSaleAllowed = 'ModalUnitSaleAllowed'+ival;

        var QtyValV=$('#'+QtyTxtVal).val().trim();
        var UnitSaleAllowedV=$('#'+UnitSaleAllowed).val().trim();

        if(QtyValV==1 && UnitSaleAllowedV==1)
        {
            document.getElementById('ModalPackSizelblVal'+ival).style.display= 'none';
            document.getElementById('ModalPackSizeVal'+ival).style.display= 'inline';

        }
        else
        {
            document.getElementById('ModalPackSizelblVal'+ival).style.display= 'inline';
            document.getElementById('ModalPackSizeVal'+ival).style.display= 'none';
        }
        
    }
    else
        {
            var QtyTxtVal		= 'MainQuantityVal'+ival;
            var UnitSaleAllowed = 'MainUnitSaleAllowed'+ival;

            var QtyValV=$('#'+QtyTxtVal).val().trim();
            var UnitSaleAllowedV=$('#'+UnitSaleAllowed).val().trim();

            if(QtyValV==1 && UnitSaleAllowedV==1)
            {
                document.getElementById('MainPackSizelblVal'+ival).style.display= 'none';
                document.getElementById('MainPackSizeVal'+ival).style.display= 'inline';

            }
            else
            {
                document.getElementById('MainPackSizelblVal'+ival).style.display= 'inline';
                document.getElementById('MainPackSizeVal'+ival).style.display= 'none';
            }
            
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


	var ModalDistributorRecID 		= document.getElementById('ModalDistributorRecID').value;
	var ModalInvoiceNo 				= document.getElementById('ModalInvoiceNo').value;
	var ModalProductSegmentRecID 	= document.getElementById('ModalProductSegmentRecID').value;
	var ModalProductText 			= document.getElementById('ModalProductText').value;
	//alert(ModalDistributorRecID);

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
					
					DisplayModalDataTable('','',0);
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



function SaveQtyPacksize(tableRecID,ival,tablename,field,Savebtn) // if table name is 0 , save in temp table. if 2 save in child table
{
	if(tablename==1)//temp table
	{
	var QtyTxtVal='ModalQuantity'+ival;
	var NRTxtVal='ModalNR'+ival;
	var AmtVal='ModalAmount'+ival;
    var PackSizeVal=0;
    var PackSizeVal='ModalPackSizeVal'+ival;
    var PackSizeLbl		= "ModalPackSizelblVal"+ival;
     
	
    
	}
	else if(tablename==2)// child table
	{
	var QtyTxtVal='MainQuantityVal'+ival;
	var NRTxtVal='MainNRVal'+ival;
	var AmtVal='MainAmountVal'+ival;
	var PackSizeVal='MainPackSizeVal'+ival;
        
    var MainQuantityLbl	= "MainQuantityLbl"+ival;	
	var MainNRLbl		= "MainNRLbl"+ival;
	var MainAmountLbl	= "MainAmountLbl"+ival;
	var PackSizeLbl		= "MainPackSizelblVal"+ival;
		
	}
	
	
	var QtyValV=$('#'+QtyTxtVal).val().trim();

    
    if(QtyValV==1)
	var PacksizeV=$('#'+PackSizeVal).val().trim();
    else
    var PacksizeV=$('#'+PackSizeLbl).html();
    
   
		$.ajax({
		url:'SaveQtyPackSize.php',
		type:'POST',
		data:{RecID:tableRecID,TableName:tablename,Qtyval:QtyValV,Field:field,SaveCH:Savebtn,Packsizeval:PacksizeV},
		dataType:'json',
		cache:false,
		success:function(data){		
		for(var c=0;c<data.length;c++)
			{ 				
				var status= data[c].status;
				var message= data[c].message;
				var amount=data[c].amount;
				var NR=data[c].NR;
				var PS=data[c].packsize;
				if(status=='Error')
				{
					
					toastr.error(message);
				}
				else if(status=='Success')
				{
					$('#'+AmtVal).val(amount);
					$('#'+NRTxtVal).val(NR);
                    if(tablename==2)// child table
                        {
                        $('#'+MainQuantityLbl).html(QtyValV);
                       // $('#'+NRTxtVal).val(NR);
						$('#'+MainNRLbl).html(NR)
                       // $('#'+AmtVal).val(amount);	
						$('#'+MainAmountLbl).html(amount);
						$('#'+PackSizeVal).val(PS);
						$('#'+PackSizeLbl).html(PS);
                        
                            if(Savebtn==1)
                                {
                                MainChildCancelFunc(ival);
                                }
                        }
				}

			}
	       },
            complete:function(data){
                //ajaxpending=0;
            },
            
            error:function(jxhr,exception){
             //ajaxpending=0;
			//alert('error26 '+jxhr.responseText);
            console.log('error26 '+jxhr.status);
             if (jxhr.status === 0) {
                  console.log('Not connected. Please verify network is connected. 0'); // Not connected. Please verify network is connected.
              } else if (jxhr.status == 404) {
                   console.log(' Requested page not found. [404]'); // Requested page not found. [404]
              } else if (jxhr.status == 500) {
                   console.log('Internal Server Error [500].'); //Internal Server Error [500].
              } else if (exception === 'parsererror') {
                   console.log('Requested JSON parse failed. 1'); // Requested JSON parse failed.
              } else if (exception === 'timeout') {
                   console.log('Time out error. 2'); // Time out error.
              } else if (exception === 'abort') {
                   console.log(' Ajax request aborted.. 3'); // Ajax request aborted.
              } else {
                   console.log(' Uncaught Error . 99'); // Uncaught Error
            }
		}
        });
            
        

}

