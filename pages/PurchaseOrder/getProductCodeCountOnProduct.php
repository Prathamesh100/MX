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



$data['ProductCodeCount'] 	= '';
//$data['ListPrice'] 	= '';
$arrCus[] = $data;


$SelectRTTxt = "SELECT COUNT(DISTINCT ppc.ProductCode) as ProductCodeCount FROM product_packsize_ch ppc
				LEFT JOIN product p ON p.RecID=ppc.ProductRecID 
				LEFT JOIN pack_size ps ON ps.RecID=ppc.PackSizeRecID
			  WHERE ppc.Active=1 AND ppc.RecID NOT IN (SELECT ProductPacksizeRecID From purchaseorderchild 
										 WHERE POHeaderRecID=:PurchaseOrderRecID) ";
						 

if($Product!='')
{
	$SelectRTTxt.=" AND p.ProductName=:Product ";
}

$SelectRT=$pdo->prepare($SelectRTTxt);
$SelectRT->bindValue('PurchaseOrderRecID',$PurchaseOrderRecID);
if($Product!='')
{
	$SelectRT->bindValue('Product',$Product);
}
$SelectRT->execute();
$SelectRTArr	= $SelectRT->fetchAll(PDO::FETCH_ASSOC);
foreach($SelectRTArr as $sst)
{
	
	$data['ProductCodeCount'] 		= htmlspecialchars($sst['ProductCodeCount']);
	
	$arrCus[] = $data;
}				


echo (json_encode($arrCus));
?>