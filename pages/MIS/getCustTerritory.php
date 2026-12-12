<?php
//Created By Tejasvi on 19/04/2016
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description
**************************************************************************************************************************************************/
include '../../common/global.php';

$RegionID=$_POST['region'];


$pdo=Database::connect();
$select = "SELECT RecID , TerritoryName FROM region_territory WHERE RegionRecID=$RegionID ORDER BY TerritoryName";

$d = new DomDocument('1.0', 'UTF-8');

$Territory = $d->createElement('user');


foreach($pdo->query($select) as $Territoryqueryfetch)
{
	$TerritoryCid=$Territoryqueryfetch['RecID'];
	$TerritoryCname=htmlspecialchars($Territoryqueryfetch['TerritoryName']);
	

	$u = $d->createElement('u');
	
	$TerritoryCid = $d->createElement('id',$TerritoryCid);
    $u->appendChild($TerritoryCid);
	
    $TerritoryCname = $d->createElement('Territory',$TerritoryCname);
    $u->appendChild($TerritoryCname);

	$Territory->appendChild($u);
}
$d->appendChild($Territory);
header('Content-type: text/xml');
echo $d->saveXML();
?>