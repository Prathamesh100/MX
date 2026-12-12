<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$customerSeg	= $_GET['customerSeg'];

//$customerSeg=8;

$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();

/*
$data['PSRecID'] 	='';
$data['PSName'] 	= '';
$arrCus[] = $data;
*/

$SelectRT = $pdo->prepare("SELECT cspsch.ProductSegmentRecID,ps.ProductSegment FROM cust_seg_prod_seg_ch cspsch 
													 LEFT JOIN productsegment ps ON ps.RecID=cspsch.ProductSegmentRecID
													  WHERE cspsch.CustomerSegmentRecID=:CustomerSegmentRecID ");

$SelectRT->bindValue('CustomerSegmentRecID',$customerSeg);
$SelectRT->execute();
$SelectRTArr	= $SelectRT->fetchAll(PDO::FETCH_ASSOC);
foreach($SelectRTArr as $sst)
{
	$data['PSRecID']			= $sst['ProductSegmentRecID'];
	$data['PSName'] 			= htmlspecialchars($sst['ProductSegment']);
	
	$arrCus[] = $data;
}				


echo (json_encode($arrCus));
?>