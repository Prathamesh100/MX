<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$ProductCode				= $_GET['ProductCode'];
$PriceList					= $_GET['PriceList'];
/*
$Product	= $_POST['Product'];
$PurchaseOrderRecID		= $_POST['PurchaseOrderRecID'];
*/

$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();


$data['ListPrice'] 	= '';
$data['PackSize'] 	= '';
$arrCus[] = $data;


$SelectRTTxt = "SELECT pppch.ListPrice
				 FROM product_packsize_ch ppc
				LEFT JOIN product p ON p.RecID=ppc.ProductRecID 
				LEFT JOIN pack_size ps ON ps.RecID=ppc.PackSizeRecID
				LEFT JOIN productsegment pseg ON pseg.RecID=p.ProductSegmentRecID
				LEFT JOIN uom u ON u.RecID=ps.UOMRecID
				LEFT JOIN product_packsize_pricelist_ch pppch ON pppch.ProductRecID=p.RecID AND pppch.ProductPackSizeRecID=ppc.RecID
				LEFT JOIN price_list_header plh ON plh.RecID=pppch.PriceListHeaderRecID 
			  	WHERE plh.RecID=$PriceList ";
						 

if($ProductCode!='')
{
	$SelectRTTxt.=" AND ppc.ProductCode LIKE :ProductCode ";
}

$SelectRT=$pdo->prepare($SelectRTTxt);
//$SelectRT->bindValue('PurchaseOrderRecID',$PurchaseOrderRecID);
if($ProductCode!='')
{
	$SelectRT->bindValue('ProductCode',$ProductCode);
}
$SelectRT->execute();
$SelectRTArr	= $SelectRT->fetchAll(PDO::FETCH_ASSOC);
foreach($SelectRTArr as $sst)
{
	
	//$data['ProductCode'] 		= htmlspecialchars($sst['ProductCode']);
	$data['ListPrice'] 			= $sst['ListPrice'];

	
	$arrCus[] = $data;
}				


echo (json_encode($arrCus));
?>