<?php

/*-------------------------------------------------------------Check User Rights----------------------------------------------------------*/

if(isset($_SESSION['session_userid_MXRS']))
{
	$pdo = Database::connect();
	
	$SelectCompanyDetails	= $pdo->prepare("SELECT CompanyName 
												FROM company O
												WHERE O.RecID=1");
	$SelectCompanyDetails->execute();
	$SelectCompanyDetailsDS	= $SelectCompanyDetails->fetch();
	$OrgName				= $SelectCompanyDetailsDS['CompanyName'];
	//$OrgLogo				= $SelectCompanyDetailsDS['OrgLogo'];


	$CompanyMAccess = $UserRoleMAccess = $ProductGroupMAccess = $RegionMAccess = $TerritoryMAccess = $PurchaseOrderTAccess= $TargetTAccess= 0;
	
	
	$SelectUUserRightsDataQry	= $pdo->prepare("SELECT CompanyM, ProductM, RegionM, TerritoryM, CustomerM, EmployeeM, UserRoleM, DistributorM, 
											RetailSaleT, DocumentIndexT, PrimarySaleT,PackSizeM,ProductSegmentM,CustomerSegmentM,UOMM,PurchaseOrderT,
											DocumentTypeM,RetailSaleR,TargetT,EditPostedPO,PriceListT,StateM,AnnualTargetR,BusinessReportR,DailyReportT,PendingInvoiceR,DailyReportR
														FROM user_role URC
														LEFT JOIN employee EUR ON EUR.UserRoleRecID=URC.RecID
												 		LEFT JOIN user U on U.EmployeeRecID=EUR.RecID
														WHERE U.RecID=:UMRecID");
														
	$SelectUUserRightsDataQry->bindValue('UMRecID',$LoggedInUser);
	$SelectUUserRightsDataQry->execute();
	$SelectUUserRightsDataQryDS	= $SelectUUserRightsDataQry->fetch();
	
	$CompanyMAccess 			= $SelectUUserRightsDataQryDS['CompanyM'];
	$UserRoleMAccess 			= $SelectUUserRightsDataQryDS['UserRoleM'];
	 
	$ProductMAccess 			= $SelectUUserRightsDataQryDS['ProductM'];  
	$RegionMAccess 				= $SelectUUserRightsDataQryDS['RegionM'];  
	$TerritoryMAccess 			= $SelectUUserRightsDataQryDS['TerritoryM'];   
	$EmployeeMAccess 			= $SelectUUserRightsDataQryDS['EmployeeM'];  
	$CustomerMAccess 			= $SelectUUserRightsDataQryDS['CustomerM'];  
	$DistributorMAccess 		= $SelectUUserRightsDataQryDS['DistributorM'];  
	$PackSizeMAccess			= $SelectUUserRightsDataQryDS['PackSizeM'];
	$ProductSegmentMAccess		= $SelectUUserRightsDataQryDS['ProductSegmentM'];
	$CustomerSegmentMAccess		= $SelectUUserRightsDataQryDS['CustomerSegmentM'];
	$DocumentTypeMAccess		= $SelectUUserRightsDataQryDS['DocumentTypeM'];
	
	$DocumentIndexTAccess 		= $SelectUUserRightsDataQryDS['DocumentIndexT'];  
	$PrimarySaleTAccess 		= $SelectUUserRightsDataQryDS['PrimarySaleT']; 
	$RetailSaleTAccess			= $SelectUUserRightsDataQryDS['RetailSaleT'];
	
	$UOMMAccess					= $SelectUUserRightsDataQryDS['UOMM'];
	$RetailSaleRAccess			= $SelectUUserRightsDataQryDS['RetailSaleR'];
	$PurchaseOrderTAccess		= $SelectUUserRightsDataQryDS['PurchaseOrderT'];
	$TargetTAccess				= $SelectUUserRightsDataQryDS['TargetT'];
	$EditPostedPOAccess			= $SelectUUserRightsDataQryDS['EditPostedPO'];
	$PriceListTAccess			= $SelectUUserRightsDataQryDS['PriceListT'];
	
	$StateMAccess				= $SelectUUserRightsDataQryDS['StateM'];
	$AnnualTargetRAccess		= $SelectUUserRightsDataQryDS['AnnualTargetR'];
    $BusinessReportRAccess		= $SelectUUserRightsDataQryDS['BusinessReportR'];
	$DailyReportTAccess         = $SelectUUserRightsDataQryDS['DailyReportT'];
    $PendingInvoiceRAccess      = $SelectUUserRightsDataQryDS['PendingInvoiceR'];
    $DailyReportRAccess         = $SelectUUserRightsDataQryDS['DailyReportR'];

	
}
?>