// JavaScript Document
$Global = 0;
var packsizecondition = [];
/******************************************************************************/
function openModal()
{
	$("#largeModal").appendTo("body");
	//DisplayModalDataTable('','',0);
}

function OnModalClose()
{
	var PurchaseOrderRecID	= document.getElementById('PurchaseOrderRecID').value.trim();
	var Edit			= document.getElementById('Edit').value.trim();
	
	window.location.href = 'PurchaseOrderChild.php?Edit='+Edit+'&PurchaseOrderRecID='+PurchaseOrderRecID;
	//$("#RetailSalePage").submit();
	/*ModalResetBtnFunction();
	MainChildDataTableLoad();*/
}

$("#largeModal").on("hide.bs.modal", function () {
	OnModalClose();
});

$(document).ready(function() {
var PORecID= document.getElementById('PurchaseOrderRecID').value;
var Edit   = document.getElementById('Edit').value;
var dataTable = $('#PurchaseOrderChild').DataTable( {
					destroy:true,
					processing: true,
					"order": false,
					"sDom": "<'row mb-1'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6 center'p>>",
					renderer: 'bootstrap',
					columns: [
								{className: "resultstdleft" ,width:"6%" },
                                {className: "resultstdleft" ,width:"9%" },
								{className: "resultstdleft" ,width:"6%" },
								{className: "resultstdleft" ,width:"12%" },
								{className: "resultstdleft" ,width:"4%" },
								{className: "resultstdleft" ,width:"4%" },
								{className: "resultstdleft" ,width:"6%" },
                                {className: "resultstdleft" ,width:"6%" },
								{className: "resultstdleft" ,width:"5%" },
								{className: "resultstdleft" ,width:"6%" },
								{className: "resultstdleft" ,width:"6%" },
								{className: "resultstdleft" ,width:"7%" },
								{className: "resultstdleft" ,width:"9%" },
								{className: "resultstdleft" ,width:"11%" }
							
							  ],
					ajax:{
						url:'DisplayPurchaseOrderChild.php',
						type:'post',
						data:{PORecID:PORecID,Edit:Edit},

				
						error: function(){  // error handling
							$(".history-grid-error").html("");
							$("#PurchaseOrderChild").append('<tbody class="history-grid-error"><tr><th colspan="14">No data found in the server</th></tr></tbody>');					 		$("#PurchaseOrderChildTable_processing").css("display","none");

							
						}
						
					},
		serverSide: true,
		paging: true,
		"language": { "emptyTable":  "No data available in table" },
		responsive: true	
				});
});


$("#ProductSegmentText").on('input',function(){
	document.getElementById('PriceList').value='';
	document.getElementById('ProductCodeText').value='';
	document.getElementById('QuantityTxt').value='';
	document.getElementById('DiscountPer').value='';
	document.getElementById('RateTxt').value='';
	document.getElementById('GSTPer').value='';
	document.getElementById('productlbl').value='';
	document.getElementById('listpricelbl').value='';
	document.getElementById('rateinclusiveofgstlbl').value='';
	document.getElementById('packsizelblHdn').value='';
	document.getElementById('amountlbl').value='';
//	document.getElementById('ProductText').value='';
	$('#ProductCodeList').find('option').remove().end(); //clear the customer ddl
	
	//$("#listpricelbl").empty();
	$("#packsizelbl").empty();
	//$("#productlbl").empty();
	 var PurchaseOrderRecID=document.getElementById('PurchaseOrderRecID').value;
 	 var productsegment = document.getElementById('ProductSegmentText').value; // returns value
	//alert(product);
    //do the ajax call
	
	$.ajax({
        url:'getProductCodeCountOnProductSegment.php',
        type:'GET',
        data:{ProductSegment:productsegment,PurchaseOrderRecID:PurchaseOrderRecID},
        dataType:'json',
        cache:false,
        success:function(data){
		for(var c=0;c<data.length;c++)
		{	
			var ProductCodeCount = data[c].ProductCodeCount;
			//alert(ProductCodeCount)
;		}
//alert(productsegment);
		/********************************************************************/
					$.ajax({
						url:'getProductCodeOnProductSegment.php',
						type:'GET',
						data:{ProductSegment:productsegment,PurchaseOrderRecID:PurchaseOrderRecID},
						dataType:'json',
						cache:false,
						success:function(data){
				//alert(data[c].ProductCode);
					//data=JSON.parse(data); //no need if dataType is set to json
					var ddl = document.getElementById('ProductCodeList');  
					

						for(var c=0;c<data.length;c++)
						{ 
							if(ProductCodeCount==1)
							{
								document.getElementById('ProductCodeText').value=data[c].ProductCode;
								var option = document.createElement('option');
								option.text  = data[c].ProductCode;
								ddl.appendChild(option);
								/*******************************************************/
									$("#packsizelbl").empty();
									//$("#listpricelbl").empty();
									document.getElementById('listpricelbl').value='';
									 var PurchaseOrderRecID=document.getElementById('PurchaseOrderRecID').value;
									 var productcode = document.getElementById('ProductCodeText').value; // returns value

										$.ajax({
											url:'getListPriceAndPacksizeOnProductCode.php',
											type:'GET',
											data:{ProductCode:productcode,PurchaseOrderRecID:PurchaseOrderRecID},
											dataType:'json',
											cache:false,
											success:function(data){
									
										//data=JSON.parse(data); //no need if dataType is set to json
										 
										for(var c=0;c<data.length;c++)
										{ 

											$("#packsizelbl").empty();
											//$("#listpricelbl").empty();
											$("#listpricelblHdn").empty();
											$("#packsizelblHdn").empty();
											//$("#productlbl").empty();
											$("#productlblHdn").empty();
											if(productcode!='')
											{
												if(data[c].ProductName==undefined)
												{
													data[c].ProductName='';
												}
												//$("#listpricelbl").append(data[c].ListPrice);
												$("#packsizelbl").append(data[c].PackSize);
											//	$("#productlbl").append(data[c].ProductName);
												document.getElementById('listpricelbl').value=data[c].ListPrice;
												document.getElementById('listpricelblHdn').value=data[c].ListPrice;
												document.getElementById('packsizelblHdn').value=data[c].PackSize;
												document.getElementById('packsizerecid').value=data[c].PackSizeRecID;
												
											
											//	document.getElementById('productlblHdn').value=data[c].ProductName;
												document.getElementById('productlbl').value=data[c].ProductName;
												document.getElementById('productrecid').value=data[c].ProductRecID;
												
												//document.getElementById('ProductText').value=data[c].ProductName;
												
												document.getElementById('PriceList').value=data[c].PriceListRecID;
											}
											
										}
									},
										error:function(jxhr){
										//alert(jxhr.responseText);
								
									}
									});
									/***************************************************************/
							}
							else
							{
								//alert('x');
								var option = document.createElement('option');
								
								option.text  = data[c].ProductCode;
														 
								ddl.appendChild(option);
							}
						}
					
				},
					error:function(jxhr){
					alert(jxhr.responseText);
			
				}
				}); 
		/*********************************************************************************/
		},//productcodecount close
        error:function(jxhr){
        alert(jxhr.responseText);

    }
		   });
	
});






$("#ProductCodeText").on('input',function(){
	//document.getElementById('ProductCodeText').value='';
	//$('#ProductCodeList').find('option').remove().end(); //clear the customer ddl
	$("#packsizelbl").empty();
	//$("#listpricelbl").empty();
	//$("#productlbl").empty();
	document.getElementById('PriceList').value='';
	document.getElementById('ProductSegmentText').value='';
	document.getElementById('QuantityTxt').value='';
	document.getElementById('DiscountPer').value='';
	document.getElementById('RateTxt').value='';
	document.getElementById('GSTPer').value='';
	document.getElementById('listpricelbl').value='';
	document.getElementById('productlbl').value='';
	document.getElementById('rateinclusiveofgstlbl').value='';
	document.getElementById('amountlbl').value='';
	
	 var PurchaseOrderRecID=document.getElementById('PurchaseOrderRecID').value;
 	 var productcode = document.getElementById('ProductCodeText').value; // returns value
	
			
	if(productcode!='')
	{
		$.ajax({
			url:'getListPriceAndPacksizeOnProductCode.php',
			type:'GET',
			data:{ProductCode:productcode,PurchaseOrderRecID:PurchaseOrderRecID},
			dataType:'json',
			cache:false,
			success:function(data){
	
		//data=JSON.parse(data); //no need if dataType is set to json
		 
		for(var c=0;c<data.length;c++)
		{ 
			
			
			$("#packsizelbl").empty();
			//$("#listpricelbl").empty();
			$("#listpricelblHdn").empty();
			$("#packsizelblHdn").empty();
			//$("#productlbl").empty();
			$("#productlblHdn").empty();
			//document.getElementById('ProductText').value='';
			document.getElementById('listpricelbl').value='';
			document.getElementById('productlbl').value='';
			document.getElementById('ProductSegmentText').value='';
			if(productcode!='')
			{
				
				if(data[c].ProductSegment==undefined)
				{
					data[c].ProductSegment='';
				}
				
				if(data[c].ProductName==undefined)
				{
					data[c].ProductName='';
				}
				//$("#listpricelbl").append(data[c].ListPrice);
				$("#packsizelbl").append(data[c].PackSize);
				//$("#productlbl").append(data[c].ProductName);
				document.getElementById('listpricelbl').value=data[c].ListPrice;
				document.getElementById('listpricelblHdn').value=data[c].ListPrice;
				document.getElementById('packsizelblHdn').value=data[c].PackSize;
				document.getElementById('packsizerecid').value=data[c].PackSizeRecID;
				//document.getElementById('ProductText').value=data[c].ProductName;
				
				document.getElementById('productlbl').value=data[c].ProductName;
				document.getElementById('productlblHdn').value=data[c].ProductName;
				document.getElementById('productrecid').value=data[c].ProductRecID;
				
				document.getElementById('ProductSegmentText').value=data[c].ProductSegment;
				
				document.getElementById('PriceList').value=data[c].PriceListRecID;
				
				
				//$("#listpricelblHdn").val(data[c].ListPrice);
				//$("#packsizelblHdn").append(data[c].PackSize);
			//	$("#packsizerecid").append(data[c].PackSizeRecID);
				//alert(data[c].PackSizeRecID);
			}
			//document.getElementById('listpricelbl').value=data[c].ListPrice;
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
	
	}

	
});


$("#PriceList").on('input',function(){
									
	 // returns value
	 document.getElementById('listpricelbl').value='';
	 document.getElementById('listpricelblHdn').value='';
 	 var PriceList = document.getElementById('PriceList').value;	
	 var productcode = document.getElementById('ProductCodeText').value;
	
	if(productcode!='')
	{
		if(PriceList!='')
		{
			$.ajax({
				url:'getListPriceOnPriceListChange.php',
				type:'GET',
				data:{ProductCode:productcode,PriceList:PriceList},
				dataType:'json',
				cache:false,
				success:function(data){
					
				for(var c=0;c<data.length;c++)
				{
					document.getElementById('listpricelbl').value=data[c].ListPrice;
					document.getElementById('listpricelblHdn').value=data[c].ListPrice;
				}
			},
				 error:function(jxhr){
				alert(jxhr.responseText);
	
			}
			}); 
		}
	}
	else
	{
		toastr.error('Enter/Select Product Code');
		return false;	
	}

});

function OnDiscountPercentageChange()
{
	var DiscountPer=document.getElementById('DiscountPer').value;
	var listpricelbl=document.getElementById('listpricelbl').value;
	var GSTPer=document.getElementById('GSTPer').value;
	//$('#LoggedINRegionRecID').val();
	
	if(DiscountPer!='' && DiscountPer>0)
	{
		var DiscountAmt = (parseFloat(listpricelbl)*parseFloat(DiscountPer))/100;
		//alert(DiscountAmt);
		var Rate = listpricelbl- DiscountAmt;
		
		document.getElementById('RateTxt').value=Rate;
		document.getElementById('DiscountAmt').value=DiscountAmt;
	}
	else
	{
		document.getElementById('RateTxt').value=listpricelbl;
		document.getElementById('DiscountAmt').value='';
	}
	
	if(DiscountPer!='' && Rate!='')
	{
		OnGSTPerChange();
	}
}



function OnRateChange()
{
	var Rate=document.getElementById('RateTxt').value;
	var listpricelbl=document.getElementById('listpricelbl').value;
	var GSTPer=document.getElementById('GSTPer').value;
	
	//$('#LoggedINRegionRecID').val();
	
	var DiscountAmt = (parseFloat(Rate)-parseFloat(listpricelbl));
	//alert(DiscountAmt);
	var DiscountPer = (DiscountAmt*100)/listpricelbl;
	
	var DiscountPercentage =Math.abs(DiscountPer);
	
	document.getElementById('DiscountPer').value=DiscountPercentage.toFixed(2);
	
	document.getElementById('DiscountAmt').value=DiscountAmt;
	
	if(Rate!='')
	{
		OnGSTPerChange();
	}
}



function OnGSTPerChange()
{
	var Rate=document.getElementById('RateTxt').value;
	var GSTPer=document.getElementById('GSTPer').value;
	var Quantity=document.getElementById('QuantityTxt').value;
	//$('#LoggedINRegionRecID').val();
	
	var GSTAmt = (parseFloat(GSTPer)*parseFloat(Rate))/100;
	//alert(DiscountAmt);
	var RateInclusiveOfGST = parseFloat(Rate)+parseFloat(GSTAmt);
	
	if(GSTPer!='' || GSTPer>0)
	{
	document.getElementById('rateinclusiveofgstlbl').value=RateInclusiveOfGST.toFixed(2);
	document.getElementById('rateinclusiveofgstlblHdn').value=RateInclusiveOfGST.toFixed(2);
	
	document.getElementById('amountlbl').value=(Quantity*RateInclusiveOfGST).toFixed(2);
	document.getElementById('amountlblHdn').value=(Quantity*RateInclusiveOfGST).toFixed(2);
	
	document.getElementById('GSTAmt').value=GSTAmt;
	}
	else
	{
		
		document.getElementById('rateinclusiveofgstlbl').value=Rate;
		document.getElementById('rateinclusiveofgstlblHdn').value=Rate;
		
		document.getElementById('amountlbl').value=(Quantity*Rate).toFixed(2);
		document.getElementById('amountlblHdn').value=(Quantity*Rate).toFixed(2);	
		
		document.getElementById('GSTAmt').value='';
	}
}

function OnQuantityChange()
{
	var Quantity=document.getElementById('QuantityTxt').value;
	var RateInclusiveOfGST=document.getElementById('rateinclusiveofgstlbl').value;
	
	if(Quantity!='')
	{
		OnGSTPerChange();
	}
	
}


function editPurchaseOrderDetailschk(ID)
{
	 if($Global == 0)
	{
		$Global =1;
   
   var vsavebutton     =  'savebutton' + ID;
   var vcancelbutton  =  'cancelbutton'+ ID;
   var veditbutton      =  'editbutton' + ID;
   var vdeletebutton	= 'deletebutton'+ID;

   var vProductSegmentTxt   =  "ProductSegment" + ID;
   var vProductSegmentLbl   =  "ProductSegmentTxt" + ID;
   var vProductSegmentStar  =  "ProductSegmentStar" + ID;
   
 /*  var vProductNameTxt   =  "ProductName" + ID;
   var vProductNameLbl   =  "ProductNameTxt" + ID;
   var vProductNameStar  =  "ProductNameStar" + ID;
   */
   var vProductCodeTxt   =  "ProductCode" + ID;
   var vProductCodeLbl   =  "ProductCodeTxt" + ID;
   var vProductCodeStar  =  "ProductCodeStar" + ID;
  
   
   var vProductTxt   	 =  "ProductName" + ID;
   var vProductLbl   	 =  "ProductTxt" + ID;
   
   var vPackSizeTxt   	 =  "PackSize" + ID;
   var vPackSizeLbl   	 =  "PackSizeTxt" + ID;
   
   var vListPriceTxt   	 =  "ListPrice" + ID;
   var vListPriceLbl   	 =  "ListPriceTxt" + ID;
   
   var vQuantityTxt   	 =  "Quantity" + ID;
   var vQuantityLbl   	 =  "QuantityTxt" + ID;
   var vQuantityStar  	 =  "QuantityStar" + ID;
   
   var vDiscountPercentageTxt   =  "DiscountPercentage" + ID;
   var vDiscountPercentageLbl   =  "DiscountPercentageTxt" + ID;
   
   var vRateTxt   		 =  "Rate" + ID;
   var vRateLbl   		 =  "RateTxt" + ID;
   var vRateStar  	 	 =  "RateStar" + ID;
   
   var vGSTPercentageTxt   =  "GSTPercentage" + ID;
   var vGSTPercentageLbl   =  "GSTPercentageTxt" + ID;
   var vGSTPercentageStar  =  "GSTPercentageStar" + ID;
   
   var vRateInclusiveGSTTxt   =  "RateInclusiveGST" + ID;
   var vRateInclusiveGSTLbl   =  "RateInclusiveGSTTxt" + ID;
   var vRateInclusiveGSTHdn   =  "RateInclusiveGSTTxtHdn" + ID;
   
   var vAmountTxt   =  "Amount" + ID;
   var vAmountLbl   =  "AmountTxt" + ID;
   var vAmountHdn   =  "AmountTxtHdn" + ID;
   
   var vRemarkTxt   =  "Remark" + ID;
   var vRemarkLbl   =  "RemarkTxt" + ID;

	
	  document.getElementById(vsavebutton).style.display     = "inline";
	  document.getElementById(vcancelbutton).style.display  = "inline"; 
	  document.getElementById(veditbutton).style.display      = "none";  
	  document.getElementById(vdeletebutton).style.display      = "none"; 
	  
	  document.getElementById(vProductSegmentLbl).style.display  = "inline"; 
	  document.getElementById(vProductSegmentStar).style.display  = "inline"; 
	  document.getElementById(vProductSegmentTxt).style.display  = "none"; 
	  
	 /*  document.getElementById(vProductNameLbl).style.display  = "inline"; 
	  document.getElementById(vProductNameStar).style.display  = "inline"; 
	  document.getElementById(vProductNameTxt).style.display  = "none"; 
	  */
	  document.getElementById(vProductCodeLbl).style.display  = "inline"; 
	  document.getElementById(vProductCodeStar).style.display  = "inline"; 
	  document.getElementById(vProductCodeTxt).style.display  = "none"; 
	  
	  
	  document.getElementById(vProductLbl).style.display  = "inline"; 
	  document.getElementById(vProductTxt).style.display  = "none";
	  
	  document.getElementById(vPackSizeLbl).style.display  = "inline"; 
	  document.getElementById(vPackSizeTxt).style.display  = "none";
	  
	  document.getElementById(vListPriceLbl).style.display  = "inline"; 
	  document.getElementById(vListPriceTxt).style.display  = "none";
	  
	  document.getElementById(vQuantityLbl).style.display  = "inline"; 
	  document.getElementById(vQuantityStar).style.display = "inline"; 
	  document.getElementById(vQuantityTxt).style.display  = "none"; 
	  
	  document.getElementById(vDiscountPercentageLbl).style.display  = "inline"; 
	  document.getElementById(vDiscountPercentageTxt).style.display  = "none"; 
	  
	  document.getElementById(vRateLbl).style.display  = "inline"; 
	  document.getElementById(vRateStar).style.display = "inline"; 
	  document.getElementById(vRateTxt).style.display  = "none";
	  
	  document.getElementById(vGSTPercentageLbl).style.display  = "inline"; 
	//  document.getElementById(vGSTPercentageStar).style.display = "inline"; 
	  document.getElementById(vGSTPercentageTxt).style.display  = "none";
	  
	  document.getElementById(vRateInclusiveGSTLbl).style.display  = "inline"; 
	  document.getElementById(vRateInclusiveGSTTxt).style.display  = "none";
	  
	  document.getElementById(vAmountLbl).style.display  = "inline"; 
	  document.getElementById(vAmountTxt).style.display  = "none";
	  
	  document.getElementById(vRemarkLbl).style.display  = "inline"; 
	  document.getElementById(vRemarkTxt).style.display  = "none";
	  
	 }
	else
	{
	toastr.error('Close previous transaction');
	return false;
	}
	
}



function hideThisPurchaseOrderDetailsSaveButton(ID)
{
	
	 if($Global ==1)
	{
	$Global = 0;
	}
   var vsavebutton     	=  'savebutton' + ID;
   var vcancelbutton  	=  'cancelbutton'+ ID;
   var veditbutton      =  'editbutton' + ID;
   var vdeletebutton	=  'deletebutton'+ID;
 
   var vProductSegmentTxt   =  "ProductSegment" + ID;
   var vProductSegmentLbl   =  "ProductSegmentTxt" + ID;
   var vProductSegmentStar  =  "ProductSegmentStar" + ID;
   
   /* var vProductNameTxt   =  "ProductName" + ID;
   var vProductNameLbl   =  "ProductNameTxt" + ID;
   var vProductNameStar  =  "ProductNameStar" + ID;
   */
   var vProductCodeTxt   =  "ProductCode" + ID;
   var vProductCodeLbl   =  "ProductCodeTxt" + ID;
   var vProductCodeStar  =  "ProductCodeStar" + ID;
  
   
   var vProductTxt   	 =  "ProductName" + ID;
   var vProductLbl   	 =  "ProductTxt" + ID;
   var vProductHdnLbl    =  "ProductNameTxtHdn" + ID;
   
   
   var vPackSizeTxt   	 =  "PackSize" + ID;
   var vPackSizeLbl   	 =  "PackSizeTxt" + ID;
   
  
   var vPriceList   	 =  "PriceList" + ID;
  
  var vListPriceTxt   	 =  "ListPrice" + ID;
   var vListPriceLbl   	 =  "ListPriceTxt" + ID;
   var vListPriceHdnLbl    =  "ListPriceTxtHdn" + ID;
   
   var vQuantityTxt   	 =  "Quantity" + ID;
   var vQuantityLbl   	 =  "QuantityTxt" + ID;
   var vQuantityStar  	 =  "QuantityStar" + ID;
   
   var vDiscountPercentageTxt   =  "DiscountPercentage" + ID;
   var vDiscountPercentageLbl   =  "DiscountPercentageTxt" + ID;
   
   var vRateTxt   		 =  "Rate" + ID;
   var vRateLbl   		 =  "RateTxt" + ID;
   var vRateStar  	 	 =  "RateStar" + ID;
   
   var vGSTPercentageTxt   =  "GSTPercentage" + ID;
   var vGSTPercentageLbl   =  "GSTPercentageTxt" + ID;
   var vGSTPercentageStar  =  "GSTPercentageStar" + ID;
   
   var vRateInclusiveGSTTxt   =  "RateInclusiveGST" + ID;
   var vRateInclusiveGSTLbl   =  "RateInclusiveGSTTxt" + ID;
   var vRateInclusiveGSTHdn   =  "RateInclusiveGSTTxtHdn" + ID;
   
   var vAmountTxt   =  "Amount" + ID;
   var vAmountLbl   =  "AmountTxt" + ID;
   var vAmountHdn   =  "AmountTxtHdn" + ID;
   
   var vRemarkTxt   =  "Remark" + ID;
   var vRemarkLbl   =  "RemarkTxt" + ID;
   
	if(document.getElementById(vProductSegmentLbl).value!='')
	{
		/*if(document.getElementById(vProductNameLbl).value!='')
		{*/
			if(document.getElementById(vProductCodeLbl).value!='')
			{
				if(document.getElementById(vPriceList).value!='')
				{
					if(document.getElementById(vQuantityLbl).value!='' && document.getElementById(vQuantityLbl).value>=1)
					{
						if(document.getElementById(vRateLbl).value!='')
						{
							/*if(document.getElementById(vGSTPercentageLbl).value!='')
							{*/
							//alert(document.getElementById(vProductLbl).innerText)
								  document.getElementById(vProductHdnLbl).value=document.getElementById(vProductLbl).innerText;
								   document.getElementById(vListPriceHdnLbl).value=document.getElementById(vListPriceLbl).innerText;
								  
								  document.getElementById(vsavebutton).style.display     = "none";
								  document.getElementById(vcancelbutton).style.display  = "none"; 
								  document.getElementById(veditbutton).style.display      = "inline"; 
								  document.getElementById(vdeletebutton).style.display      = "inline"; 
									
								  document.getElementById(vProductSegmentTxt).style.display  = "none"; 
								  document.getElementById(vProductSegmentStar).style.display  = "none"; 
								  document.getElementById(vProductSegmentLbl).style.display  = "inline"; 
								  
								 /*  document.getElementById(vProductNameTxt).style.display  = "none"; 
								  document.getElementById(vProductNameStar).style.display  = "none"; 
								  document.getElementById(vProductNameLbl).style.display  = "inline"; 
								  
								 document.getElementById(vProductNameLbl).style.display  = "none"; 
								  document.getElementById(vProductNameStar).style.display  = "none"; 
								  document.getElementById(vProductNameTxt).style.display  = "inline"; 
								   */
								  document.getElementById(vProductCodeLbl).style.display  = "none"; 
								  document.getElementById(vProductCodeStar).style.display  = "none"; 
								  document.getElementById(vProductCodeTxt).style.display  = "inline"; 
								 
								  document.getElementById(vProductLbl).style.display  = "none"; 
								  document.getElementById(vProductTxt).style.display  = "inline";
		  
								  document.getElementById(vPackSizeLbl).style.display  = "none"; 
								  document.getElementById(vPackSizeTxt).style.display  = "inline";
								  
								  document.getElementById(vListPriceLbl).style.display  = "none"; 
								  document.getElementById(vListPriceTxt).style.display  = "inline";
								  
								  document.getElementById(vQuantityLbl).style.display  = "none"; 
								  document.getElementById(vQuantityStar).style.display = "none"; 
								  document.getElementById(vQuantityTxt).style.display  = "inline"; 
								  
								  document.getElementById(vDiscountPercentageLbl).style.display  = "none"; 
								  document.getElementById(vDiscountPercentageTxt).style.display  = "inline"; 
								  
								  document.getElementById(vRateLbl).style.display  = "none"; 
								  document.getElementById(vRateStar).style.display = "none"; 
								  document.getElementById(vRateTxt).style.display  = "inline";
								  
								  document.getElementById(vGSTPercentageLbl).style.display  = "none"; 
								 // document.getElementById(vGSTPercentageStar).style.display = "none"; 
								  document.getElementById(vGSTPercentageTxt).style.display  = "inline";
		
								  document.getElementById(vRateInclusiveGSTHdn).value=document.getElementById(vRateInclusiveGSTLbl).innerText;
								  document.getElementById(vRateInclusiveGSTLbl).style.display  = "none"; 
								  document.getElementById(vRateInclusiveGSTTxt).style.display  = "inline";
								  
								  document.getElementById(vAmountHdn).value=document.getElementById(vAmountLbl).innerText;
								  document.getElementById(vAmountLbl).style.display  = "none"; 
								  document.getElementById(vAmountTxt).style.display  = "inline";
								  
								  document.getElementById(vRemarkLbl).style.display  = "none"; 
								  document.getElementById(vRemarkTxt).style.display  = "inline";
								  return true; 
								  form.submit();
							/*}
							else
							{
								toastr.error("Enter GST Percentage!");
								document.getElementById(vGSTPercentageLbl).focus();
								return false;
							}*/
						}
						else
						{
							toastr.error("Enter Rate!");
							document.getElementById(vRateLbl).focus();
							return false;
						}
					}
					else
					{
						toastr.error("Enter Valid Quantity!");
						document.getElementById(vQuantityLbl).focus();
						return false;
					}
				}
				else
				{
					toastr.error("Select Price List!");
					document.getElementById(vPriceList).focus();
					return false;
				}
			}
			else
			{
				toastr.error("Enter Product Code!");
				document.getElementById(vProductCodeLbl).focus();
				return false;
			}
		/*}
		else
		{
			toastr.error("Enter Product Name!");
			document.getElementById(vProductNameLbl).focus();
			return false;
		}*/
	}
	else
	{
		toastr.error("Enter Product Segment!");
		document.getElementById(vProductSegmentLbl).focus();
		return false;
	}
 
}



function CancelPurchaseOrderDetailsEdit(ID)
{
	
	if($Global == 1)
	{
		$Global =0;
	}
   var vsavebutton     =  'savebutton' + ID;
   var vcancelbutton   =  'cancelbutton'+ ID;
   var veditbutton     =  'editbutton' + ID;
   var vdeletebutton     =  'deletebutton' + ID;
   
   var vProductSegmentTxt   =  "ProductSegment" + ID;
   var vProductSegmentLbl   =  "ProductSegmentTxt" + ID;
   var vProductSegmentStar  =  "ProductSegmentStar" + ID;
   
  /* var vProductNameTxt   =  "ProductName" + ID;
   var vProductNameLbl   =  "ProductNameTxt" + ID;
   var vProductNameStar  =  "ProductNameStar" + ID;
   */
   var vProductCodeTxt   =  "ProductCode" + ID;
   var vProductCodeLbl   =  "ProductCodeTxt" + ID;
   var vProductCodeStar  =  "ProductCodeStar" + ID;
  
   
   var vProductTxt   	 =  "ProductName" + ID;
   var vProductLbl   	 =  "ProductTxt" + ID;
   
   var vPackSizeTxt   	 =  "PackSize" + ID;
   var vPackSizeLbl   	 =  "PackSizeTxt" + ID;
   
   var vListPriceTxt   	 =  "ListPrice" + ID;
   var vListPriceLbl   	 =  "ListPriceTxt" + ID;
   
   var vQuantityTxt   	 =  "Quantity" + ID;
   var vQuantityLbl   	 =  "QuantityTxt" + ID;
   var vQuantityStar  	 =  "QuantityStar" + ID;
   
   var vDiscountPercentageTxt   =  "DiscountPercentage" + ID;
   var vDiscountPercentageLbl   =  "DiscountPercentageTxt" + ID;
   
   var vRateTxt   		 =  "Rate" + ID;
   var vRateLbl   		 =  "RateTxt" + ID;
   var vRateStar  	 	 =  "RateStar" + ID;
   
   var vGSTPercentageTxt   =  "GSTPercentage" + ID;
   var vGSTPercentageLbl   =  "GSTPercentageTxt" + ID;
   var vGSTPercentageStar  =  "GSTPercentageStar" + ID;
   
   var vRateInclusiveGSTTxt   =  "RateInclusiveGST" + ID;
   var vRateInclusiveGSTLbl   =  "RateInclusiveGSTTxt" + ID;
   
   var vAmountTxt   =  "Amount" + ID;
   var vAmountLbl   =  "AmountTxt" + ID;
   
   var vRemarkTxt   =  "Remark" + ID;
   var vRemarkLbl   =  "RemarkTxt" + ID;
 
 // document.getElementById(vProductCodeTxt).innerText=document.getElementById(vProductCodeLbl).value;
  
  document.getElementById(vsavebutton).style.display     = "none";
  document.getElementById(vcancelbutton).style.display  = "none"; 
  document.getElementById(veditbutton).style.display      = "inline"; 
  document.getElementById(vdeletebutton).style.display      = "inline"; 
  
  document.getElementById(vProductSegmentLbl).style.display  = "none"; 
  document.getElementById(vProductSegmentStar).style.display  = "none"; 
  document.getElementById(vProductSegmentTxt).style.display  = "inline"; 
  
  //document.getElementById(vProductNameTxt).innerText=document.getElementById(vProductNameLbl).value;
 /* document.getElementById(vProductNameLbl).style.display  = "none"; 
  document.getElementById(vProductNameStar).style.display  = "none"; 
  document.getElementById(vProductNameTxt).style.display  = "inline"; 
  */ 
  
  document.getElementById(vProductCodeLbl).style.display  = "none"; 
  document.getElementById(vProductCodeStar).style.display  = "none"; 
  document.getElementById(vProductCodeTxt).style.display  = "inline"; 
  
  
  document.getElementById(vProductLbl).style.display  = "none"; 
  document.getElementById(vProductTxt).style.display  = "inline";
  
 // alert(document.getElementById(vPackSizeTxt).innerText);
  //document.getElementById(vPackSizeTxt).innerText=document.getElementById(vPackSizeLbl).value;
  document.getElementById(vPackSizeLbl).style.display  = "none"; 
  document.getElementById(vPackSizeTxt).style.display  = "inline";
  
  
 // document.getElementById(vListPriceTxt).innerText=document.getElementById(vListPriceLbl).value;
  document.getElementById(vListPriceLbl).style.display  = "none"; 
  document.getElementById(vListPriceTxt).style.display  = "inline";
  
//  document.getElementById(vQuantityTxt).innerText=document.getElementById(vQuantityLbl).value;
  document.getElementById(vQuantityLbl).style.display  = "none"; 
  document.getElementById(vQuantityStar).style.display = "none"; 
  document.getElementById(vQuantityTxt).style.display  = "inline"; 
  
 // document.getElementById(vDiscountPercentageTxt).innerText=document.getElementById(vDiscountPercentageLbl).value;
  document.getElementById(vDiscountPercentageLbl).style.display  = "none"; 
  document.getElementById(vDiscountPercentageTxt).style.display  = "inline"; 
  
 // document.getElementById(vRateTxt).innerText=document.getElementById(vRateLbl).value;
  document.getElementById(vRateLbl).style.display  = "none"; 
  document.getElementById(vRateStar).style.display = "none"; 
  document.getElementById(vRateTxt).style.display  = "inline";
  
 // document.getElementById(vGSTPercentageTxt).innerText=document.getElementById(vGSTPercentageLbl).value;
  document.getElementById(vGSTPercentageLbl).style.display  = "none"; 
 // document.getElementById(vGSTPercentageStar).style.display = "none"; 
  document.getElementById(vGSTPercentageTxt).style.display  = "inline";
  
 // document.getElementById(vRateInclusiveGSTTxt).innerText=document.getElementById(vRateInclusiveGSTLbl).value;
  document.getElementById(vRateInclusiveGSTLbl).style.display  = "none"; 
  document.getElementById(vRateInclusiveGSTTxt).style.display  = "inline";
  
 // document.getElementById(vAmountTxt).innerText=document.getElementById(vAmountLbl).value;
  document.getElementById(vAmountLbl).style.display  = "none"; 
  document.getElementById(vAmountTxt).style.display  = "inline";
  
 // document.getElementById(vRemarkTxt).innerText=document.getElementById(vRemarkLbl).value;
  document.getElementById(vRemarkLbl).style.display  = "none"; 
  document.getElementById(vRemarkTxt).style.display  = "inline"; 
location.reload();
}





function PurchaseOrderchildvalidation()
{
	var ProductSegment	 = document.getElementById('ProductSegmentText');
	var Product		 	 = document.getElementById('ProductText');
	var ProductCode  	 = document.getElementById('ProductCodeText');
	var ProductCodeVal  	 = document.getElementById('ProductCodeText').value;
	var Quantity	     = document.getElementById('QuantityTxt');
	var Rate		 	 = document.getElementById('RateTxt');
	var GSTPer		 	 = document.getElementById('GSTPer');
	
	var Packsize		= document.getElementById('packsizerecid').value;
	var PurchaseOrderRecID=document.getElementById('PurchaseOrderRecID').value;
	
	var PriceList=document.getElementById('PriceList');
//	alert(Packsize);
	if(ProductSegment.value!='')
	{
		/*if(Product.value!='')
		{*/
			if(ProductCode.value!='')
			{
				if(PriceList.value!='')
				{
					if(Quantity.value!='' && Quantity.value>=1)
					{
						if(Rate.value!='')
						{
							/*if(GSTPer.value!='')
							{*/
							/*$.ajax({
												url:'ChildCount.php',
												type:'GET',
												data:{Packsize:Packsize,PurchaseOrderRecID:PurchaseOrderRecID},
												dataType:'json',
												cache:false,
												success:function(data){
												
													alert(data.ChildCount);	
													if(data.ChildCount>0)
													{
														toastr.error("Product Code Already Entered!");
														return false;
													}
													else
													{
														//$("input[name='Add']").prop("type", "submit");
														//$( "#PurchaseOrderChildForm" ).submit(); 
														/*document.getElementById('Add').type='submit';
														document.FormView.action = "PurchaseOrderChild.php?Edit="+Edit+"&PurchaseOrderRecID=";
														document.getElementById("PurchaseOrderChildForm").FormView.submit();
														*/
													//	document.getElementById("PurchaseOrderChildForm").submit();
														
											/*			document.getElementById('Add').type='submit';
														document.getElementById("PurchaseOrderChildForm").submit();
	
														return true;
													}
												
											
										},
											error:function(jxhr){
											alert(jxhr.responseText);
									
										}
										});*/
								//return true;
							/*}
							else
							{
								toastr.error("Enter GST Percentage!");
								GSTPer.focus();
								return false;
							}*/
						}
						else
						{
							toastr.error("Enter Rate!");
							Rate.focus();
							return false;
						}
					}
					else
					{
						toastr.error("Enter Valid Quantity!");
						Quantity.focus();
						return false;	
					}
				}
				else
				{
						toastr.error("Select Price List");
						PriceList.focus();
						return false;	
				}
			}
			else
			{
				toastr.error("Enter Product Code!");
				ProductCode.focus();
				return false;		
			}
			
		/*}
		else
		{
			toastr.error("Enter Product Name!");
			Product.focus();
			return false;
			
		}*/
	}
	else
	{
			toastr.error("Enter Product Segment!");
			ProductSegment.focus();
			return false;	
	}
	
	
	
}


/***************************************************************************************/

function ProductSegmentChange(ID)
{
	//alert(ID);
	var ProductCodeVal = "ProductCodeText"+ID;
	var ProductSegmentVal="ProductSegmentText"+ID;
	var ListPriceLbl   = "listpricelbl"+ID;
	var PriceListval	= "PriceList"+ID;
	//var ProductNameVal = "ProductNameTxt"+ID;
	//var PackSizeHdn	   = "packsizerecidHdn"+ID;
	var ProductHdn	   = "productrecidHdn"+ID;
	
	var PackSizeLbl	   = "packsizerecid"+ID;
	var ProductLbl	   = "productrecid"+ID;
	var QuantityVal	   = "QuantityTxt"+ID;
	var DiscountPercentageVal ="DiscountPer"+ID;
	var RateVal				  ="RateTxt"+ID;
	var GSTPercentageVal	  ="GSTPer"+ID;
	
	var RateInclusiveGSTLbl	  ="rateinclusiveofgstlbl"+ID;
	var AmountLbl			  ="amountlbl"+ID;
	
	document.getElementById(ProductCodeVal).value='';
	
	$('#ProductCodeList').find('option').remove().end(); 
	$('#ProductList').find('option').remove().end(); //clear the product code ddl
	
	//$("#"+ListPriceLbl).empty();
	//$("#"+PackSizeLbl).empty();
	//$("#"+ProductLbl).empty();
	document.getElementById(ProductLbl).value='';
	document.getElementById(ProductHdn).value='';
	document.getElementById(PackSizeLbl).value='';
	document.getElementById(ListPriceLbl).value='';
	document.getElementById(QuantityVal).value='';
	document.getElementById(DiscountPercentageVal).value='';
	document.getElementById(RateVal).value='';
	document.getElementById(GSTPercentageVal).value='';
	document.getElementById(RateInclusiveGSTLbl).value='';
	document.getElementById(AmountLbl).value='';
	//document.getElementById(ProductNameVal).value='';
	//$("#"+RateInclusiveGSTLbl).empty();
	//$("#"+AmountLbl).empty();
	
	 var PurchaseOrderRecID=document.getElementById('PurchaseOrderRecID').value;
 	 var productsegment = document.getElementById(ProductSegmentVal).value; // returns value
	//alert(product);
    //do the ajax call
	
	$.ajax({
        url:'getProductCodeCountOnProductSegment.php',
        type:'GET',
        data:{ProductSegment:productsegment,PurchaseOrderRecID:PurchaseOrderRecID},
        dataType:'json',
        cache:false,
        success:function(data){
		for(var c=0;c<data.length;c++)
		{	
			var ProductCodeCount = data[c].ProductCodeCount;
		}
		/*****************************************************************************************************/
				$.ajax({
					url:'getProductCodeOnProductSegment.php',
					type:'GET',
					data:{ProductSegment:productsegment,PurchaseOrderRecID:PurchaseOrderRecID},
					dataType:'json',
					cache:false,
					success:function(data){
				
					//data=JSON.parse(data); //no need if dataType is set to json
					var ddl = document.getElementById('ProductCodeList');  
					
					//alert(data.length+'abc');
							 
					for(var c=0;c<data.length;c++)
					{ 
						if(ProductCodeCount==1)
							{
								document.getElementById(ProductCodeVal).value=data[c].ProductCode;
								var option = document.createElement('option');
								option.text  = data[c].ProductCode;
								ddl.appendChild(option);
								
									//$("#"+ListPriceLbl).empty();
									//$("#"+PackSizeLbl).empty();
									
									document.getElementById(PackSizeLbl).value='';
									document.getElementById(PriceListVal).value='';
									document.getElementById(ListPriceLbl).value='';
	
									 var PurchaseOrderRecID=document.getElementById('PurchaseOrderRecID').value;
									 var productcode = document.getElementById(ProductCodeVal).value; // returns value
									
											
										/*********************************************************************************/		
										$.ajax({
											url:'getListPriceAndPacksizeOnProductCode.php',
											type:'GET',
											data:{ProductCode:productcode,PurchaseOrderRecID:PurchaseOrderRecID},
											dataType:'json',
											cache:false,
											success:function(data){
									
										//data=JSON.parse(data); //no need if dataType is set to json
										
										 
										for(var c=0;c<data.length;c++)
										{ 
											
											
														//$("#"+PackSizeLbl).empty();
														//$("#"+ListPriceLbl).empty();
														//$("#"+ProductLbl).empty();
														
														document.getElementById(PackSizeLbl).value='';
														document.getElementById(ListPriceLbl).value='';
														document.getElementById(ProductLbl).value='';
														
														if(productcode!='')
														{
															//$("#"+ListPriceLbl).append(data[c].ListPrice);
														//	$("#"+PackSizeLbl).append(data[c].PackSize);
															//$("#"+ProductLbl).append(data[c].ProductName);
															document.getElementById(PackSizeLbl).value=data[c].PackSize;
															document.getElementById(ListPriceLbl).value=data[c].ListPrice;
															document.getElementById(ProductHdn).value=data[c].ProductName;
															
														//	document.getElementById('packsizerecid').value=data[c].PackSizeRecID;
															document.getElementById(ProductLbl).value=data[c].ProductRecID;
															
														}
											
										}
									},
										error:function(jxhr){
										alert(jxhr.responseText);
								
									}
									}); 
										/************************************************************************/
							}
							else
							{
								var option = document.createElement('option');
								option.text  = data[c].ProductCode;						 
								ddl.appendChild(option);
								
								//document.getElementById(ListPriceLbl).value='';
								//document.getElementById(ProductLbl).value='';
							}
						//alert(data[c].ListPrice);
						/*$("#"+PackSizeLbl).empty();
						$("#"+ListPriceLbl).empty();
						$("#"+ProductLbl).empty();*/
						
						//document.getElementById(PackSizeLbl).value='';
						//document.getElementById(ListPriceLbl).value='';
						//document.getElementById(ProductLbl).value='';
						
						if(productsegment!='')
						{
							if(data[c].ProductName==undefined)
							{
								data[c].ProductName='';
							}
							
							if(data[c].ListPrice==undefined || data[c].ListPrice==null)
							{
								data[c].ListPrice='';
							}
							
							/*$("#"+ListPriceLbl).append(data[c].ListPrice);
							$("#"+PackSizeLbl).append(data[c].PackSize);
							$("#"+ProductLbl).append(data[c].ProductName);*/
							document.getElementById(PackSizeLbl).value=data[c].PackSize;
						document.getElementById(ListPriceLbl).value=data[c].ListPrice;
						document.getElementById(PriceListval).value='';
						document.getElementById(ProductHdn).value=data[c].ProductName;
						document.getElementById(ProductLbl).value=data[c].ProductRecID;
							
						}
						//document.getElementById('listpricelbl').value=data[c].ListPrice;
					}
				},
					error:function(jxhr){
					//alert(jxhr.responseText);
			
				}
			   }); 
				/**********************************************************************************/
			},
				error:function(jxhr){
				//alert(jxhr.responseText);
		
			}
		   }); 
	
}



function PriceListChange(ID)
{
	 var ProductCodeVal = "ProductCodeText"+ID;
	 var PriceListVal = "PriceList"+ID;
	 var ListPriceLbl   = "listpricelbl"+ID;
	 
	 document.getElementById(ListPriceLbl).value='';

 	 var PriceList = document.getElementById(PriceListVal).value;	
	 var productcode = document.getElementById(ProductCodeVal).value;
	
	if(productcode!='')
	{
		if(PriceList!='')
		{
			$.ajax({
				url:'getListPriceOnPriceListChange.php',
				type:'GET',
				data:{ProductCode:productcode,PriceList:PriceList},
				dataType:'json',
				cache:false,
				success:function(data){
					
				for(var c=0;c<data.length;c++)
				{
					document.getElementById(ListPriceLbl).value=data[c].ListPrice;
				}
			},
				 error:function(jxhr){
				alert(jxhr.responseText);
	
			}
			}); 
		}
	}
	else
	{
		toastr.error('Enter/Select Product Code');
		return false;	
	}
}




function ProductCodeChange(ID)
{
	var ProductCodeVal = "ProductCodeText"+ID;
	var ProductSegmentVal="ProductSegmentText"+ID;
	var ListPriceLbl   = "listpricelbl"+ID;
	//var ProductNameVal = "ProductNameTxt"+ID;
	var ProductHdn	   = "productrecidHdn"+ID;
	var PackSizeLbl	   = "packsizerecid"+ID;
	var ProductLbl	   = "productrecid"+ID;
	var QuantityVal	   = "QuantityTxt"+ID;
	var DiscountPercentageVal ="DiscountPer"+ID;
	var RateVal				  ="RateTxt"+ID;
	var GSTPercentageVal	  ="GSTPer"+ID;
	
	var RateInclusiveGSTLbl	  ="rateinclusiveofgstlbl"+ID;
	var AmountLbl			  ="amountlbl"+ID;
	
	var ProductCodeList		  = "ProductCodeList"+ID;
	
	$('#ProductCodeList').find('option').remove().end(); 
	//$("#"+ListPriceLbl).empty();
	//$("#"+PackSizeLbl).empty();
	//$("#"+ProductLbl).empty();
	document.getElementById(ProductHdn).value='';
	document.getElementById(ProductSegmentVal).value='';
	document.getElementById(QuantityVal).value='';
	document.getElementById(DiscountPercentageVal).value='';
	document.getElementById(ListPriceLbl).value='';
	document.getElementById(RateVal).value='';
	document.getElementById(GSTPercentageVal).value='';
	document.getElementById(RateInclusiveGSTLbl).value='';
	document.getElementById(AmountLbl).value='';
	 var PurchaseOrderRecID=document.getElementById('PurchaseOrderRecID').value;
 	 var productcode = document.getElementById(ProductCodeVal).value; 
	 var productsegment=document.getElementById(ProductSegmentVal).value;// returns value
	
	/*if(productsegment!='' && productcode=='')
	{
		$.ajax({
        url:'getProductCodeCountOnProductSegment.php',
        type:'GET',
        data:{ProductSegment:productsegment,PurchaseOrderRecID:PurchaseOrderRecID},
        dataType:'json',
        cache:false,
        success:function(data){
		for(var c=0;c<data.length;c++)
		{	
			var ProductCodeCount = data[c].ProductCodeCount;
		}
		
					$.ajax({
						url:'getProductCodeOnProductSegment.php',
						type:'GET',
						data:{ProductSegment:productsegment,PurchaseOrderRecID:PurchaseOrderRecID},
						dataType:'json',
						cache:false,
						success:function(data){
				
					//data=JSON.parse(data); //no need if dataType is set to json
					var ddl = document.getElementById(ProductCodeList);  
					

						for(var c=0;c<data.length;c++)
						{ 
							if(ProductCodeCount==1)
							{
								document.getElementById(ProductCodeVal).value=data[c].ProductCode;
								var option = document.createElement('option');
								option.text  = data[c].ProductCode;
								ddl.appendChild(option);
								
								
									//$("#listpricelbl").empty();
									document.getElementById(ListPriceLbl).value='';
									 var PurchaseOrderRecID=document.getElementById('PurchaseOrderRecID').value;
									 var productcode = document.getElementById('ProductCodeText').value; // returns value

										$.ajax({
											url:'getListPriceAndPacksizeOnProductCode.php',
											type:'GET',
											data:{ProductCode:productcode,PurchaseOrderRecID:PurchaseOrderRecID},
											dataType:'json',
											cache:false,
											success:function(data){
									
										//data=JSON.parse(data); //no need if dataType is set to json
										 
										for(var c=0;c<data.length;c++)
										{ 

											
											if(productcode!='')
											{
												if(data[c].ProductName==undefined)
												{
													data[c].ProductName='';
												}
												//$("#listpricelbl").append(data[c].ListPrice);
												document.getElementById(ListPriceLbl).value=data[c].ListPrice;
												document.getElementById(PackSizeLbl).value=data[c].PackSize;
													//document.getElementById(ProductLbl).value=data[c].ProductName;
													
												document.getElementById(ProductSegmentVal).value=data[c].ProductSegment;
													
												document.getElementById(ProductHdn).value=data[c].ProductName;
												document.getElementById(ProductLbl).value=data[c].ProductRecID;
												
												//document.getElementById('ProductText').value=data[c].ProductName;
												
											}
											
										}
									},
										error:function(jxhr){
										//alert(jxhr.responseText);
								
									}
									});
									
							}
							else
							{
								//alert('x');
								var option = document.createElement('option');
								
								option.text  = data[c].ProductCode;
														 
								ddl.appendChild(option);
							}
						}
					
				},
					error:function(jxhr){
					alert(jxhr.responseText);
			
				}
				}); 
		
		},//productcodecount close
        error:function(jxhr){
        alert(jxhr.responseText);

    }
		   });
	}
	else
	{*/
				
		$.ajax({
			url:'getListPriceAndPacksizeOnProductCode.php',
			type:'GET',
			data:{ProductCode:productcode,PurchaseOrderRecID:PurchaseOrderRecID},
			dataType:'json',
			cache:false,
			success:function(data){
	//alert(data.length);
		//data=JSON.parse(data); //no need if dataType is set to json
		 
		for(var c=0;c<data.length;c++)
		{ 
			
			
						/*$("#"+PackSizeLbl).empty();
						$("#"+ListPriceLbl).empty();
						$("#"+ProductLbl).empty();*/
					//	document.getElementById(ProductNameVal).value='';
						document.getElementById(ProductLbl).value='';
						document.getElementById(ListPriceLbl).value='';
						document.getElementById(PackSizeLbl).value='';
						
						document.getElementById(ProductSegmentVal).value='';
						document.getElementById(QuantityVal).value='';
						document.getElementById(DiscountPercentageVal).value='';
						document.getElementById(RateVal).value='';
						document.getElementById(GSTPercentageVal).value='';
						document.getElementById(RateInclusiveGSTLbl).value='';
						document.getElementById(AmountLbl).value='';
						//alert(data[c].ProductName);
						if(productcode!='')
						{
							/*$("#"+ListPriceLbl).append(data[c].ListPrice);
							$("#"+PackSizeLbl).append(data[c].PackSize);
							$("#"+ProductLbl).append(data[c].ProductName);*/
							//document.getElementById(ProductNameVal).value=data[c].ProductName;
							document.getElementById(ListPriceLbl).value=data[c].ListPrice;
							document.getElementById(PackSizeLbl).value=data[c].PackSize;
							//document.getElementById(ProductLbl).value=data[c].ProductName;
							//alert(data[c].ProductSegment);
							document.getElementById(ProductSegmentVal).value=data[c].ProductSegment;
							
							document.getElementById(ProductHdn).value=data[c].ProductName;
						   document.getElementById(ProductLbl).value=data[c].ProductRecID;
						   
						    document.getElementById(PriceList).value=data[c].PriceListRecID;
						
						}
			
		}
    },
        error:function(jxhr){
       // alert(jxhr.responseText);

    }
    }); 
	//}
}

function OnDiscountPercentageEditChange(ID)
{
	var DiscountPer="DiscountPer"+ID;
	var ListPriceVal="listpricelbl"+ID;
	var RateVal		="RateTxt"+ID;
	var DiscountAmtVal ="DiscountAmt"+ID;
	var GSTPercentageVal ="GSTPer"+ID;
	
	var DiscountPer=document.getElementById(DiscountPer).value;
	var listpricelbl=document.getElementById(ListPriceVal).value;
	
	
	var GSTPer=document.getElementById(GSTPercentageVal).value;
	//$('#LoggedINRegionRecID').val();
	if(DiscountPer!='' && DiscountPer>0)
	{
		var DiscountAmt = (parseFloat(listpricelbl)*parseFloat(DiscountPer))/100;
		//alert(DiscountAmt);
		var Rate = listpricelbl- DiscountAmt;
		
		document.getElementById(RateVal).value=Rate;
		document.getElementById(DiscountAmtVal).value=DiscountAmt;
	}
	else
	{
		document.getElementById(RateVal).value=listpricelbl;
		document.getElementById(DiscountAmtVal).value='';
	}
	
	if(DiscountPer!='' && Rate!='')
	{
		OnGSTPerEditChange(ID);
	}
}


function OnRateEditChange(ID)
{
	var DiscountPer="DiscountPer"+ID;
	var ListPriceVal="listpricelbl"+ID;
	var RateVal		="RateTxt"+ID;
	var DiscountAmtVal ="DiscountAmt"+ID;
	var GSTPercentageVal ="GSTPer"+ID;
	
	var Rate=document.getElementById(RateVal).value;
	var listpricelbl=document.getElementById(ListPriceVal).value;
	var GSTPer=document.getElementById(GSTPercentageVal).value;
	//$('#LoggedINRegionRecID').val();
	
	var DiscountAmt = (parseFloat(Rate)-parseFloat(listpricelbl));
	//alert(DiscountAmt);
	var DiscountPerx = (DiscountAmt*100)/listpricelbl;
	
	document.getElementById(DiscountPer).value=(Math.abs(DiscountPerx)).toFixed(2);
	
	if(DiscountPerx>0)
	{
		document.getElementById(DiscountAmtVal).value=DiscountAmt;
	}
	else
	{
		document.getElementById(DiscountAmtVal).value='';
	}
	if(Rate!='' && DiscountPer!='')
	{
		OnGSTPerEditChange(ID);
	}
}



function OnGSTPerEditChange(ID)
{
	var RateVal		     ="RateTxt"+ID;
	var GSTPercentageVal ="GSTPer"+ID;
	var QuantityVal		 ="QuantityTxt"+ID;
	
	var RateInclusiveGSTVal="rateinclusiveofgstlbl"+ID;
	var AmountVal		   ="amountlbl"+ID;
	var GSTAmtVal		   ="GSTAmt"+ID;
	
	var Rate=document.getElementById(RateVal).value;
	var GSTPer=document.getElementById(GSTPercentageVal).value;
	var Quantity=document.getElementById(QuantityVal).value;
	//$('#LoggedINRegionRecID').val();
	
	if(GSTPer!='' || GSTPer>0)
	{
	var GSTAmt = (parseFloat(GSTPer)*parseFloat(Rate))/100;
	//alert(DiscountAmt);
	var RateInclusiveOfGST = parseFloat(Rate)+parseFloat(GSTAmt);
	
	document.getElementById(RateInclusiveGSTVal).value=RateInclusiveOfGST.toFixed(2);
	//document.getElementById('rateinclusiveofgstlblHdn').value=RateInclusiveOfGST;	
	document.getElementById(AmountVal).value=(Quantity*RateInclusiveOfGST).toFixed(2);
	//document.getElementById('amountlblHdn').value=Quantity*RateInclusiveOfGST;
	document.getElementById(GSTAmtVal).value=GSTAmt;
	}
	else
	{
	document.getElementById(RateInclusiveGSTVal).value=Rate;
	//document.getElementById('rateinclusiveofgstlblHdn').value=RateInclusiveOfGST;	
	document.getElementById(AmountVal).value=(Quantity*Rate).toFixed(2);
	//document.getElementById('amountlblHdn').value=Quantity*RateInclusiveOfGST;
	document.getElementById(GSTAmtVal).value='';
	}
}


function OnQuantityEditChange(ID)
{
	var QuantityVal		 ="QuantityTxt"+ID;
	var RateInclusiveGSTVal = "rateinclusiveofgstlbl"+ID;
	
	var Quantity=document.getElementById(QuantityVal).value;
	var RateInclusiveOfGST=document.getElementById(RateInclusiveGSTVal).value;
	
	if(Quantity!='')
	{
		OnGSTPerEditChange(ID);
	}
	
}


function ConfirmMainChildDelete(mainchildid)
{
	var PurchaseOrderRecID	= document.getElementById('PurchaseOrderRecID').value.trim();
	var Edit				= document.getElementById('Edit').value.trim();
	
	var Result 			= confirm("Are you sure?");
	
	if(Result==true)
	{
		//do the ajax call
		$.ajax({
			url:'DeletePurchaseOrderChild.php',
			type:'GET',
			data:{mainchildid:mainchildid},
			dataType:'json',
			cache:false,
			success:function(data){		
		},
		complete: function (data) {
			//MainChildDataTableLoad();
			//$("#RetailSalePage").submit();
			window.location.href = 'PurchaseOrderChild.php?Edit='+Edit+'&PurchaseOrderRecID='+PurchaseOrderRecID;
		 },
			error:function(jxhr){
			alert(jxhr.responseText);
		}
		});
	}
}






function openModal()
{
	var PORecID= document.getElementById('PurchaseOrderRecID').value;
	
	$("#largeModal").appendTo("body");
	var dataTable = $('#PurchaseOrderChildModal').DataTable( {
				   "sDom": "<'row mb-1'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6 center'p>>",
    				renderer: 'bootstrap',
					destroy: true,
					"select": {style: 'single'},
					processing: true,
					columns: [
								{className: "resultstdleft" ,width:"8%" },
                                {className: "resultstdleft" ,width:"8%" },
								{className: "resultstdleft" ,width:"8%" },
								{className: "resultstdleft" ,width:"8%" },
								{className: "resultstdleft" ,width:"8%" },
								{className: "resultstdleft" ,width:"8%" },
								{className: "resultstdleft" ,width:"8%" },
                                {className: "resultstdleft" ,width:"8%" },
                                {className: "resultstdleft" ,width:"8%" },
								{className: "resultstdleft" ,width:"8%" },
								{className: "resultstdleft" ,width:"8%" },
								{className: "resultstdleft" ,width:"8%" },
								{className: "resultstdleft" ,width:"8%" }
							
							  ],
					ajax:{
						url:'DisplayPurchaseOrderChildOnModal.php',
						type:'post',
						data:{PORecID:PORecID},

				
						error: function(){  // error handling
							$(".history-grid-error").html("");
							$("#PurchaseOrderChildModal").append('<tbody class="history-grid-error"><tr><th colspan="13">No data found in the server</th></tr></tbody>');					 		$("#PurchaseOrderChildModalTable_processing").css("display","none");

							
						}
						
					},
		serverSide: true,
		paging: true,
		"language": { "emptyTable":  "No data available in table" },
		responsive: true	
				});

	//DisplayModalDataTable('','',0);
}

function OnModalClose()
{
	var PurchaseOrderRecID	= document.getElementById('PurchaseOrderRecID').value.trim();
	var Edit			= document.getElementById('Edit').value.trim();
	
	window.location.href = 'PurchaseOrderChild.php?Edit='+Edit+'&PurchaseOrderRecID='+PurchaseOrderRecID;
	//$("#RetailSalePage").submit();
	/*ModalResetBtnFunction();
	MainChildDataTableLoad();*/
}

$("#largeModal").on("hide.bs.modal", function () {
	OnModalClose();
});




/*********************************************************************************/
function SaveRecord(id,recordid,headrecordid)
{
	var EndUse      				= document.getElementById('EndUse'+id).value;
    var ProductSegment 				= document.getElementById('ProductSegmentText'+id).value;
	var ProductCode 				= document.getElementById('ProductCodeText'+id).value;
	var Product			 			= document.getElementById('productrecid'+id).value;
	var Packsize 					= document.getElementById('packsizerecid'+id).value;
	var ListPrice 					= document.getElementById('listpricelbl'+id).value;
	var Quantity					= document.getElementById('QuantityTxt'+id).value;
	var RateType	 				= document.getElementById('RateType'+id).value;
    var Rate		 				= document.getElementById('RateTxt'+id).value;
	var RateInclusiveOfGST 			= document.getElementById('rateinclusiveofgstlbl'+id).value;
	var Remark						= document.getElementById('Remark'+id).value;
	var DiscountPer 				= document.getElementById('DiscountPer'+id).value;
	
	var DiscountAmt			 		= document.getElementById('DiscountAmt'+id).value;
	var GSTPer				 		= document.getElementById('GSTPer'+id).value;
	var GSTAmt						= document.getElementById('GSTAmt'+id).value;
	
	var Amount		 				= document.getElementById('amountlbl'+id).value;
	var PriceList		 			= document.getElementById('PriceList'+id).value;
	

	if(recordid=='' && (id==0 || id==''))
	{
		var vmode = 'insert';
	}
	else
	{
		var vmode = 'update';	
	}
	
	$.ajax({
        url:'SavePurchaseOrderChildNewEdit.php',
        type:'POST',
        data:{Vmode:vmode,VId:id,VRecID:recordid,PurchaseOrderRecID:headrecordid,ProductSegment:ProductSegment,ProductCode:ProductCode,Product:Product,Packsize:Packsize,ListPrice:ListPrice,Quantity:Quantity,Rate:Rate,RateInclusiveOfGST:RateInclusiveOfGST,Remark:Remark,DiscountPer:DiscountPer,DiscountAmt:DiscountAmt,GSTPer:GSTPer,GSTAmt:GSTAmt,Amount:Amount,PriceList:PriceList,EndUse:EndUse,RateType:RateType},
        dataType:'json',
        cache:false,
        success:function(data){
	//alert(data[0].message);
		//data=JSON.parse(data); //no need if dataType is set to json
				 
		for(var c=0;c<data.length;c++) 
            { 
                
               var status  = data[c].status;
               var message = data[c].message;
			  // var PORecID = data[c].PORecID;
              
               if(status=='Success')
                    {
						
						
						if(recordid=='' && (id==0 || id==''))
						{
							$('#addsuccessdiv').show();
                       	 	$('#addsuccessdiv').html(message); 
                        	$('#adderrordiv').hide();	
							
							PopulatePurchaseOrderChild(headrecordid);
							
							 document.getElementById('EndUse'+id).value='';
                             document.getElementById('ProductSegmentText'+id).value='';
							 document.getElementById('ProductCodeText'+id).value='';
							 document.getElementById('productlbl'+id).value='';
							 document.getElementById('packsizerecid'+id).value='';
							 document.getElementById('listpricelbl'+id).value='';
				 	    	 document.getElementById('QuantityTxt'+id).value='';
							 document.getElementById('RateType'+id).value='';
                             document.getElementById('RateTxt'+id).value='';
							 document.getElementById('rateinclusiveofgstlbl'+id).value='';
							 document.getElementById('Remark'+id).value='';
							 document.getElementById('DiscountPer'+id).value='';
	
							 document.getElementById('DiscountAmt'+id).value='';
							 document.getElementById('GSTPer'+id).value='';
							 document.getElementById('GSTAmt'+id).value='';
	
							 document.getElementById('amountlbl'+id).value='';
							 document.getElementById('packsizelblHdn'+id).value='';
							 document.getElementById('PriceList'+id).value='';
						}
						else
						{
							/*$('#editsuccessdiv'+id).show();
                       	 	$('#editsuccessdiv'+id).html(message);*/ 
                        	$('#editerrordiv'+id).hide();
							
							OnModalClose();
							
						}
   
                    }
                else if(status=='Error')
                    {

						if(recordid=='' && (id==0 || id==''))
						{
							$('#adderrordiv').show();
                        	$('#adderrordiv').html(message);  
                        	$('#addsuccessdiv').hide();
							$(function() {
							setTimeout(function() {
							$("#adderrordiv").hide('blind', {}, 500)
							 }, 5000);
									   });
						}
						else
						{
							$('#editerrordiv'+id).show();
                        	$('#editerrordiv'+id).html(message);  
                        	$('#editsuccessdiv'+id).hide();
							$(function() {
							setTimeout(function() {
							$("#editerrordiv"+id).hide('blind', {}, 500)
   				 				}, 5000);
									   });
						}
						
                        
                    }
            }
           
    },
        error:function(jxhr){
            //alert(jxhr.responseText);
            
			
			if(recordid=='' && (id==0 || id==''))
			{
				$('#adderrordiv').show();
            	$('#adderrordiv').html(jxhr.responseText);  
            	$('#addsuccessdiv').hide();
				$(function() {
				setTimeout(function() {
				$("#adderrordiv").hide('blind', {}, 500)
   				 }, 5000);
						   });
			}
			else
			{
				$('#editerrordiv'+id).show();
            	$('#editerrordiv'+id).html(jxhr.responseText);  
            	$('#editsuccessdiv'+id).hide();
				$(function() {
				setTimeout(function() {
				$("#editerrordiv"+id).hide('blind', {}, 500)
   				 }, 5000);
						   });
			}  

    },
	complete:function(data) {
		if(vmode=='insert')
		{
			PopulatePurchaseOrderChild(headrecordid);
		}
	}
    });
	
}


function PopulatePurchaseOrderChild(PORecID)
{

var dataTable = $('#PurchaseOrderChildModal').DataTable( {
				   "sDom": "<'row mb-1'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6 center'p>>",
    				renderer: 'bootstrap',
					destroy: true,
					"select": {style: 'single'},
					processing: true,
					columns: [
								{className: "resultstdleft" ,width:"9%" },
								{className: "resultstdleft" ,width:"9%" },
								{className: "resultstdleft" ,width:"9%" },
								{className: "resultstdleft" ,width:"9%" },
								{className: "resultstdleft" ,width:"9%" },
								{className: "resultstdleft" ,width:"9%" },
								{className: "resultstdleft" ,width:"9%" },
								{className: "resultstdleft" ,width:"9%" },
                                {className: "resultstdleft" ,width:"9%" },
                                {className: "resultstdleft" ,width:"9%" },
								{className: "resultstdleft" ,width:"9%" },
								{className: "resultstdleft" ,width:"9%" },
								{className: "resultstdleft" ,width:"9%" }
							
							  ],
					ajax:{
						url:'DisplayPurchaseOrderChildOnModal.php',
						type:'post',
						data:{PORecID:PORecID},

				
						error: function(){  // error handling
							$(".history-grid-error").html("");
							$("#PurchaseOrderChildModal").append('<tbody class="history-grid-error"><tr><th colspan="13">No data found in the server</th></tr></tbody>');					 		$("#PurchaseOrderChildModalTable_processing").css("display","none");

							
						}
						
					},
		serverSide: true,
		paging: true,
		"language": { "emptyTable":  "No data available in table" },
		responsive: true	
				});


}


/***************************************************************************************************************/
$("#productlbl").on('input',function(){
	document.getElementById('ProductCodeText').value='';
	document.getElementById('QuantityTxt').value='';
	document.getElementById('DiscountPer').value='';
	document.getElementById('RateTxt').value='';
	document.getElementById('GSTPer').value='';
	document.getElementById('packsizelblHdn').value='';
	document.getElementById('listpricelbl').value='';
	document.getElementById('rateinclusiveofgstlbl').value='';
	document.getElementById('amountlbl').value='';
//	document.getElementById('ProductText').value='';
	$('#ProductCodeList').find('option').remove().end(); 
	$('#ProductList').find('option').remove().end(); //clear the customer ddl
	$('#PackSizeList').find('option').remove().end();
	//$("#listpricelbl").empty();
	$("#packsizelbl").empty();
	packsizecondition=[];
	//$("#productlbl").empty();
	 var PurchaseOrderRecID=document.getElementById('PurchaseOrderRecID').value;
 	 var product		   = document.getElementById('productlbl').value; // returns value
	
	var productlength   = document.getElementById('productlbl').value.length;
	//alert(productlength);
    //do the ajax call
	
	if(productlength>=3)
	{
	
	$.ajax({
        url:'getProductNameOnProductinput.php',
        type:'GET',
        data:{Product:product,PurchaseOrderRecID:PurchaseOrderRecID},
        dataType:'json',
        cache:false,
        success:function(data){
			
			var pn = document.getElementById('ProductList');  
		for(var c=0;c<data.length;c++)
		{	
			var option = document.createElement('option');						
			option.text  = data[c].ProductName; 
			pn.appendChild(option);
		}
		
	var product		   = document.getElementById('productlbl').value;
	$.ajax({
        url:'getProductCodeCountOnProduct.php',
        type:'GET',
        data:{Product:product,PurchaseOrderRecID:PurchaseOrderRecID},
        dataType:'json',
        cache:false,
        success:function(data){
		for(var c=0;c<data.length;c++)
		{	
			var ProductCodeCount = data[c].ProductCodeCount;
		}
		/********************************************************************/
			$.ajax({
				url:'getPackSizeOnProduct.php',
				type:'GET',
				data:{Product:product,PurchaseOrderRecID:PurchaseOrderRecID},
				dataType:'json',
				cache:false,
				success:function(data){
				
				var ps = document.getElementById('PackSizeList');  
					
					for(var d=0;d<data.length;d++)
						{	
							if(ProductCodeCount==1)
							{
								//alert(data[d].PackSize);
								document.getElementById('packsizelblHdn').value=data[d].PackSize;
								document.getElementById('packsizerecid').value=data[d].PackSizeRecID;
								document.getElementById('ProductSegmentText').value=data[d].ProductSegment;
								document.getElementById('listpricelbl').value=data[d].ListPrice;
								document.getElementById('productrecid').value=data[d].ProductRecID;
								var option = document.createElement('option');						
								option.text  = data[d].PackSize; 
								ps.appendChild(option);
								
								
							}
							else
							{
								document.getElementById('ProductSegmentText').value=data[d].ProductSegment;
								document.getElementById('productrecid').value=data[d].ProductRecID;
								var option = document.createElement('option');
								option.text  = data[d].PackSize;						 
								ps.appendChild(option);
								
								packsizecondition.push(data[d].condition);
							}
						}
				}
				   });
				
					$.ajax({
						url:'getProductCodeOnProduct.php',
						type:'GET',
						data:{Product:product,PurchaseOrderRecID:PurchaseOrderRecID},
						dataType:'json',
						cache:false,
						success:function(data){
				
					//data=JSON.parse(data); //no need if dataType is set to json
					var ddl = document.getElementById('ProductCodeList');  
						
						
					
						for(var c=0;c<data.length;c++)
						{ 
							if(ProductCodeCount==1)
							{
								document.getElementById('ProductCodeText').value=data[c].ProductCode;
								var option = document.createElement('option');
								option.text  = data[c].ProductCode;
								ddl.appendChild(option);
								/*******************************************************/
									//$("#packsizelbl").empty();
									$("#listpricelbl").empty();
									 var PurchaseOrderRecID=document.getElementById('PurchaseOrderRecID').value;
									 var productcode = document.getElementById('ProductCodeText').value; // returns value

										$.ajax({
											url:'getListPriceAndPacksizeOnProductCode.php',
											type:'GET',
											data:{ProductCode:productcode,PurchaseOrderRecID:PurchaseOrderRecID},
											dataType:'json',
											cache:false,
											success:function(data){
									
										//data=JSON.parse(data); //no need if dataType is set to json
										 
										for(var c=0;c<data.length;c++)
										{ 

										//	$("#packsizelbl").empty();
											$("#listpricelbl").empty();
											$("#listpricelblHdn").empty();
											//$("#packsizelblHdn").empty();
											if(productcode!='')
											{
												$("#listpricelbl").append(data[c].ListPrice);
												$("#packsizelbl").append(data[c].PackSize);
												document.getElementById('listpricelblHdn').value=data[c].ListPrice;
												document.getElementById('packsizelblHdn').value=data[c].PackSize;
												document.getElementById('packsizerecid').value=data[c].PackSizeRecID;
										
											}
											
										}
									},
										error:function(jxhr){
										//alert(jxhr.responseText);
								
									}
									});
									/***************************************************************/
							}
							else
							{
								var option = document.createElement('option');
								
								option.text  = data[c].ProductCode;
														 
								ddl.appendChild(option);
							}
						}
					
				},
					error:function(jxhr){
					alert(jxhr.responseText);
			
				}
				}); 
			
		
		/*********************************************************************************/
		},//productcodecount close
        error:function(jxhr){
        alert(jxhr.responseText);

    }
		   });
	
		}
		});
	
	}
	
});
/************************************************************************************************************************/



$("#packsizelblHdn").on('input',function(){
	document.getElementById('ProductCodeText').value='';
	document.getElementById('QuantityTxt').value='';
	document.getElementById('DiscountPer').value='';
	document.getElementById('RateTxt').value='';
	document.getElementById('GSTPer').value='';
	//document.getElementById('packsizelblHdn').value='';
	document.getElementById('listpricelbl').value='';
	document.getElementById('rateinclusiveofgstlbl').value='';
	document.getElementById('amountlbl').value='';
//	document.getElementById('ProductText').value='';
	$('#ProductCodeList').find('option').remove().end(); //clear the customer ddl
	//$('#PackSizeList').find('option').remove().end();
	//$("#listpricelbl").empty();
	//$("#packsizelbl").empty();
	//$("#productlbl").empty();
	 var PurchaseOrderRecID=document.getElementById('PurchaseOrderRecID').value;
 	 var product		   = document.getElementById('productlbl').value; // returns value
	 var packsize		   = document.getElementById('packsizelblHdn').value;
	 
	 var arraylength = packsizecondition.length;
	 
	 for(var a=0;a<arraylength;a++)
	 {
		 var arraysplit = packsizecondition[a].split('-');
		 if(arraysplit[0]==packsize)
		 {
			var conditionval1= arraysplit[1]; 
		 }
		// split(packsizecondition[a])
	 }
	 $.ajax({
        url:'getProductCodeOnPacksize.php',
        type:'GET',
        data:{Product:product,PackSize:packsize,Condition:conditionval1,PurchaseOrderRecID:PurchaseOrderRecID},
        dataType:'json',
        cache:false,
        success:function(data){
			
		var ps = document.getElementById('ProductCodeList');  
					
					for(var d=0;d<data.length;d++)
						{		
								
								document.getElementById('ProductCodeText').value=data[d].ProductCode;
								document.getElementById('ProductSegmentText').value=data[d].ProductSegment;
								document.getElementById('listpricelbl').value=data[d].ListPrice;
								var option = document.createElement('option');						
								option.text  = data[d].ProductCode; 
								ps.appendChild(option);
							
						}
		}
		
			});
});



function ProductNameChange(ID)
{
	var ProductCodeVal = "ProductCodeText"+ID;
	var ProductSegmentVal="ProductSegmentText"+ID;
	var ListPriceLbl   = "listpricelbl"+ID;
	//var ProductNameVal = "ProductNameTxt"+ID;
	var ProductHdn	   = "productrecidHdn"+ID;
	var PackSizeLbl	   = "packsizerecid"+ID;
	var ProductLbl	   = "productrecid"+ID;
	var QuantityVal	   = "QuantityTxt"+ID;
	var DiscountPercentageVal ="DiscountPer"+ID;
	var RateVal				  ="RateTxt"+ID;
	var GSTPercentageVal	  ="GSTPer"+ID;
	
	var RateInclusiveGSTLbl	  ="rateinclusiveofgstlbl"+ID;
	var AmountLbl			  ="amountlbl"+ID;
	
	var ProductCodeList		  = "ProductCodeList"+ID;
	
	var ProductList		 	  = "ProductList"+ID;
	var PacksizeList		  = "PacksizeList"+ID;
$('#ProductList').find('option').remove().end(); 
$('#PacksizeList').find('option').remove().end(); 
$('#ProductCodeList').find('option').remove().end(); 
	//document.getElementById(ProductHdn).value='';
	document.getElementById(ProductCodeVal).value='';
	document.getElementById(PackSizeLbl).value='';
	document.getElementById(ProductSegmentVal).value='';
	document.getElementById(QuantityVal).value='';
	document.getElementById(DiscountPercentageVal).value='';
	document.getElementById(ListPriceLbl).value='';
	document.getElementById(RateVal).value='';
	document.getElementById(GSTPercentageVal).value='';
	document.getElementById(RateInclusiveGSTLbl).value='';
	document.getElementById(AmountLbl).value='';
	packsizecondition=[];
	var PurchaseOrderRecID=document.getElementById('PurchaseOrderRecID').value;
	var product		   = document.getElementById(ProductHdn).value; // returns value
	var productlength   = document.getElementById(ProductHdn).value.length;
	//alert(productlength);
    //do the ajax call
	
	if(productlength>=3)
	{
	
	$.ajax({
        url:'getProductNameOnProductinput.php',
        type:'GET',
        data:{Product:product,PurchaseOrderRecID:PurchaseOrderRecID},
        dataType:'json',
        cache:false,
        success:function(data){
			
			var pn = document.getElementById('ProductList');  
		for(var c=0;c<data.length;c++)
		{	
			var option = document.createElement('option');						
			option.text  = data[c].ProductName; 
			pn.appendChild(option);
		}
		
	var product		   = document.getElementById(ProductHdn).value;
	$.ajax({
        url:'getProductCodeCountOnProduct.php',
        type:'GET',
        data:{Product:product,PurchaseOrderRecID:PurchaseOrderRecID},
        dataType:'json',
        cache:false,
        success:function(data){
		for(var c=0;c<data.length;c++)
		{	
			var ProductCodeCount = data[c].ProductCodeCount;
		}
		/********************************************************************/
			$.ajax({
				url:'getPacksizeOnProduct.php',
				type:'GET',
				data:{Product:product,PurchaseOrderRecID:PurchaseOrderRecID},
				dataType:'json',
				cache:false,
				success:function(data){
				
				var ps = document.getElementById('PacksizeList');  
					
					for(var d=0;d<data.length;d++)
						{	
							if(ProductCodeCount==1)
							{
								//alert(data[d].PackSize);
								document.getElementById(PackSizeLbl).value=data[d].PackSize;
								//document.getElementById('packsizerecid').value=data[d].PackSizeRecID;
								document.getElementById(ProductSegmentVal).value=data[d].ProductSegment;
								document.getElementById(ListPriceLbl).value=data[d].ListPrice;
								document.getElementById(ProductLbl).value=data[d].ProductRecID;
								
								var option = document.createElement('option');						
								option.text  = data[d].PackSize; 
								ps.appendChild(option);
							}
							else
							{
								document.getElementById(ProductSegmentVal).value=data[d].ProductSegment;
								document.getElementById(ProductLbl).value=data[d].ProductRecID;
								var option = document.createElement('option');
								option.text  = data[d].PackSize;						 
								ps.appendChild(option);
								
								packsizecondition.push(data[d].condition);
							}
						}
				}
				   });
				
					$.ajax({
						url:'getProductCodeOnProduct.php',
						type:'GET',
						data:{Product:product,PurchaseOrderRecID:PurchaseOrderRecID},
						dataType:'json',
						cache:false,
						success:function(data){
				
					//data=JSON.parse(data); //no need if dataType is set to json
					var ddl = document.getElementById('ProductCodeList');  
						
						
					
						for(var c=0;c<data.length;c++)
						{ 
							if(ProductCodeCount==1)
							{
								document.getElementById(ProductCodeVal).value=data[c].ProductCode;
								var option = document.createElement('option');
								option.text  = data[c].ProductCode;
								ddl.appendChild(option);
								/*******************************************************/
									//$("#packsizelbl").empty();
									$("#listpricelbl").empty();
									 var PurchaseOrderRecID=document.getElementById('PurchaseOrderRecID').value;
									 var productcode = document.getElementById(ProductCodeVal).value; // returns value

										$.ajax({
											url:'getListPriceAndPacksizeOnProductCode.php',
											type:'GET',
											data:{ProductCode:productcode,PurchaseOrderRecID:PurchaseOrderRecID},
											dataType:'json',
											cache:false,
											success:function(data){
									
										//data=JSON.parse(data); //no need if dataType is set to json
										 
										for(var c=0;c<data.length;c++)
										{ 

										//	$("#packsizelbl").empty();
											$("#listpricelbl").empty();
											$("#listpricelblHdn").empty();
											//$("#packsizelblHdn").empty();
											if(productcode!='')
											{
												$("#listpricelbl").append(data[c].ListPrice);
												$("#packsizelbl").append(data[c].PackSize);
												document.getElementById(ListPriceLbl).value=data[c].ListPrice;
												document.getElementById(PackSizeLbl).value=data[c].PackSize;
												//document.getElementById('packsizerecid').value=data[c].PackSizeRecID;
										
											}
											
										}
									},
										error:function(jxhr){
										//alert(jxhr.responseText);
								
									}
									});
									/***************************************************************/
							}
							else
							{
								var option = document.createElement('option');
								
								option.text  = data[c].ProductCode;
														 
								ddl.appendChild(option);
							}
						}
					
				},
					error:function(jxhr){
					alert(jxhr.responseText);
			
				}
				}); 
			
		
		/*********************************************************************************/
		},//productcodecount close
        error:function(jxhr){
        alert(jxhr.responseText);

    }
		   });
	
		}
		});
	
	}
	
	
}


function PackSizeChange(ID)
{
	var ProductCodeVal = "ProductCodeText"+ID;
	var ProductSegmentVal="ProductSegmentText"+ID;
	var ListPriceLbl   = "listpricelbl"+ID;
	//var ProductNameVal = "ProductNameTxt"+ID;
	var ProductHdn	   = "productrecidHdn"+ID;
	var PackSizeLbl	   = "packsizerecid"+ID;
	var ProductLbl	   = "productrecid"+ID;
	var QuantityVal	   = "QuantityTxt"+ID;
	var DiscountPercentageVal ="DiscountPer"+ID;
	var RateVal				  ="RateTxt"+ID;
	var GSTPercentageVal	  ="GSTPer"+ID;
	
	var RateInclusiveGSTLbl	  ="rateinclusiveofgstlbl"+ID;
	var AmountLbl			  ="amountlbl"+ID;
	
	var ProductCodeList		  = "ProductCodeList"+ID;
	document.getElementById(ProductHdn).value='';
	document.getElementById(ProductCodeVal).value='';
//	document.getElementById(PackSizeLbl).value='';
	document.getElementById(ProductSegmentVal).value='';
	document.getElementById(QuantityVal).value='';
	document.getElementById(DiscountPercentageVal).value='';
	document.getElementById(ListPriceLbl).value='';
	document.getElementById(RateVal).value='';
	document.getElementById(GSTPercentageVal).value='';
	document.getElementById(RateInclusiveGSTLbl).value='';
	document.getElementById(AmountLbl).value='';
	 var PurchaseOrderRecID=document.getElementById('PurchaseOrderRecID').value;
 	 var product		   = document.getElementById(ProductHdn).value; // returns value
	 var packsize		   = document.getElementById(PackSizeLbl).value;
	 var arraylength = packsizecondition.length;
	 
	
	 if(packsize!='' && product!='')
	 {
	
			 $.ajax({
				url:'getProductCodeOnPacksize.php',
				type:'GET',
				data:{Product:product,PackSize:packsize,PurchaseOrderRecID:PurchaseOrderRecID},
				dataType:'json',
				cache:false,
				success:function(data){
					
				var ps = document.getElementById('ProductCodeList');  
							
							for(var d=0;d<data.length;d++)
								{	
										document.getElementById(ProductCodeVal).value=data[d].ProductCode;
										document.getElementById(ProductSegmentVal).value=data[d].ProductSegment;
										document.getElementById(ListPriceLbl).value=data[d].ListPrice;
										var option = document.createElement('option');						
										option.text  = data[d].ProductCode; 
										ps.appendChild(option);
									
								}
				},
				error:function(jxhr){
				alert(jxhr.responseText);
		
			}
				
		});
	 }
	 else
	 {
		toastr.error("Enter Both Product Name and PackSize !");
		document.getElementById(ProductHdn).focus();
		return false;		 
	 }
	
}




function SavenewRecord(headrecordid)
{
    var SameCustomer =	document.getElementById('SameCustomer').checked;
    var SameDistributor =	document.getElementById('SameDistributor').checked;
    var PurchaseOrderRecID = headrecordid;
    
    if(SameCustomer==0 && SameDistributor==0)
    {
        toastr.error("Check atleast one option !");
        return false;	
    }
    else
    {
        if(SameCustomer==1)
        {
           // var vmode = 1;
            
            window.location.href = 'PurchaseOrderNewEdit.php?Edit=&PrevPORecID='+PurchaseOrderRecID+'&PurchaseOrderRecID=&vmode=1';
            
        }
        
        if(SameDistributor==1)
        {
            //var vmode = 2;
            window.location.href = 'PurchaseOrderNewEdit.php?Edit=&PrevPORecID='+PurchaseOrderRecID+'&PurchaseOrderRecID=&vmode=2';    
        }
    }
    
}