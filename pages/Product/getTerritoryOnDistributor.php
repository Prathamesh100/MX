<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$RegionRecID	= $_GET['Region'];

$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();


$data['RTRecID']		= '';
$data['TerritoryName'] 	= 'SELECT';
$arrCus[] = $data;


$SelectRT = $pdo->prepare("SELECT * FROM region_territory rt WHERE rt.RegionRecID=:RegionRecID ORDER BY TerritoryName");

$SelectRT->bindValue('RegionRecID',$RegionRecID);
$SelectRT->execute();
$SelectRTArr	= $SelectRT->fetchAll(PDO::FETCH_ASSOC);
foreach($SelectRTArr as $sst)
{
	$data['RTRecID']				= $sst['RecID'];
	$data['TerritoryName'] 			= htmlspecialchars($sst['TerritoryName']);
	
	$arrCus[] = $data;
}				


echo (json_encode($arrCus));
?>