<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$Product				= $_GET['Product'];
$PurchaseOrderRecID		= $_GET['PurchaseOrderRecID'];
/*
$Product	= $_POST['Product'];
$PurchaseOrderRecID		= $_POST['PurchaseOrderRecID'];
*/

$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();


$data['ProductName'] 	= '';
$arrCus[] = $data;

 $SelectPurchaseOrderHeaderQry	= $pdo->prepare("SELECT poh.CompanyRecID 
											FROM purchaseorderheader poh
											 WHERE poh.RecID=:PurchaseOrderRecID");
	$SelectPurchaseOrderHeaderQry->bindValue('PurchaseOrderRecID',$PurchaseOrderRecID);
	$SelectPurchaseOrderHeaderQry->execute();
	$SelectPurchaseOrderHeaderQryDS	= $SelectPurchaseOrderHeaderQry->fetch();
	$CompanyRecID					= $SelectPurchaseOrderHeaderQryDS['CompanyRecID'];

$SelectRTTxt = "SELECT DISTINCT p.ProductName FROM product_packsize_ch ppc 
				LEFT JOIN product p ON p.RecID=ppc.ProductRecID
				WHERE ppc.Active=1 AND p.CompanyRecID=$CompanyRecID AND ppc.RecID NOT IN (SELECT ProductPacksizeRecID From purchaseorderchild 
														   WHERE POHeaderRecID=$PurchaseOrderRecID)";
						 

if($Product!='')
{
	$SelectRTTxt.=" AND p.ProductName LIKE :Product ";
}

$SelectRT=$pdo->prepare($SelectRTTxt);
//$SelectRT->bindValue('PurchaseOrderRecID',$PurchaseOrderRecID);
if($Product!='')
{
	$SelectRT->bindValue('Product',$Product.'%');
}
$SelectRT->execute();
$SelectRTArr	= $SelectRT->fetchAll(PDO::FETCH_ASSOC);
foreach($SelectRTArr as $sst)
{
	
	//$data['ProductCode'] 		= htmlspecialchars($sst['ProductCode']);
	$data['ProductName'] 			= htmlspecialchars($sst['ProductName']);
	
	$arrCus[] = $data;
}				


echo (json_encode($arrCus));
?>