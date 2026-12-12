<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$Product				= $_GET['Product'];
$PackSize				= $_GET['PackSize'];
$PurchaseOrderRecID		= $_GET['PurchaseOrderRecID'];
$Condition				= $_GET['Condition'];
/*
$Product	= $_POST['Product'];
$PackSize				= $_POST['PackSize'];
$PurchaseOrderRecID		= $_POST['PurchaseOrderRecID'];*/
$pdo 	= Database::connect();

$data 	= array();
$arrCus = array();


$data['ProductCode'] 	= '';
$data['ProductSegment'] 		= '';
$data['ListPrice'] 				= '';
$data['PackSizeRecID'] 			= '';
$data['ProductRecID'] 			= '';
$arrCus[] = $data;


$SelectRTTxt = "SELECT DISTINCT ppc.ProductCode,pseg.ProductSegment,ppc.ListPrice,ppc.RecID as PackSizeRecID,p.RecID as ProductRecID FROM product_packsize_ch ppc 
				LEFT JOIN product p ON p.RecID=ppc.ProductRecID
				LEFT JOIN pack_size ps ON ps.RecID=ppc.PackSizeRecID
				LEFT JOIN uom u ON u.RecID=ps.UOMRecID
				LEFT JOIN productsegment pseg ON pseg.RecID=p.ProductSegmentRecID
				WHERE ppc.Active=1 AND ppc.RecID NOT IN (SELECT ProductPacksizeRecID From purchaseorderchild 
														   WHERE POHeaderRecID=$PurchaseOrderRecID) ";
						 

if($Product!='')
{
	$SelectRTTxt.=" AND p.ProductName LIKE :Product ";
}

if($Condition==1)
{ 
$explode=explode(" X ",$PackSize);
$arr1 = $explode[0];
$arr2 = $explode[1];

$explode1=explode(" ",$arr2);
$arr3 = $explode1[0];
$arr4 = $explode1[1];
 
//$X= $UnitSize.' X '.$PackSize.' '.$UnitOfMeasure; 
	$SelectRTTxt.=" AND ps.UnitSize LIKE $arr1 AND ps.PackSize LIKE $arr3 ";
}
if($Condition==2)
{
$explode=explode(" ",$PackSize);
$arr1 = $explode[0];
$arr2 = $explode[1];

$SelectRTTxt.=" AND ps.UnitSize LIKE $arr1 AND ps.PackSize=1 ";
//$X= $UnitSize.' '.$UnitOfMeasure;
}
if($Condition==3)
{
$explode=explode(" ",$PackSize);
$arr1 = $explode[0];
$arr2 = $explode[1];

$SelectRTTxt.=" AND ps.UnitSize=1 AND ps.PackSize LIKE $arr1 ";
//$X= $PackSize.' '.$UnitOfMeasure;
}
if($Condition==4)
{
$SelectRTTxt.=" AND ps.UnitSize=1 AND ps.PackSize=1 ";
}
/*
if($PackSize!='')
{
	$SelectRTTxt.=" AND ps.UnitSize LIKE :arr3 ";
}
*/
$SelectRT=$pdo->prepare($SelectRTTxt);
//$SelectRT->bindValue('PurchaseOrderRecID',$PurchaseOrderRecID);
if($Product!='')
{
	$SelectRT->bindValue('Product',$Product);
}
/*
if($PackSize!='')
{
	$SelectRT->bindValue('arr3',$arr3);
}*/
$SelectRT->execute();
$SelectRTArr	= $SelectRT->fetchAll(PDO::FETCH_ASSOC);
foreach($SelectRTArr as $sst)
{
	
	//$data['ProductCode'] 		= htmlspecialchars($sst['ProductCode']);
	$data['ProductCode'] 			= htmlspecialchars($sst['ProductCode']);
	$data['ProductSegment'] 		= htmlspecialchars($sst['ProductSegment']);
	$data['ListPrice'] 				= htmlspecialchars($sst['ListPrice']);
	$data['PackSizeRecID'] 			= htmlspecialchars($sst['PackSizeRecID']);
	$data['ProductRecID'] 			= htmlspecialchars($sst['ProductRecID']);
	
	$arrCus[] = $data;
}				


echo (json_encode($arrCus));
?>