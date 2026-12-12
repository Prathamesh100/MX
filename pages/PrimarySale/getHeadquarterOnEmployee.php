<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$RegionRecID	= $_GET['Region'];
$TerritoryRecID	= $_GET['Territory'];
$Reg			= $_GET['Reg'];

$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();


$data['HRecID']		= '';
$data['HQName'] 	= 'SELECT';
$arrCus[] = $data;


$SelectRT = $pdo->prepare("SELECT * FROM region_territory_hq 
								WHERE RegionRecID=:RegionRecID AND RegionTerritoryRecID=:RegionTerritoryRecID
								ORDER BY RegionTerritoryHQName");

$SelectRT->bindValue('RegionRecID',$RegionRecID);
$SelectRT->bindValue('RegionTerritoryRecID',$TerritoryRecID);
$SelectRT->execute();
$SelectRTArr	= $SelectRT->fetchAll(PDO::FETCH_ASSOC);
foreach($SelectRTArr as $sst)
{
	$data['HRecID']				= $sst['RecID'];
	$data['HQName'] 			= htmlspecialchars($sst['RegionTerritoryHQName']);
	
	$arrCus[] = $data;
}				


echo (json_encode($arrCus));
?>