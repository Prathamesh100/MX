<?php
//Created By Tejasvi on 19/04/2016
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description
**************************************************************************************************************************************************/
include '../../common/global.php';

$RegionRecID    = $_POST['RegionRecID'];
$TerritoryRecID = $_POST['TerritoryRecID'];

//$RegionRecID    = 1;
//$TerritoryRecID = 21;


$pdo=Database::connect();//Changed*
$sql = $pdo->prepare('SELECT RecID,RegionTerritoryHQName FROM region_territory_hq WHERE RegionRecID=:RegionRecID AND RegionTerritoryRecID =:TerritoryRecID ORDER BY RegionTerritoryHQName');
$sql->execute(array(':RegionRecID'=>$RegionRecID,':TerritoryRecID'=>$TerritoryRecID));

$d = new DomDocument('1.0', 'UTF-8');

$Headquarter = $d->createElement('cust');

$Result=$sql->fetchAll();

foreach($Result as $row)

	{


	$HQid=$row['RecID'];
	$HQ=htmlspecialchars($row['RegionTerritoryHQName']);
	

	$u = $d->createElement('u');
	
	$HQid = $d->createElement('id',$HQid);
    $u->appendChild($HQid);
	
    $HQ = $d->createElement('HQ',$HQ);
    $u->appendChild($HQ);

	$Headquarter->appendChild($u);
}
$d->appendChild($Headquarter);
header('Content-type: text/xml');
echo $d->saveXML();
?>