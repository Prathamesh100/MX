<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';


$PriceListRecID		= $_GET['PriceListRecID'];
/*
$Product	= $_POST['Product'];
$PurchaseOrderRecID		= $_POST['PurchaseOrderRecID'];
*/

$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();



$arrCus[] = $data;


$SelectRTTxt = "SELECT COUNT(RecID) as PackSizeMasterCount
				 FROM product_packsize_ch ppc
			  	 WHERE ppc.RecID!='' AND ppc.Active=1 ";
						 
$SelectRT=$pdo->prepare($SelectRTTxt);

$SelectRT->execute();
$SelectRTArr	= $SelectRT->fetchAll(PDO::FETCH_ASSOC);
foreach($SelectRTArr as $sst)
{
	$PackSizeMasterCount= $sst['PackSizeMasterCount'];
}

$SelectRTTxt1 = "SELECT COUNT(ProductPackSizeRecID) as PackSizeInPriceListCount
				 FROM price_list_child ppc
			  	 WHERE ppc.RecID!='' AND ppc.PriceListHeaderRecID=$PriceListRecID ";
						 
$SelectRT1=$pdo->prepare($SelectRTTxt1);

$SelectRT1->execute();
$SelectRTArr1	= $SelectRT1->fetchAll(PDO::FETCH_ASSOC);
foreach($SelectRTArr1 as $sst)
{
	$PackSizeInPriceListCount= $sst['PackSizeInPriceListCount'];
}

if($PackSizeMasterCount==$PackSizeInPriceListCount)
{
		$data['CountCheck']	='match';
}
else
{
		$data['CountCheck']	='not match';
}

	
	
	$arrCus[] = $data;
				


echo (json_encode($arrCus));
?>