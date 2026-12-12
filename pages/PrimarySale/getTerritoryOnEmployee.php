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

$SelectRTTxt = "SELECT * FROM region_territory rt";
if($RegionRecID!=-1)
{
	$SelectRTTxt.=" WHERE rt.RegionRecID=:RegionRecID ";
}
$SelectRTTxt.=" ORDER BY TerritoryName";

$SelectRT = $pdo->prepare($SelectRTTxt);

if($RegionRecID!=-1)
{
	$SelectRT->bindValue('RegionRecID',$RegionRecID);
}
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