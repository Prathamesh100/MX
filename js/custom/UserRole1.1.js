// JavaScript Document

function CheckUserRoleValidation()
{
	var CompanyM 				= document.getElementById('CompanyM').checked;		
	var UserRoleM 				= document.getElementById('UserRoleM').checked;	
	
	var ProductM 				= document.getElementById('ProductM').checked;	
	var EmployeeM 				= document.getElementById('EmployeeM').checked;	
	var CustomerM 				= document.getElementById('CustomerM').checked;	
	var RegionM 				= document.getElementById('RegionM').checked;	
	var TerritoryM 				= document.getElementById('TerritoryM').checked;	
	var DistributorM 			= document.getElementById('DistributorM').checked;	
	
	var PackSizeM 				= document.getElementById('PackSizeM').checked;	
	var ProductSegmentM 		= document.getElementById('ProductSegmentM').checked;
	var CustomerSegmentM 		= document.getElementById('CustomerSegmentM').checked;
	var DocumentTypeM	 		= document.getElementById('DocumentTypeM').checked;
	
	var DocumentIndexT			= document.getElementById('DocumentIndexT').checked;	
	var PrimarySaleT 			= document.getElementById('PrimarySaleT').checked;		
	var RetailSaleT 			= document.getElementById('RetailSaleT').checked;	
	
	var UOMM		 			= document.getElementById('UOMM').checked;	
	
	var RetailSaleR				= document.getElementById('RetailSaleR').checked;	

	
	
	if(!CompanyM && !UserRoleM && !ProductM && !EmployeeM && !CustomerM && !RegionM && !TerritoryM && !DistributorM && !PackSizeM && !ProductSegmentM && !CustomerSegmentM && !DocumentTypeM && !DocumentIndexT && !PrimarySaleT  && !RetailSaleT && !UOMM && !RetailSaleR)
	{
		toastr.error('Select atleast one permission');
		return false;
	}
	else
	{
		return true;
	}
}

