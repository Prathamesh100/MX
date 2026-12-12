<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$RegionRecID	= $_GET['Region'];
$TerritoryRecID	= $_GET['Territory'];

//$RegionRecID=1;
//$TerritoryRecID=1;

$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();


$data['RTRecID']		= '';
$data['RegionTerritoryHQName'] 	= 'SELECT';
$arrCus[] = $data;


$SelectRT = $pdo->prepare("SELECT * FROM region_territory_hq hq 
						WHERE hq.RegionRecID=:RegionRecID 
						AND hq.RegionTerritoryRecID=:TerritoryRecID 
						ORDER BY RegionTerritoryHQName ");

$SelectRT->bindValue('RegionRecID',$RegionRecID);
$SelectRT->bindValue('TerritoryRecID',$TerritoryRecID);
$SelectRT->execute();
$SelectRTArr	= $SelectRT->fetchAll(PDO::FETCH_ASSOC);
foreach($SelectRTArr as $sst)
{
	$data['RTRecID']				= $sst['RecID'];
	$data['RegionTerritoryHQName'] 	= htmlspecialchars($sst['RegionTerritoryHQName']);
	
	$arrCus[] = $data;
}				


echo (json_encode($arrCus));
?>