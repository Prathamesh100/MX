<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$ProductSegment				= $_GET['ProductSegment'];
$PurchaseOrderRecID		= $_GET['PurchaseOrderRecID'];
/*
$ProductSegment	= $_POST['ProductSegment'];
$PurchaseOrderRecID		= $_POST['PurchaseOrderRecID'];
*/

$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();



$data['ProductCode'] 	= '';
//$data['ListPrice'] 	= '';
$arrCus[] = $data;

 $SelectPurchaseOrderHeaderQry	= $pdo->prepare("SELECT poh.CompanyRecID 
											FROM purchaseorderheader poh
											 WHERE poh.RecID=:PurchaseOrderRecID");
	$SelectPurchaseOrderHeaderQry->bindValue('PurchaseOrderRecID',$PurchaseOrderRecID);
	$SelectPurchaseOrderHeaderQry->execute();
	$SelectPurchaseOrderHeaderQryDS	= $SelectPurchaseOrderHeaderQry->fetch();
	$CompanyRecID					= $SelectPurchaseOrderHeaderQryDS['CompanyRecID'];
	
$SelectRTTxt = "SELECT DISTINCT ppc.ProductCode,ppc.RecID as PackSizeRecID FROM product_packsize_ch ppc
				LEFT JOIN product p ON p.RecID=ppc.ProductRecID 
				LEFT JOIN pack_size ps ON ps.RecID=ppc.PackSizeRecID
				LEFT JOIN productsegment pseg ON pseg.RecID=p.ProductSegmentRecID
			  WHERE ppc.Active=1 AND p.CompanyRecID=:CompanyRecID  "; //AND ppc.RecID NOT IN (SELECT ProductPacksizeRecID From purchaseorderchild WHERE POHeaderRecID=:PurchaseOrderRecID)
						 
//,ppc.ListPrice,ps.PackSize,
if($ProductSegment!='')
{
	$SelectRTTxt.=" AND pseg.ProductSegment=:ProductSegment ";
}

$SelectRT=$pdo->prepare($SelectRTTxt);
$SelectRT->bindValue('CompanyRecID',$CompanyRecID);
//$SelectRT->bindValue('PurchaseOrderRecID',$PurchaseOrderRecID);
if($ProductSegment!='')
{
	$SelectRT->bindValue('ProductSegment',$ProductSegment);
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