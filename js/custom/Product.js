// JavaScript Document
$Global = 0;

$(document).ready(function() {
var ProductCode				= document.getElementById('ProductCode').value.trim();
var ProductName 			= document.getElementById('ProductName').value.trim();
var ProductSegmentRecID 	= document.getElementById('ProductSegmentRecID').value.trim();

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
					{class: "Viewtd resultstdcenter" ,"orderable": false},
					{class: "Viewtd resultstdcenter","orderable": false }
					
				  ],
		ajax:{
				url :"getProduct.php", // json datasource
				type: "post",  // method  , by default get
				data:{ProductSegmentRecID:ProductSegmentRecID,ProductCode:ProductCode,ProductName:ProductName},
				
				error: function(jxhr){ // error handling
				alert(jxhr.responseText);
			//	alert('dd');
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



function ProductPacksizechildvalidation()
{
	var PackSize 			= document.getElementById('PackSizeRecID');
	var ProductCode			= document.getElementById('ProductCode');
	var AliasProductCode 	= document.getElementById('AliasProductCode');
	var ListPrice			= document.getElementById('ListPrice');
//	var UOM			= document.getElementById('UOMRecID');
	
	if(PackSize.value!=-1)
	{
		if(ProductCode.value.trim()!='')
		{
			if(AliasProductCode.value.trim()!='')
			{
				if(ListPrice.value.trim()!='' && ListPrice.value.trim()>0)
				{
					/*if(UOM.value!=-1)
					{*/
					return true;
					/*}
					else
					{
						toastr.error("Select Unit of Measure!");
						UOM.focus();
						return false;	
					}*/
				}
				else
				{
					toastr.error("Enter Valid List Price!");
					ListPrice.focus();
					return false;	
				}
			}
			else
			{
				toastr.error("Enter Alias Product Code!");
				AliasProductCode.focus();
				return false;
			}
		}
		else
		{
			toastr.error("Enter Product Code!");
			ProductCode.focus();
			return false;	
		}
	}
	else
	{
		toastr.error("Select Product Pack Size!");
		PackSize.focus();
		return false;	
	}
}




function editProductPackSizeDetailschk(ID)
{
 
 if($Global == 0)
	{
		$Global =1;
   var vsavebutton     =  'savebutton' + ID;
   var vcancelbutton  =  'cancelbutton'+ ID;
   var veditbutton      =  'editbutton' + ID;
   var vdeletebutton      =  'deletebutton' + ID;
   
   var vPackSizeTxt   =  "PackSizeTxt" + ID;
   var vPackSizeLbl   =  "PackSizeLbl" + ID;
   var vPackSizeStar  =  "PackSizeStar" + ID;
   
   var vProductCodeTxt   =  "ProductCodeTxt" + ID;
   var vProductCodeLbl   =  "ProductCodeLbl" + ID;
   var vProductCodeStar  =  "ProductCodeStar" + ID;
   
   
   var vAliasProductCodeTxt   =  "AliasProductCodeTxt" + ID;
   var vAliasProductCodeLbl   =  "AliasProductCodeLbl" + ID;
   var vAliasProductCodeStar  =  "AliasProductCodeStar" + ID;
   
   
   var vListPriceTxt   =  "ListPriceTxt" + ID;
   var vListPriceLbl   =  "ListPriceLbl" + ID;
   var vListPriceStar  =  "ListPriceStar" + ID;
   
  /* var vUnitOfMeasureTxt   =  "UnitOfMeasureTxt" + ID;
   var vUnitOfMeasureLbl   =  "UnitOfMeasureLbl" + ID;
   var vUnitOfMeasureStar  =  "UnitOfMeasureStar" + ID;
   */
   var vActiveTxt   	   =  "ActiveTxt" + ID;
   var vActiveLbl		   =  "ActiveLbl" + ID;
   
   
   var vUnitSaleAllowedTxt   	   =  "UnitSaleAllowedTxt" + ID;
   var vUnitSaleAllowedLbl		   =  "UnitSaleAllowedLbl" + ID;

	
	  document.getElementById(vsavebutton).style.display     = "inline";
	  document.getElementById(vcancelbutton).style.display  = "inline"; 
	  document.getElementById(veditbutton).style.display      = "none"; 
	   document.getElementById(vdeletebutton).style.display      = "none"; 
	  
	  document.getElementById(vPackSizeTxt).style.display  = "inline"; 
	  document.getElementById(vPackSizeStar).style.display  = "inline"; 
	  document.getElementById(vPackSizeLbl).style.display  = "none"; 
	  
	  document.getElementById(vProductCodeTxt).style.display  = "inline"; 
	  document.getElementById(vProductCodeStar).style.display  = "inline"; 
	  document.getElementById(vProductCodeLbl).style.display  = "none"; 
	  
	  document.getElementById(vAliasProductCodeTxt).style.display  = "inline"; 
	  document.getElementById(vAliasProductCodeStar).style.display  = "inline"; 
	  document.getElementById(vAliasProductCodeLbl).style.display  = "none"; 
	  
	  document.getElementById(vListPriceTxt).style.display  = "inline"; 
	  document.getElementById(vListPriceStar).style.display  = "inline"; 
	  document.getElementById(vListPriceLbl).style.display  = "none"; 
	  
	/* document.getElementById(vUnitOfMeasureTxt).style.display  = "inline"; 
	  document.getElementById(vUnitOfMeasureStar).style.display  = "inline"; 
	  document.getElementById(vUnitOfMeasureLbl).style.display  = "none"; 
	  */
	   document.getElementById(vActiveTxt).style.display  = "inline"; 
	  document.getElementById(vActiveLbl).style.display  = "none"; 
	  
	   document.getElementById(vUnitSaleAllowedTxt).style.display  = "inline"; 
	  document.getElementById(vUnitSaleAllowedLbl).style.display  = "none"; 
	}
	else
	{
	toastr.error('Close previous transaction');
	return false;
	}
	
}


function CancelProductPackSizeDetailsEdit(ID)
{
	if($Global == 1)
	{
		$Global =0;
	}

   var vsavebutton     =  'savebutton' + ID;
   var vcancelbutton  =  'cancelbutton'+ ID;
   var veditbutton      =  'editbutton' + ID;
     var vdeletebutton      =  'deletebutton' + ID;
	 
   var vPackSizeTxt   =  "PackSizeTxt" + ID;
   var vPackSizeLbl   =   "PackSizeLbl" + ID;
   var vPackSizeStar   =   "PackSizeStar" + ID;
   
   var vProductCodeTxt   =  "ProductCodeTxt" + ID;
   var vProductCodeLbl   =  "ProductCodeLbl" + ID;
   var vProductCodeStar  =  "ProductCodeStar" + ID;
   
   var vAliasProductCodeTxt   =  "AliasProductCodeTxt" + ID;
   var vAliasProductCodeLbl   =  "AliasProductCodeLbl" + ID;
   var vAliasProductCodeStar  =  "AliasProductCodeStar" + ID;
   
   
   var vListPriceTxt   =  "ListPriceTxt" + ID;
   var vListPriceLbl   =  "ListPriceLbl" + ID;
   var vListPriceStar  =  "ListPriceStar" + ID;
   
  /* var vUnitOfMeasureTxt   =  "UnitOfMeasureTxt" + ID;
   var vUnitOfMeasureLbl   =  "UnitOfMeasureLbl" + ID;
   var vUnitOfMeasureStar  =  "UnitOfMeasureStar" + ID;
   */
    var vActiveTxt   	   =  "ActiveTxt" + ID;
   var vActiveLbl		   =  "ActiveLbl" + ID;
   
    var vUnitSaleAllowedTxt   	   =  "UnitSaleAllowedTxt" + ID;
   var vUnitSaleAllowedLbl		   =  "UnitSaleAllowedLbl" + ID;

  document.getElementById(vsavebutton).style.display     = "none";
  document.getElementById(vcancelbutton).style.display  = "none"; 
  document.getElementById(veditbutton).style.display      = "inline"; 
   document.getElementById(vdeletebutton).style.display      = "inline"; 
  
  document.getElementById(vPackSizeTxt).style.display  = "none"; 
  document.getElementById(vPackSizeLbl).style.display  = "inline"; 
  document.getElementById(vPackSizeStar).style.display  = "none"; 
  
   document.getElementById(vProductCodeTxt).style.display  = "none"; 
   document.getElementById(vProductCodeStar).style.display  = "none"; 
   document.getElementById(vProductCodeLbl).style.display  = "inline"; 
   
   document.getElementById(vAliasProductCodeTxt).style.display  = "none"; 
   document.getElementById(vAliasProductCodeStar).style.display  = "none"; 
   document.getElementById(vAliasProductCodeLbl).style.display  = "inline"; 
	  
   document.getElementById(vListPriceTxt).style.display  = "none"; 
   document.getElementById(vListPriceStar).style.display  = "none"; 
   document.getElementById(vListPriceLbl).style.display  = "inline"; 
	  
  /* document.getElementById(vUnitOfMeasureTxt).style.display  = "none"; 
   document.getElementById(vUnitOfMeasureStar).style.display  = "none"; 
   document.getElementById(vUnitOfMeasureLbl).style.display  = "inline"; 
   */
   document.getElementById(vActiveTxt).style.display  = "none"; 
	  document.getElementById(vActiveLbl).style.display  = "inline"; 
	  
	   document.getElementById(vUnitSaleAllowedTxt).style.display  = "none"; 
	  document.getElementById(vUnitSaleAllowedLbl).style.display  = "inline"; 

}



function hideThisProductPackSizeDetailsSaveButton(ID)
{

 if($Global ==1)
	{
	$Global = 0;
	}
   var vsavebutton     =  'savebutton' + ID;
   var vcancelbutton  =  'cancelbutton'+ ID;
   var veditbutton      =  'editbutton' + ID;
    var vdeletebutton      =  'deletebutton' + ID;
	
   var vPackSizeTxt   =  "PackSizeTxt" + ID;
   var vPackSizeLbl   =  "PackSizeLbl" + ID;
   var vPackSizeStar  =  "PackSizeStar" + ID;
   
    var vProductCodeTxt   =  "ProductCodeTxt" + ID;
   var vProductCodeLbl   =  "ProductCodeLbl" + ID;
   var vProductCodeStar  =  "ProductCodeStar" + ID;
   
   
    var vAliasProductCodeTxt   =  "AliasProductCodeTxt" + ID;
   var vAliasProductCodeLbl   =  "AliasProductCodeLbl" + ID;
   var vAliasProductCodeStar  =  "AliasProductCodeStar" + ID;
   
   
   var vListPriceTxt   =  "ListPriceTxt" + ID;
   var vListPriceLbl   =  "ListPriceLbl" + ID;
   var vListPriceStar  =  "ListPriceStar" + ID;
   
 /*  var vUnitOfMeasureTxt   =  "UnitOfMeasureTxt" + ID;
   var vUnitOfMeasureLbl   =  "UnitOfMeasureLbl" + ID;
   var vUnitOfMeasureStar  =  "UnitOfMeasureStar" + ID;
*/
    var vActiveTxt   	   =  "ActiveTxt" + ID;
   var vActiveLbl		   =  "ActiveLbl" + ID;
   
    var vUnitSaleAllowedTxt   	   =  "UnitSaleAllowedTxt" + ID;
   var vUnitSaleAllowedLbl		   =  "UnitSaleAllowedLbl" + ID;

	if(document.getElementById(vPackSizeTxt).value!=-1)
	{
		if(document.getElementById(vProductCodeTxt).value.trim()!='')
		{
			if(document.getElementById(vAliasProductCodeTxt).value.trim()!='')
			{
				if(document.getElementById(vListPriceTxt).value.trim()!='' && document.getElementById(vListPriceTxt).value.trim()>0 )
				{
					/*if(document.getElementById(vUnitOfMeasureTxt).value!=-1)
					{*/
						  document.getElementById(vsavebutton).style.display     = "none";
						  document.getElementById(vcancelbutton).style.display  = "none"; 
						  document.getElementById(veditbutton).style.display      = "inline"; 
						  document.getElementById(vdeletebutton).style.display      = "inline"; 
						  
						  document.getElementById(vPackSizeTxt).style.display  = "none"; 
						  document.getElementById(vPackSizeStar).style.display  = "none"; 
						  document.getElementById(vPackSizeLbl).style.display  = "inline"; 
						  
						  document.getElementById(vProductCodeTxt).style.display  = "none"; 
						  document.getElementById(vProductCodeStar).style.display  = "none"; 
						  document.getElementById(vProductCodeLbl).style.display  = "inline"; 
						  
						  document.getElementById(vAliasProductCodeTxt).style.display  = "none"; 
						  document.getElementById(vAliasProductCodeStar).style.display  = "none"; 
						  document.getElementById(vAliasProductCodeLbl).style.display  = "inline"; 
						  
						  document.getElementById(vListPriceTxt).style.display  = "none"; 
						  document.getElementById(vListPriceStar).style.display  = "none"; 
						  document.getElementById(vListPriceLbl).style.display  = "inline"; 
						  
						 /* document.getElementById(vUnitOfMeasureTxt).style.display  = "none"; 
						  document.getElementById(vUnitOfMeasureStar).style.display  = "none"; 
						  document.getElementById(vUnitOfMeasureLbl).style.display  = "inline"; 
						  */
						  document.getElementById(vActiveTxt).style.display  = "none"; 
						 document.getElementById(vActiveLbl).style.display  = "inline"; 
						 
						  document.getElementById(vUnitSaleAllowedTxt).style.display  = "none"; 
						 document.getElementById(vUnitSaleAllowedLbl).style.display  = "inline"; 
						  return true; 
						  form.submit();
					/*}
					else
					{
						toastr.error("Select Unit of Measure!");
						document.getElementById(vUnitOfMeasureTxt).focus();
						return false;
					}*/
				}
				else
				{
					toastr.error("Enter Valid List Price!");
					document.getElementById(vListPriceTxt).focus();
					return false;
				}
			}
			else
			{
				toastr.error("Enter Alias Product Code !");
				document.getElementById(vListPriceTxt).focus();
				return false;
			}
		}
		else
		{
			toastr.error("Enter Product Code!");
			document.getElementById(vProductCodeTxt).focus();
			return false;
		}
	}
	else
	{
		toastr.error("Select Product Pack Size!");
		document.getElementById(vPackSizeTxt).focus();
		return false;
	}
}
			