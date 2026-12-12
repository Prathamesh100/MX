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
	var PurchaseOrderT			= document.getElementById('PurchaseOrderT').checked;
	var EditPostedPO			= document.getElementById('EditPostedPO').checked;
	var TargetT					= document.getElementById('TargetT').checked;
	var PriceListT				= document.getElementById('PriceListT').checked;
	
	var StateM					= document.getElementById('StateM').checked;
	var AnnualTargetR			= document.getElementById('AnnualTargetR').checked;
    var BusinessReportR			= document.getElementById('BusinessReportR').checked;
    
    var DailyReportT			= document.getElementById('DailyReportT').checked;
    var DailyReportR			= document.getElementById('DailyReportR').checked;
    var PendingInvoiceR			= document.getElementById('PendingInvoiceR').checked;
	

	
	
	if(!CompanyM && !UserRoleM && !ProductM && !EmployeeM && !CustomerM && !RegionM && !TerritoryM && !DistributorM && !PackSizeM && !ProductSegmentM && !CustomerSegmentM && !DocumentTypeM && !DocumentIndexT && !PrimarySaleT  && !RetailSaleT && !UOMM && !RetailSaleR && !PurchaseOrderT && !EditPostedPO && !TargetT && !PriceListT && !StateM && !AnnualTargetR && !BusinessReportR && !DailyReportT && !DailyReportR && !PendingInvoiceR)
	{
		toastr.error('Select atleast one permission');
		return false;
	}
	else
	{
		return true;
	}
}

