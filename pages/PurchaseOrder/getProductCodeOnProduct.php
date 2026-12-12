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



$data['ProductCode'] 	= '';
//$data['ListPrice'] 	= '';
$arrCus[] = $data;


$SelectRTTxt = "SELECT DISTINCT ppc.ProductCode,ppc.RecID as PackSizeRecID FROM product_packsize_ch ppc
				LEFT JOIN product p ON p.RecID=ppc.ProductRecID 
				LEFT JOIN pack_size ps ON ps.RecID=ppc.PackSizeRecID
			  WHERE ppc.Active=1 AND ppc.RecID NOT IN (SELECT ProductPacksizeRecID From purchaseorderchild 
										 WHERE POHeaderRecID=:PurchaseOrderRecID) ";
						 
//,ppc.ListPrice,ps.PackSize,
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
	
	$data['ProductCode'] 		= htmlspecialchars($sst['ProductCode']);
	//$data['ListPrice'] 			= $sst['ListPrice'];
	//$data['PackSize'] 			= $sst['PackSize'];
	//data['PackSizeRecID']		= $sst['PackSizeRecID'];
	
	$arrCus[] = $data;
}				


echo (json_encode($arrCus));
?>