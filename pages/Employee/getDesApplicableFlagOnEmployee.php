<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$Designation	= $_GET['Designation'];

$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();


$data['RegionApplicable']		= '';
$data['TerritoryApplicable'] 	= '';
$data['HeadquarterApplicable'] 	= '';
$arrCus[] = $data;


$SelectRT = $pdo->prepare("SELECT * FROM designation d WHERE d.RecID=:Designation");

$SelectRT->bindValue('Designation',$Designation);
$SelectRT->execute();
$SelectRTArr	= $SelectRT->fetchAll(PDO::FETCH_ASSOC);
foreach($SelectRTArr as $sst)
{
	$data['RegionApplicable']				= $sst['RegionApplicable'];
	$data['TerritoryApplicable'] 			= $sst['TerritoryApplicable'];
	$data['HeadquarterApplicable'] 			= $sst['HeadquarterApplicable'];
	
	$arrCus[] = $data;
}				


echo (json_encode($arrCus));
?>