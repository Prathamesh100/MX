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


$data['ERecID']		= '';
$data['EName'] 	= 'SELECT';
$arrCus[] = $data;


$SelectRT = $pdo->prepare("SELECT * FROM distributor 
								WHERE RegionRecID=:RegionRecID AND TerritoryRecID=:RegionTerritoryRecID AND HeadquarterRecID=:HeadquarterRecID AND Active=1
								ORDER BY DistributorName");

$SelectRT->bindValue('RegionRecID',$RegionRecID);
$SelectRT->bindValue('RegionTerritoryRecID',$TerritoryRecID);
$SelectRT->bindValue('HeadquarterRecID',$HeadquarterRecID);
$SelectRT->execute();
$SelectRTArr	= $SelectRT->fetchAll(PDO::FETCH_ASSOC);
foreach($SelectRTArr as $sst)
{
	$data['ERecID']				= $sst['RecID'];
	$data['EName'] 			= htmlspecialchars($sst['DistributorName']);
	
	$arrCus[] = $data;
}				


echo (json_encode($arrCus));
?>