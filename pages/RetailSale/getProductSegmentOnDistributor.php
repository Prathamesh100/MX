<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$Distributor	= $_GET['Distributor'];

$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();


$data['RTRecID']		= '';
$data['ProductSeg'] 	= 'SELECT';
$arrCus[] = $data;


$SelectRT = $pdo->prepare("SELECT DISTINCT ps.ProductSegment,ps.RecID  FROM productsegment ps
							LEFT JOIN product p ON p.ProductSegmentRecID=ps.RecID
							LEFT JOIN product_packsize_ch ppc ON ppc.ProductRecID=p.RecID
							LEFT JOIN primarysale prim ON prim.ProductPackSizeRecID=ppc.RecID
							WHERE prim.DistributorRecID=:Distributor");

$SelectRT->bindValue('Distributor',$Distributor);
$SelectRT->execute();
$SelectRTArr	= $SelectRT->fetchAll(PDO::FETCH_ASSOC);
foreach($SelectRTArr as $sst)
{
	$data['RTRecID']			=htmlspecialchars( $sst['RecID']);
	$data['ProductSeg'] 		= htmlspecialchars($sst['ProductSegment']);
	
	$arrCus[] = $data;
}				


echo (json_encode($arrCus));
?>