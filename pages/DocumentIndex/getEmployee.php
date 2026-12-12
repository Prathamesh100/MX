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


$SelectRT = $pdo->prepare("SELECT * FROM employee 
								WHERE RegionRecID=:RegionRecID AND TerritoryRecID=:RegionTerritoryRecID AND RegionTerritoryHQRecID=:HeadquarterRecID AND Active=1
								AND DesignationRecID IN (3,7,8,9)
								ORDER BY EmployeeName");

$SelectRT->bindValue('RegionRecID',$RegionRecID);
$SelectRT->bindValue('RegionTerritoryRecID',$TerritoryRecID);
$SelectRT->bindValue('HeadquarterRecID',$HeadquarterRecID);
$SelectRT->execute();
$SelectRTArr	= $SelectRT->fetchAll(PDO::FETCH_ASSOC);
foreach($SelectRTArr as $sst)
{
	$data['ERecID']				= $sst['RecID'];
	$data['EName'] 			= htmlspecialchars($sst['EmployeeName']);
	
	$arrCus[] = $data;
}				


echo (json_encode($arrCus));
?>