<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description
**************************************************************************************************************************************************/
include '../../common/global.php';

$Region    		= $_GET['Region'];
$Territory    	= $_GET['Territory'];
$Headquarter    = $_GET['Headquarter'];

$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();


$data['CRecID']	= '';
$data['CName'] 	= 'SELECT';
$arrCus[] 		= $data;

$sql = "SELECT d.RecID,d.CustomerName FROM customer d
		WHERE d.RecID !='' ";

if($Region!='')
{
$sql.="  AND d.RegionRecID=:Region ";
}

if($Territory!='')
{
$sql.=" AND d.TerritoryRecID=:Territory";
}
if($Headquarter!='')
{
$sql.=" AND d.RegionTerritoryHQRecID=:Headquarter ";
}

$sql.=" ORDER BY d.CustomerName";
$sql=$pdo->prepare($sql);
if($Region!='')
{
$sql->bindValue('Region',$Region); 
}
if($Territory!='')
{
$sql->bindValue('Territory',$Territory); 
}
if($Headquarter!='')
{
$sql->bindValue('Headquarter',$Headquarter); 
}
$sql->execute();

$Result=$sql->fetchAll(PDO::FETCH_ASSOC);
foreach($Result as $row)
{
	$data['CRecID']	= $row['RecID'];
	$data['CName'] 	= htmlspecialchars($row['CustomerName']);
	
	$arrCus[] 			= $data;
}				

echo (json_encode($arrCus));
?>