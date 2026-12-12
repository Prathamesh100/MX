<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$CustomerSegmentRecID	= $_GET['CustomerSegmentRecID'];

$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();


$data['SRecID']		= '';
$data['SubSegName'] 	= 'SELECT';
$arrCus[] = $data;


$SelectSubSeg = $pdo->prepare("SELECT * FROM customer_sub_segment rt WHERE rt.CustomerSegmentRecID=:CustomerSegmentRecID ORDER BY CustomerSubSegmentName");

$SelectSubSeg->bindValue('CustomerSegmentRecID',$CustomerSegmentRecID);
$SelectSubSeg->execute();
$SelectSubSegArr	= $SelectSubSeg->fetchAll(PDO::FETCH_ASSOC);
foreach($SelectSubSegArr as $subseg)
{
	$data['SRecID']				= $subseg['RecID'];
	$data['SubSegName'] 		= htmlspecialchars($subseg['CustomerSubSegmentName']);
	
	$arrCus[] = $data;
}				


echo (json_encode($arrCus));
?>