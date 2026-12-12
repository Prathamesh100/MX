<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$ProductSegment			= $_GET['ProductSegment'];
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
 $SelectPurchaseOrderHeaderQry	= $pdo->prepare("SELECT poh.TrsDate,poh.TrsYearRef,poh.TrsNo,c.CustomerName,d.DistributorName,poh.CompanyRecID 
											FROM purchaseorderheader poh
											LEFT JOIN customer c ON c.RecID=poh.CustomerRecID
											LEFT JOIN distributor d ON d.RecID=poh.DistributorRecID
											 WHERE poh.RecID=:PurchaseOrderRecID");
	$SelectPurchaseOrderHeaderQry->bindValue('PurchaseOrderRecID',$PurchaseOrderRecID);
	$SelectPurchaseOrderHeaderQry->execute();
	$SelectPurchaseOrderHeaderQryDS	= $SelectPurchaseOrderHeaderQry->fetch();
	$CompanyRecID					= $SelectPurchaseOrderHeaderQryDS['CompanyRecID'];

$SelectRTTxt = "SELECT COUNT(DISTINCT ppc.ProductCode) as ProductCodeCount FROM product_packsize_ch ppc
				LEFT JOIN product p ON p.RecID=ppc.ProductRecID 
				LEFT JOIN pack_size ps ON ps.RecID=ppc.PackSizeRecID
				LEFT JOIN productsegment pseg ON pseg.RecID=p.ProductSegmentRecID
			  WHERE ppc.Active=1 AND p.CompanyRecID=:CompanyRecID AND ppc.RecID NOT IN (SELECT ProductPacksizeRecID From purchaseorderchild 
										 WHERE POHeaderRecID=:PurchaseOrderRecID) ";
						 

if($ProductSegment!='')
{
	$SelectRTTxt.=" AND pseg.ProductSegment=:ProductSegment ";
}

$SelectRT=$pdo->prepare($SelectRTTxt);
$SelectRT->bindValue('CompanyRecID',$CompanyRecID);
$SelectRT->bindValue('PurchaseOrderRecID',$PurchaseOrderRecID);
if($ProductSegment!='')
{
	$SelectRT->bindValue('ProductSegment',$ProductSegment);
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