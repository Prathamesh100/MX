<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$ProductCode				= $_GET['ProductCode'];
$PurchaseOrderRecID		= $_GET['PurchaseOrderRecID'];
/*
$Product	= $_POST['Product'];
$PurchaseOrderRecID		= $_POST['PurchaseOrderRecID'];
*/

$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();


//$data['ListPrice'] 	= '';
//$data['PackSize'] 	= '';
//$arrCus[] = $data;

 $SelectPurchaseOrderHeaderQry	= $pdo->prepare("SELECT poh.CompanyRecID 
											FROM purchaseorderheader poh
											 WHERE poh.RecID=:PurchaseOrderRecID");
	$SelectPurchaseOrderHeaderQry->bindValue('PurchaseOrderRecID',$PurchaseOrderRecID);
	$SelectPurchaseOrderHeaderQry->execute();
	$SelectPurchaseOrderHeaderQryDS	= $SelectPurchaseOrderHeaderQry->fetch();
	$CompanyRecID					= $SelectPurchaseOrderHeaderQryDS['CompanyRecID'];
$SelectRTTxt = "SELECT pppch.ListPrice,ps.PackSize,ppc.RecID as PackSizeRecID,p.ProductName,pseg.ProductSegment,p.RecID as ProductRecID,ps.UnitSize,u.Abbrevation,plh.RecID as PriceListRecID
				 FROM product_packsize_ch ppc
				LEFT JOIN product p ON p.RecID=ppc.ProductRecID
				LEFT JOIN pack_size ps ON ps.RecID=ppc.PackSizeRecID
				LEFT JOIN productsegment pseg ON pseg.RecID=p.ProductSegmentRecID
				LEFT JOIN uom u ON u.RecID=ps.UOMRecID
				LEFT JOIN product_packsize_pricelist_ch pppch ON pppch.ProductRecID=ppc.ProductRecID AND pppch.ProductPackSizeRecID=ppc.RecID
				LEFT JOIN price_list_header plh ON plh.RecID=pppch.PriceListHeaderRecID 
			  WHERE ppc.RecID!='' AND ppc.Active=1 AND p.CompanyRecID=$CompanyRecID ";
						 

if($ProductCode!='')
{
	$SelectRTTxt.=" AND ppc.ProductCode=:ProductCode ";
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
	$PackSize= $sst['PackSize'];
	$UnitSize= $sst['UnitSize'];
	$UnitOfMeasure= $sst['Abbrevation'];
	if($PackSize>1 && $UnitSize>1)
	{ 
	$X= $UnitSize.' X '.$PackSize.' '.$UnitOfMeasure; 
	}
	if($PackSize==1 && $UnitSize>1)
	{
	$X= $UnitSize.' '.$UnitOfMeasure;
	}
	if($PackSize>1 && $UnitSize==1)
	{
	$X= $PackSize.' '.$UnitOfMeasure;
	}
	if($PackSize==1 && $UnitSize==1)
	{
	$X= '1 '.$UnitOfMeasure;
	}
	//$data['ProductCode'] 		= htmlspecialchars($sst['ProductCode']);
	$data['ListPrice'] 			= $sst['ListPrice'];
	$data['PackSize'] 			= $X; //$sst['PackSize']
	$data['ProductName'] 		= $sst['ProductName']; //.' - '.$sst['PackSize']
	$data['PackSizeRecID']		= $sst['PackSizeRecID'];
	$data['ProductSegment']		= $sst['ProductSegment'];
	$data['ProductRecID']		= $sst['ProductRecID'];
	$data['PriceListRecID']		= $sst['PriceListRecID'];
	
	$arrCus[] = $data;
}				


echo (json_encode($arrCus));
?>