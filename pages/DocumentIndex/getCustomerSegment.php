<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$CustomerRecID	= $_GET['Customer'];

//$CustomerRecID=1;

$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();


$data['CSRecID'] 	='';
$data['CSName'] 	= '';
$arrCus[] = $data;


$SelectRT = $pdo->prepare("SELECT c.CustomerSegmentRecID,cs.CustomerSegment FROM customer c
								LEFT JOIN customer_segment cs ON cs.RecID=c.CustomerSegmentRecID 
								WHERE c.RecID=:CustomerRecID
								ORDER BY CustomerName");

$SelectRT->bindValue('CustomerRecID',$CustomerRecID);
$SelectRT->execute();
$SelectRTArr	= $SelectRT->fetchAll(PDO::FETCH_ASSOC);
foreach($SelectRTArr as $sst)
{
	$data['CSRecID']			= $sst['CustomerSegmentRecID'];
	$data['CSName'] 			= htmlspecialchars($sst['CustomerSegment']);
	
	$arrCus[] = $data;
}				


echo (json_encode($arrCus));
?>