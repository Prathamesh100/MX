<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$ModalCustomerRecID	= $_GET['ModalCustomerRecID'];

$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();

/*
$data['SRecID']		= '';
$data['SubSegName'] 	= 'SELECT';
*/
//$arrCus[] = $data;


$SelectSubSeg = $pdo->prepare("SELECT c.CustomerSegmentRecID,cs.CustomerSegment,c.CustomerSubSegmentRecID,css.CustomerSubSegmentName,c.StateRecID,s.StateName,
								c.DistrictRecID,d.DistrictName 
							   FROM customer c 
								LEFT JOIN customer_segment cs ON cs.RecID=c.CustomerSegmentRecID
								LEFT JOIN customer_sub_segment css ON css.RecID=c.CustomerSubSegmentRecID
								LEFT JOIN state s ON s.RecID=c.StateRecID
								LEFT JOIN district d ON d.RecID=c.DistrictRecID							   
							   WHERE c.RecID=:ModalCustomerRecID ");

$SelectSubSeg->bindValue('ModalCustomerRecID',$ModalCustomerRecID);
$SelectSubSeg->execute();
$SelectSubSegArr	= $SelectSubSeg->fetchAll(PDO::FETCH_ASSOC);
foreach($SelectSubSegArr as $subseg)
{
	$data['CustomerSegmentRecID']				= $subseg['CustomerSegmentRecID'];
	$data['CustomerSegment'] 					= htmlspecialchars($subseg['CustomerSegment']);
	
	$data['CustomerSubSegmentRecID']			= $subseg['CustomerSubSegmentRecID'];
	$data['CustomerSubSegmentName'] 			= htmlspecialchars($subseg['CustomerSubSegmentName']);
	
	
	$data['StateRecID']							= $subseg['StateRecID'];
	$data['StateName'] 							= htmlspecialchars($subseg['StateName']);
	
	$data['DistrictRecID']						= $subseg['DistrictRecID'];
	$data['DistrictName'] 						= htmlspecialchars($subseg['DistrictName']);
	
	$arrCus[] = $data;
}				


echo (json_encode($arrCus));
?>