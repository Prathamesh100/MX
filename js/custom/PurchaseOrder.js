// JavaScript Document
$Global = 0;

function RegionChangeView(RegionID,Terr,Head)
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


function TerritoryChangeView(RegionID,TerritoryID,Reg,Head)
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



function populateSalesOfficer()
{
	/*var Region 		= $('#RegionCmb').find("option:selected").attr('value'); // returns value
    var Territory 	= $('#TerritoryCmb').find("option:selected").attr('value'); // returns value
	var Headquarter = $('#HeadquarterCmb').find("option:selected").attr('value'); // returns value*/
    var LogInRegionApplicable = document.getElementById('RegionApplicable').value;
	var LogInTerritoryApplicable = document.getElementById('TerritoryApplicable').value;
	var LogInHeadquarterApplicable = document.getElementById('HeadquarterApplicable').value;
	
	if(LogInRegionApplicable==1)
	{
    	var Region 		= $('#LoggedINRegionRecID').val(); // returns value
	}
	else
	{
		var Region 		= $('#RegionRecID').val();
	}
	
	if(LogInTerritoryApplicable==1)
	{
    	var Territory 		= $('#LoggedINTerritoryRecID').val(); // returns value
	}
	else
	{
		var Territory 		= $('#TerritoryRecID').val();
	}
	
	if(LogInHeadquarterApplicable==1)
	{
    	var Headquarter 		= $('#LoggedINHeadquarterRecID').val(); // returns value
	}
	else
	{
		var Headquarter 		= $('#RegionTerritoryHQRecID').val();
	}

    
    $('#EmployeeRecID').find('option').remove().end(); //clear the distributor ddl
	 
	
    //do the ajax call
    $.ajax({
        url:'getSalesOfficer.php',
        type:'GET',
        data:{Region:Region,Territory:Territory,Headquarter:Headquarter},
        dataType:'json',
        cache:false,
        success:function(data){
			
		var ddl = document.getElementById('EmployeeRecID');  	
		 
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			option.value = data[c].ERecID;
			option.text  = data[c].EName;
			                         
			ddl.appendChild(option);
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
}



function populateDistributor()
{
	/*var Region 		= $('#RegionCmb').find("option:selected").attr('value'); // returns value
    var Territory 	= $('#TerritoryCmb').find("option:selected").attr('value'); // returns value
	var Headquarter = $('#HeadquarterCmb').find("option:selected").attr('value'); // returns value*/
    var LogInRegionApplicable = document.getElementById('RegionApplicable').value;
	var LogInTerritoryApplicable = document.getElementById('TerritoryApplicable').value;
	var LogInHeadquarterApplicable = document.getElementById('HeadquarterApplicable').value;
	
	if(LogInRegionApplicable==1)
	{
    	var Region 		= $('#LoggedINRegionRecID').val(); // returns value
	}
	else
	{
		var Region 		= $('#RegionRecID').val();
	}
	
	if(LogInTerritoryApplicable==1)
	{
    	var Territory 		= $('#LoggedINTerritoryRecID').val(); // returns value
	}
	else
	{
		var Territory 		= $('#TerritoryRecID').val();
	}
	
	if(LogInHeadquarterApplicable==1)
	{
    	var Headquarter 		= $('#LoggedINHeadquarterRecID').val(); // returns value
	}
	else
	{
		var Headquarter 		= $('#RegionTerritoryHQRecID').val();
	}

    
    //$('#DistributorRecID').find('option').remove().end(); //clear the distributor ddl
	 
	$('#DistributorList').find('option').remove().end();
    //do the ajax call
    $.ajax({
        url:'getDistributor.php',
        type:'GET',
        data:{Region:Region,Territory:Territory,Headquarter:Headquarter},
        dataType:'json',
        cache:false,
        success:function(data){
			
		//var ddl = document.getElementById('DistributorRecID');  
            
        var ddl = document.getElementById('DistributorList');
		 
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			//option.value = data[c].DRecID;
			option.text  = data[c].DName;
			                         
			ddl.appendChild(option);
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
}



function populateCustomer()
{
	/*var Region 		= $('#RegionCmb').find("option:selected").attr('value'); // returns value
    var Territory 	= $('#TerritoryCmb').find("option:selected").attr('value'); // returns value
	var Headquarter = $('#HeadquarterCmb').find("option:selected").attr('value'); // returns value*/
    var LogInRegionApplicable = document.getElementById('RegionApplicable').value;
	var LogInTerritoryApplicable = document.getElementById('TerritoryApplicable').value;
	var LogInHeadquarterApplicable = document.getElementById('HeadquarterApplicable').value;
	
	if(LogInRegionApplicable==1)
	{
    	var Region 		= $('#LoggedINRegionRecID').val(); // returns value
	}
	else
	{
		var Region 		= $('#RegionRecID').val();
	}
	
	if(LogInTerritoryApplicable==1)
	{
    	var Territory 		= $('#LoggedINTerritoryRecID').val(); // returns value
	}
	else
	{
		var Territory 		= $('#TerritoryRecID').val();
	}
	
	if(LogInHeadquarterApplicable==1)
	{
    	var Headquarter 		= $('#LoggedINHeadquarterRecID').val(); // returns value
	}
	else
	{
		var Headquarter 		= $('#RegionTerritoryHQRecID').val();
	}

    
    //$('#CustomerRecID').find('option').remove().end(); //clear the distributor ddl
	 
	$('#CustomerList').find('option').remove().end();
    
    //do the ajax call
    $.ajax({
        url:'getCustomer.php',
        type:'GET',
        data:{Region:Region,Territory:Territory,Headquarter:Headquarter},
        dataType:'json',
        cache:false,
        success:function(data){
			
		//var ddl = document.getElementById('CustomerRecID');  
            
        var ddl = document.getElementById('CustomerList');
		 
		for(var c=0;c<data.length;c++)
		{ 
			var option = document.createElement('option');
			
			//option.value = data[c].CRecID;
			option.text  = data[c].CName;
			                         
			ddl.appendChild(option);
		}
    },
        error:function(jxhr){
        alert(jxhr.responseText);

    }
    }); 
}



function ValidatePurchaseOrder()
{
	var RegionRecID	  			=document.getElementById('RegionRecID').value;
	var TerritoryRecID			=document.getElementById('TerritoryRecID').value;
	var HeadquarterRecID		=document.getElementById('RegionTerritoryHQRecID').value;
	var EmployeeRecID			=document.getElementById('EmployeeRecID').value;
	
	var OrderType				=document.getElementById('OrderType').value;
	var DistributorRecID		=document.getElementById('DistributorRecID').value;
	var CustomerRecID			=document.getElementById('CustomerRecID').value;
	var OrderReferenceNo		=document.getElementById('OrderReferenceNo').value;
	var OrderDate				=document.getElementById('OrderDate').value;
	//alert(OrderType);
	if(RegionRecID!='')
	{
		if(TerritoryRecID!='')
		{
			if(HeadquarterRecID!='')
			{
				if(EmployeeRecID!='')
				{
					if(OrderType!='')
					{
						if(CustomerRecID!='')
						{
							if(OrderType==2)
							{
								if(DistributorRecID!='')
								{
									if(OrderReferenceNo!='')
									{
										if(OrderDate!='')
										{
											return true;
										}
										else
										{
											toastr.error("Enter Order Date!");
											document.getElementById('OrderDate').focus();
											return false;
										}
									}
									else
									{
										toastr.error("Enter Order Reference No.!");
										document.getElementById('OrderReferenceNo').focus();
										return false;	
									}
								}
								else
								{
									toastr.error("Select Distributor.!");
									document.getElementById('DistributorRecID').focus();
									return false;	
								}
							}
							else
							{
								if(OrderReferenceNo!='')
								{
									if(OrderDate!='')
									{
										return true;
									}
									else
									{
										toastr.error("Enter Order Date!");
										document.getElementById('OrderDate').focus();
										return false;
									}
								}
								else
								{
									toastr.error("Enter Order Reference No.!");
									document.getElementById('OrderReferenceNo').focus();
									return false;	
								}
							}
						}
						else
						{
							toastr.error("Select Customer!");
							document.getElementById('CustomerRecID').focus();
							return false;
						}
					}
					else
					{
						toastr.error("Select Order Type!");
						document.getElementById('OrderType').focus();
						return false;
					}
				}
				else
				{
					toastr.error("Select SO!");
					document.getElementById('EmployeeRecID').focus();
					return false;
				}
			}
			else
			{
				toastr.error("Select Headquarter!");
				document.getElementById('RegionTerritoryHQRecID').focus();
				return false;
			}
		}
		else
		{
			toastr.error("Select Territory!");
			document.getElementById('TerritoryRecID').focus();
			return false;
		}
	}
	else
	{
		toastr.error("Select Region!");
		document.getElementById('RegionRecID').focus();
		return false;
	}
}
/******************************************************************************/

$("#ProductSegmentText").on('input',function(){
	document.getElementById('ProductCodeText').value='';
	document.getElementById('Quantity').value='';
	document.getElementById('DiscountPer').value='';
	document.getElementById('Rate').value='';
	document.getElementById('GSTPer').value='';
	document.getElementById('rateinclusiveofgstlbl').innerText='';
	document.getElementById('amountlbl').innerText='';
//	document.getElementById('ProductText').value='';
	$('#ProductCodeList').find('option').remove().end(); //clear the customer ddl
	$('#ProductList').find('option').remove().end();
	$("#listpricelbl").empty();
	$("#packsizelbl").empty();
	$("#productlbl").empty();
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
		}
		/********************************************************************/
					$.ajax({
						url:'getProductCodeOnProductSegment.php',
						type:'GET',
						data:{ProductSegment:productsegment,PurchaseOrderRecID:PurchaseOrderRecID},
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
									$("#packsizelbl").empty();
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

											$("#packsizelbl").empty();
											$("#listpricelbl").empty();
											$("#listpricelblHdn").empty();
											$("#packsizelblHdn").empty();
											$("#productlbl").empty();
											$("#productlblHdn").empty();
											if(productcode!='')
											{
												$("#listpricelbl").append(data[c].ListPrice);
												$("#packsizelbl").append(data[c].PackSize);
												$("#productlbl").append(data[c].ProductName);
												document.getElementById('listpricelblHdn').value=data[c].ListPrice;
												document.getElementById('packsizelblHdn').value=data[c].PackSize;
												document.getElementById('packsizerecid').value=data[c].PackSizeRecID;
												
												document.getElementById('productlblHdn').value=data[c].ProductName;
												document.getElementById('productrecid').value=data[c].ProductRecID;
												
												//document.getElementById('ProductText').value=data[c].ProductName;
												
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





/************************************************************************************/
/*
$("#ProductText").on('input',function(){
	document.getElementById('ProductCodeText').value='';
	$('#ProductCodeList').find('option').remove().end(); //clear the customer ddl
	$("#listpricelbl").empty();
	$("#packsizelbl").empty();
	 var PurchaseOrderRecID=document.getElementById('PurchaseOrderRecID').value;
 	 var product = document.getElementById('ProductText').value; // returns value
	//alert(product);
    //do the ajax call
	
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
				/*	$.ajax({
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
								/*	$("#packsizelbl").empty();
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

											$("#packsizelbl").empty();
											$("#listpricelbl").empty();
											$("#listpricelblHdn").empty();
											$("#packsizelblHdn").empty();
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
										alert(jxhr.responseText);
								
									}
									});
									/***************************************************************/
						/*	}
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
	/*	},//productcodecount close
        error:function(jxhr){
        alert(jxhr.responseText);

    }
		   });
	
});

*/

$("#ProductCodeText").on('input',function(){
	//document.getElementById('ProductCodeText').value='';
	//$('#ProductCodeList').find('option').remove().end(); //clear the customer ddl
	$("#packsizelbl").empty();
	$("#listpricelbl").empty();
	$("#productlbl").empty();
	document.getElementById('ProductSegmentText').value='';
	document.getElementById('Quantity').value='';
	document.getElementById('DiscountPer').value='';
	document.getElementById('Rate').value='';
	document.getElementById('GSTPer').value='';
	document.getElementById('rateinclusiveofgstlbl').innerText='';
	document.getElementById('amountlbl').innerText='';
	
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
			$("#listpricelbl").empty();
			$("#listpricelblHdn").empty();
			$("#packsizelblHdn").empty();
			$("#productlbl").empty();
			$("#productlblHdn").empty();
			//document.getElementById('ProductText').value='';
			document.getElementById('ProductSegmentText').value='';
			if(productcode!='')
			{
				
				$("#listpricelbl").append(data[c].ListPrice);
				$("#packsizelbl").append(data[c].PackSize);
				$("#productlbl").append(data[c].ProductName);
				document.getElementById('listpricelblHdn').value=data[c].ListPrice;
				document.getElementById('packsizelblHdn').value=data[c].PackSize;
				document.getElementById('packsizerecid').value=data[c].PackSizeRecID;
				//document.getElementById('ProductText').value=data[c].ProductName;
				document.getElementById('productlblHdn').value=data[c].ProductName;
				document.getElementById('productrecid').value=data[c].ProductRecID;
				
				document.getElementById('ProductSegmentText').value=data[c].ProductSegment;
				
				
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


function OnDiscountPercentageChange()
{
	var DiscountPer=document.getElementById('DiscountPer').value;
	var listpricelbl=document.getElementById('listpricelbl').innerText;
	var GSTPer=document.getElementById('GSTPer').value;
	//$('#LoggedINRegionRecID').val();
	
	if(DiscountPer!='' && DiscountPer>0)
	{
		var DiscountAmt = (parseFloat(listpricelbl)*parseFloat(DiscountPer))/100;
		//alert(DiscountAmt);
		var Rate = listpricelbl- DiscountAmt;
		
		document.getElementById('Rate').value=Rate;
		document.getElementById('DiscountAmt').value=DiscountAmt;
	}
	else
	{
		document.getElementById('Rate').value=listpricelbl;
		document.getElementById('DiscountAmt').value='';
	}
	
	if(DiscountPer!='' && Rate!='')
	{
		OnGSTPerChange();
	}
}



function OnRateChange()
{
	var Rate=document.getElementById('Rate').value;
	var listpricelbl=document.getElementById('listpricelbl').innerText;
	var GSTPer=document.getElementById('GSTPer').value;
	
	//$('#LoggedINRegionRecID').val();
	
	var DiscountAmt = (parseFloat(Rate)-parseFloat(listpricelbl));
	//alert(DiscountAmt);
	var DiscountPer = (DiscountAmt*100)/listpricelbl;
	
	var DiscountPercentage =Math.abs(DiscountPer);
	
	document.getElementById('DiscountPer').value=DiscountPercentage;
	
	document.getElementById('DiscountAmt').value=DiscountAmt;
	
	if(Rate!='')
	{
		OnGSTPerChange();
	}
}



function OnGSTPerChange()
{
	var Rate=document.getElementById('Rate').value;
	var GSTPer=document.getElementById('GSTPer').value;
	var Quantity=document.getElementById('Quantity').value;
	//$('#LoggedINRegionRecID').val();
	
	var GSTAmt = (parseFloat(GSTPer)*parseFloat(Rate))/100;
	//alert(DiscountAmt);
	var RateInclusiveOfGST = parseFloat(Rate)+parseFloat(GSTAmt);
	
	if(GSTPer!='' || GSTPer>0)
	{
	document.getElementById('rateinclusiveofgstlbl').innerText=RateInclusiveOfGST.toFixed(2);
	document.getElementById('rateinclusiveofgstlblHdn').value=RateInclusiveOfGST.toFixed(2);
	
	document.getElementById('amountlbl').innerText=(Quantity*RateInclusiveOfGST).toFixed(2);
	document.getElementById('amountlblHdn').value=(Quantity*RateInclusiveOfGST).toFixed(2);
	
	document.getElementById('GSTAmt').value=GSTAmt;
	}
	else
	{
		
		document.getElementById('rateinclusiveofgstlbl').innerText=Rate;
		document.getElementById('rateinclusiveofgstlblHdn').value=Rate;
		
		document.getElementById('amountlbl').innerText=(Quantity*Rate).toFixed(2);
		document.getElementById('amountlblHdn').value=(Quantity*Rate).toFixed(2);	
		
		document.getElementById('GSTAmt').value='';
	}
}

function OnQuantityChange()
{
	var Quantity=document.getElementById('Quantity').value;
	var RateInclusiveOfGST=document.getElementById('rateinclusiveofgstlbl').innerText;
	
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
	var Quantity	     = document.getElementById('Quantity');
	var Rate		 	 = document.getElementById('Rate');
	var GSTPer		 	 = document.getElementById('GSTPer');
	
	var Packsize		= document.getElementById('packsizerecid').value;
	var PurchaseOrderRecID=document.getElementById('PurchaseOrderRecID').value;
//	alert(Packsize);
	if(ProductSegment.value!='')
	{
		/*if(Product.value!='')
		{*/
			if(ProductCode.value!='')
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
	var ProductCodeVal = "ProductCodeTxt"+ID;
	var ProductSegmentVal="ProductSegmentTxt"+ID;
	var ListPriceLbl   = "ListPriceTxt"+ID;
	//var ProductNameVal = "ProductNameTxt"+ID;
	var PackSizeLbl	   = "PackSizeTxt"+ID;
	var ProductLbl	   = "ProductTxt"+ID;
	var QuantityVal	   = "QuantityTxt"+ID;
	var DiscountPercentageVal ="DiscountPercentageTxt"+ID;
	var RateVal				  ="RateTxt"+ID;
	var GSTPercentageVal	  ="GSTPercentageTxt"+ID;
	
	var RateInclusiveGSTLbl	  ="RateInclusiveGSTTxt"+ID;
	var AmountLbl			  ="AmountTxt"+ID;
	
	document.getElementById(ProductCodeVal).value='';
	
	$('#ProductCodeList').find('option').remove().end(); //clear the product code ddl
	
	$("#"+ListPriceLbl).empty();
	$("#"+PackSizeLbl).empty();
	$("#"+ProductLbl).empty();
	document.getElementById(QuantityVal).value='';
	document.getElementById(DiscountPercentageVal).value='';
	document.getElementById(RateVal).value='';
	document.getElementById(GSTPercentageVal).value='';
	//document.getElementById(ProductNameVal).value='';
	$("#"+RateInclusiveGSTLbl).empty();
	$("#"+AmountLbl).empty();
	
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
					
					
							 
					for(var c=0;c<data.length;c++)
					{ 
						if(ProductCodeCount==1)
							{
								document.getElementById(ProductCodeVal).value=data[c].ProductCode;
								var option = document.createElement('option');
								option.text  = data[c].ProductCode;
								ddl.appendChild(option);
								
									$("#"+ListPriceLbl).empty();
									$("#"+PackSizeLbl).empty();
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
											
											
														$("#"+PackSizeLbl).empty();
														$("#"+ListPriceLbl).empty();
														$("#"+ProductLbl).empty();
														
														if(productcode!='')
														{
															$("#"+ListPriceLbl).append(data[c].ListPrice);
															$("#"+PackSizeLbl).append(data[c].PackSize);
															$("#"+ProductLbl).append(data[c].ProductName);
															//document.getElementById(ProductNameVal).value=data[c].ProductName;
															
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
							}
						
						$("#"+PackSizeLbl).empty();
						$("#"+ListPriceLbl).empty();
						$("#"+ProductLbl).empty();
						
						if(productsegment!='')
						{
							$("#"+ListPriceLbl).append(data[c].ListPrice);
							$("#"+PackSizeLbl).append(data[c].PackSize);
							$("#"+ProductLbl).append(data[c].ProductName);
							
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






/*******************************************************************************************/
/*function ProductNameChange(ID)
{
	//alert(ID);
	var ProductCodeVal = "ProductCodeTxt"+ID;
	var ListPriceLbl   = "ListPriceTxt"+ID;
	var ProductNameVal = "ProductNameTxt"+ID;
	var PackSizeLbl	   = "PackSizeTxt"+ID;
	var QuantityVal	   = "QuantityTxt"+ID;
	var DiscountPercentageVal ="DiscountPercentageTxt"+ID;
	var RateVal				  ="RateTxt"+ID;
	var GSTPercentageVal	  ="GSTPercentageTxt"+ID;
	
	var RateInclusiveGSTLbl	  ="RateInclusiveGSTTxt"+ID;
	var AmountLbl			  ="AmountTxt"+ID;
	
	document.getElementById(ProductCodeVal).value='';
	
	$('#ProductCodeList').find('option').remove().end(); //clear the customer ddl
	
	$("#"+ListPriceLbl).empty();
	$("#"+PackSizeLbl).empty();
	document.getElementById(QuantityVal).value='';
	document.getElementById(DiscountPercentageVal).value='';
	document.getElementById(RateVal).value='';
	document.getElementById(GSTPercentageVal).value='';
	$("#"+RateInclusiveGSTLbl).empty();
	$("#"+AmountLbl).empty();
	
	 var PurchaseOrderRecID=document.getElementById('PurchaseOrderRecID').value;
 	 var product = document.getElementById(ProductNameVal).value; // returns value
	//alert(product);
    //do the ajax call
	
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
		/*****************************************************************************************************/
	/*			$.ajax({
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
								
									$("#"+ListPriceLbl).empty();
									$("#"+PackSizeLbl).empty();
									 var PurchaseOrderRecID=document.getElementById('PurchaseOrderRecID').value;
									 var productcode = document.getElementById(ProductCodeVal).value; // returns value
									
											
										/*********************************************************************************/		
		/*								$.ajax({
											url:'getListPriceAndPacksizeOnProductCode.php',
											type:'GET',
											data:{ProductCode:productcode,PurchaseOrderRecID:PurchaseOrderRecID},
											dataType:'json',
											cache:false,
											success:function(data){
									
										//data=JSON.parse(data); //no need if dataType is set to json
										 
										for(var c=0;c<data.length;c++)
										{ 
											
											
														$("#"+PackSizeLbl).empty();
														$("#"+ListPriceLbl).empty();
														
														if(productcode!='')
														{
															$("#"+ListPriceLbl).append(data[c].ListPrice);
															$("#"+PackSizeLbl).append(data[c].PackSize);
															
														}
											
										}
									},
										error:function(jxhr){
										alert(jxhr.responseText);
								
									}
									}); 
										/************************************************************************/
			/*				}
							else
							{
								var option = document.createElement('option');
								option.text  = data[c].ProductCode;						 
								ddl.appendChild(option);
							}
						
						$("#"+PackSizeLbl).empty();
						$("#"+ListPriceLbl).empty();
						
						if(product!='')
						{
							$("#"+ListPriceLbl).append(data[c].ListPrice);
							$("#"+PackSizeLbl).append(data[c].PackSize);
							
						}
						//document.getElementById('listpricelbl').value=data[c].ListPrice;
					}
				},
					error:function(jxhr){
					alert(jxhr.responseText);
			
				}
			   }); 
				/**********************************************************************************/
		/*	},
				error:function(jxhr){
				alert(jxhr.responseText);
		
			}
		   }); 
	
}*/

function ProductCodeChange(ID)
{
	var ProductCodeVal = "ProductCodeTxt"+ID;
	var ListPriceLbl   = "ListPriceTxt"+ID;
	//var ProductNameVal = "ProductNameTxt"+ID;
	var ProductSegmentVal = "ProductSegmentTxt"+ID;
	var PackSizeLbl	   = "PackSizeTxt"+ID;
	var ProductLbl	   = "ProductTxt"+ID;
	var QuantityVal	   = "QuantityTxt"+ID;
	var DiscountPercentageVal ="DiscountPercentageTxt"+ID;
	var RateVal				  ="RateTxt"+ID;
	var GSTPercentageVal	  ="GSTPercentageTxt"+ID;
	
	var RateInclusiveGSTLbl	  ="RateInclusiveGSTTxt"+ID;
	var AmountLbl			  ="AmountTxt"+ID;
	
	$("#"+ListPriceLbl).empty();
	$("#"+PackSizeLbl).empty();
	$("#"+ProductLbl).empty();
	document.getElementById(ProductSegmentVal).value='';
	document.getElementById(QuantityVal).value='';
	document.getElementById(DiscountPercentageVal).value='';
	document.getElementById(RateVal).value='';
	document.getElementById(GSTPercentageVal).value='';
	document.getElementById(RateInclusiveGSTLbl).innerText='';
	document.getElementById(AmountLbl).innerText='';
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
			
			
						$("#"+PackSizeLbl).empty();
						$("#"+ListPriceLbl).empty();
						$("#"+ProductLbl).empty();
					//	document.getElementById(ProductNameVal).value='';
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
							$("#"+ListPriceLbl).append(data[c].ListPrice);
							$("#"+PackSizeLbl).append(data[c].PackSize);
							$("#"+ProductLbl).append(data[c].ProductName);
							//document.getElementById(ProductNameVal).value=data[c].ProductName;
							document.getElementById(ProductSegmentVal).value=data[c].ProductSegment;
						
						}
			
		}
    },
        error:function(jxhr){
       // alert(jxhr.responseText);

    }
    }); 
		
}

function OnDiscountPercentageEditChange(ID)
{
	var DiscountPer="DiscountPercentageTxt"+ID;
	var ListPriceVal="ListPriceTxt"+ID;
	var RateVal		="RateTxt"+ID;
	var DiscountAmtVal ="DiscountAmtTxt"+ID;
	var GSTPercentageVal ="GSTPercentageTxt"+ID;
	
	var DiscountPer=document.getElementById(DiscountPer).value;
	var listpricelbl=document.getElementById(ListPriceVal).innerText;
	
	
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
	var DiscountPer="DiscountPercentageTxt"+ID;
	var ListPriceVal="ListPriceTxt"+ID;
	var RateVal		="RateTxt"+ID;
	var DiscountAmtVal ="DiscountAmtTxt"+ID;
	var GSTPercentageVal ="GSTPercentageTxt"+ID;
	
	var Rate=document.getElementById(RateVal).value;
	var listpricelbl=document.getElementById(ListPriceVal).innerText;
	var GSTPer=document.getElementById(GSTPercentageVal).value;
	//$('#LoggedINRegionRecID').val();
	
	var DiscountAmt = (parseFloat(Rate)-parseFloat(listpricelbl));
	//alert(DiscountAmt);
	var DiscountPerx = (DiscountAmt*100)/listpricelbl;
	
	document.getElementById(DiscountPer).value=Math.abs(DiscountPerx);
	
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
	var GSTPercentageVal ="GSTPercentageTxt"+ID;
	var QuantityVal		 ="QuantityTxt"+ID;
	
	var RateInclusiveGSTVal="RateInclusiveGSTTxt"+ID;
	var AmountVal		   ="AmountTxt"+ID;
	var GSTAmtVal		   ="GSTAmtTxt"+ID;
	
	var Rate=document.getElementById(RateVal).value;
	var GSTPer=document.getElementById(GSTPercentageVal).value;
	var Quantity=document.getElementById(QuantityVal).value;
	//$('#LoggedINRegionRecID').val();
	
	if(GSTPer!='' || GSTPer>0)
	{
	var GSTAmt = (parseFloat(GSTPer)*parseFloat(Rate))/100;
	//alert(DiscountAmt);
	var RateInclusiveOfGST = parseFloat(Rate)+parseFloat(GSTAmt);
	
	document.getElementById(RateInclusiveGSTVal).innerText=RateInclusiveOfGST.toFixed(2);
	//document.getElementById('rateinclusiveofgstlblHdn').value=RateInclusiveOfGST;	
	document.getElementById(AmountVal).innerText=(Quantity*RateInclusiveOfGST).toFixed(2);
	//document.getElementById('amountlblHdn').value=Quantity*RateInclusiveOfGST;
	document.getElementById(GSTAmtVal).value=GSTAmt;
	}
	else
	{
	document.getElementById(RateInclusiveGSTVal).innerText=Rate;
	//document.getElementById('rateinclusiveofgstlblHdn').value=RateInclusiveOfGST;	
	document.getElementById(AmountVal).innerText=(Quantity*Rate).toFixed(2);
	//document.getElementById('amountlblHdn').value=Quantity*RateInclusiveOfGST;
	document.getElementById(GSTAmtVal).value='';
	}
}


function OnQuantityEditChange(ID)
{
	var QuantityVal		 ="QuantityTxt"+ID;
	var RateInclusiveGSTVal = "RateInclusiveGSTTxt"+ID;
	
	var Quantity=document.getElementById(QuantityVal).value;
	var RateInclusiveOfGST=document.getElementById(RateInclusiveGSTVal).innerText;
	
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

function OnOrderTypeSelect()
{
	var OrderType				=  $('#OrderType').val();
	var Distributor 			=  document.getElementById('DistributorRecID').value;
	var RegionRecID				=  document.getElementById('RegionRecID').value;
	var TerritoryRecID  		=  document.getElementById('TerritoryRecID').value;
	var RegionTerritoryHQRecID	=  document.getElementById('RegionTerritoryHQRecID').value;
	if(OrderType==2)
	{
		document.getElementById('DistributorRecID').required=true;
		document.getElementById('DistributorStar').style.display='inline';
		//document.getElementById('DistributorRecID').disabled = false;
		/*document.getElementById('DistributorDiv').style.display="block";
		alert(Distributor);*/
		if(Distributor==0)
		{
			$('#DistributorRecID').find('option').remove().end();
				$.ajax({
						url:'getDistributorOnOrderTypeChange.php',
						type:'GET',
						data:{RegionRecID:RegionRecID,TerritoryRecID:TerritoryRecID,RegionTerritoryHQRecID:RegionTerritoryHQRecID},
						dataType:'json',
						
					success:function(data){
				
					//data=JSON.parse(data); //no need if dataType is set to json
					var ddl = document.getElementById('DistributorRecID');  	
							 
					for(var c=0;c<data.length;c++)
					{ 
						var option = document.createElement('option');
						
						option.value = data[c].DRecID;
						option.text  = data[c].DName;
												 
						ddl.appendChild(option);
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
		document.getElementById('DistributorRecID').required=false;
		document.getElementById('DistributorRecID').value='';
		//document.getElementById('DistributorRecID').disabled = true;
		document.getElementById('DistributorStar').style.display='none';
		/*document.getElementById('DistributorDiv').style.display="none";*/
	}
}

function PODownload(ID)
{
	location.href='PODownload.php?PurchaseOrderRecID='+ID;	
}



/*
$(function() {
    //alert('works');
    //autocomplete

    $(".auto1").autocomplete({

        source: "FilterProductSegment.php",

        minLength: 3 ,

            success: function(data){

                response( $.map( data, function( item ) {

                    //alert(item.label);

                    return {

                        id: item.id,

                        value: item.value     // EDIT

                    }

                }));

             },

       

    select: function(event, ui) {

        $("#ProductSegmentText").val(ui.item ? ui.item.id : "0");  

		$(".auto1").val(ui.item.value);  // ui.item.value contains the id of the selected label

		return false

		//alert(ui.item.id);

    },

	change: function(event, ui) {

            $("#ProductSegmentText").val(ui.item ? ui.item.id : "0");

        }

});

});

$.ajaxPrefilter(function( options, originalOptions, jqXHR ) {

    options.async = true;

});
*/


function SubmitPO(PORecID,value) {  
 //   document.getElementById('MainAmountVal'+j).value = ish;  
 
 	var PORecID=PORecID;
	var value=value;
	$.ajax({
			url:'SubmitUnsubmitPostPO.php',
			type:'GET',
			data:{PORecID:PORecID,Value:value},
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


function clearFile() {
  // Directly resets the element value
  document.getElementById('fileuploadTXT').value = "";
  
}
