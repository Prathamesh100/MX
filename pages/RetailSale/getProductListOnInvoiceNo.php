<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$ProductSegment	= $_GET['ProductSegment'];
$InvoiceNo		= $_GET['InvoiceNo'];
/*
$ProductSegment	= $_POST['ProductSegment'];
$InvoiceNo		= $_POST['InvoiceNo'];
*/
$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();



$data['ProductName'] 	= '';
$arrCus[] = $data;


$SelectRTTxt = "SELECT DISTINCT ProductName FROM product p
						 LEFT JOIN productsegment ps ON ps.RecID=p.ProductSegmentRecID
						 LEFT JOIN product_packsize_ch ppc ON ppc.ProductRecID=p.RecID
						 LEFT JOIN primarysale prim ON prim.ProductPackSizeRecID=ppc.RecID
						 WHERE p.ProductSegmentRecID=:ProductSegment ";
						 

if($InvoiceNo!='')
{
	$SelectRTTxt.=" AND prim.InvoiceNo=:InvoiceNo ";
}

$SelectRT=$pdo->prepare($SelectRTTxt);
$SelectRT->bindValue('ProductSegment',$ProductSegment);
if($InvoiceNo!='')
{
	$SelectRT->bindValue('InvoiceNo',$InvoiceNo);
}
$SelectRT->execute();
$SelectRTArr	= $SelectRT->fetchAll(PDO::FETCH_ASSOC);
foreach($SelectRTArr as $sst)
{
	
	$data['ProductName'] 		= htmlspecialchars($sst['ProductName']);
	
	$arrCus[] = $data;
}				


echo (json_encode($arrCus));
?>