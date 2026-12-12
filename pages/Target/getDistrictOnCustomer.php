<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$StateRecID	= $_GET['State'];

$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();


$data['DRecID']		= '';
$data['DistrictName'] 	= 'SELECT';
$arrCus[] = $data;


$SelectRT = $pdo->prepare("SELECT * FROM district rt WHERE rt.StateRecID=:StateRecID ORDER BY DistrictName");

$SelectRT->bindValue('StateRecID',$StateRecID);
$SelectRT->execute();
$SelectRTArr	= $SelectRT->fetchAll(PDO::FETCH_ASSOC);
foreach($SelectRTArr as $sst)
{
	$data['DRecID']				= $sst['RecID'];
	$data['DistrictName'] 			= htmlspecialchars($sst['DistrictName']);
	
	$arrCus[] = $data;
}				


echo (json_encode($arrCus));
?>