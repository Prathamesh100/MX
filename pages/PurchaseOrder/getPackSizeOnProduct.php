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


$data['PackSize'] 	= '';
$data['ProductSegment']		= '';
$data['ListPrice']		= '';
$data['condition']='';
$arrCus[] = $data;


$SelectRTTxt = "SELECT ppc.ListPrice,ps.PackSize,ps.UnitSize,u.Abbrevation,ppc.RecID as PackSizeRecID,pseg.ProductSegment,p.RecID as ProductRecID FROM product_packsize_ch ppc 
				LEFT JOIN product p ON p.RecID=ppc.ProductRecID
				LEFT JOIN pack_size ps ON ps.RecID=ppc.PackSizeRecID
				LEFT JOIN uom u ON u.RecID=ps.UOMRecID
				LEFT JOIN productsegment pseg ON pseg.RecID=p.ProductSegmentRecID
				WHERE ppc.Active=1 AND ppc.RecID NOT IN (SELECT ProductPacksizeRecID From purchaseorderchild 
														   WHERE POHeaderRecID=$PurchaseOrderRecID)";
						 

if($Product!='')
{
	$SelectRTTxt.=" AND p.ProductName LIKE :Product ";
}

$SelectRT=$pdo->prepare($SelectRTTxt);
//$SelectRT->bindValue('PurchaseOrderRecID',$PurchaseOrderRecID);
if($Product!='')
{
	$SelectRT->bindValue('Product',$Product);
}
$SelectRT->execute();
$SelectRTArr	= $SelectRT->fetchAll(PDO::FETCH_ASSOC);
foreach($SelectRTArr as $sst)
{

	$PackSize= $sst['PackSize'];
	$UnitSize= $sst['UnitSize'];
	$UnitOfMeasure= $sst['Abbrevation'];
	if($PackSize>1 && $UnitSize>1)
	{ 
	$X= $UnitSize.' X '.$PackSize.' '.$UnitOfMeasure; 
	$condition=1;
	}
	if($PackSize==1 && $UnitSize>1)
	{
	$X= $UnitSize.' '.$UnitOfMeasure;
	$condition=2;
	}
	if($PackSize>1 && $UnitSize==1)
	{
	$X= $PackSize.' '.$UnitOfMeasure;
	$condition=3;
	}
	if($PackSize==1 && $UnitSize==1)
	{
	$X= '1 '.$UnitOfMeasure;
	$condition=4;
	}
	//$data['ProductCode'] 		= htmlspecialchars($sst['ProductCode']);
	$data['PackSize'] 			= htmlspecialchars($X);
	$data['PackSizeRecID'] 		= $sst['PackSizeRecID'];
	$data['ProductSegment']		= $sst['ProductSegment'];
	$data['ListPrice']			= $sst['ListPrice'];
	$data['ProductRecID']		= $sst['ProductRecID'];
	$data['condition']			= $X.'-'.$condition;
	
	
	$arrCus[] = $data;
}				


echo (json_encode($arrCus));
?>