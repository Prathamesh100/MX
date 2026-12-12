<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$RegionRecID	= $_GET['Region'];
$TerritoryRecID	= $_GET['Territory'];
$HeadquarterRecID	= $_GET['Headquarter'];

$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();


$data['CRecID']		= '';
$data['CName'] 	= 'SELECT';
$arrCus[] = $data;


$SelectRT = $pdo->prepare("SELECT * FROM customer 
								WHERE RegionRecID=:RegionRecID AND TerritoryRecID=:RegionTerritoryRecID AND RegionTerritoryHQRecID=:HeadquarterRecID AND Active=1
								AND CustomerSegmentRecID>0
								ORDER BY CustomerName");

$SelectRT->bindValue('RegionRecID',$RegionRecID);
$SelectRT->bindValue('RegionTerritoryRecID',$TerritoryRecID);
$SelectRT->bindValue('HeadquarterRecID',$HeadquarterRecID);
$SelectRT->execute();
$SelectRTArr	= $SelectRT->fetchAll(PDO::FETCH_ASSOC);
foreach($SelectRTArr as $sst)
{
	$data['CRecID']				= $sst['RecID'];
	$data['CName'] 			= htmlspecialchars($sst['CustomerName']);
	
	$arrCus[] = $data;
}				


echo (json_encode($arrCus));
?>