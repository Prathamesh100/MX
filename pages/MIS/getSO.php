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


$data['SORecID']	= '';
$data['SOName'] 	= 'SELECT';
$arrCus[] 		= $data;

$sql = "SELECT d.RecID,d.EmployeeName FROM employee d
		WHERE Active=1 AND (d.DesignationRecID=3 OR d.DesignationRecID=7 OR d.DesignationRecID=8 OR d.DesignationRecID=9) ";

if($Region!='-1')
{
$sql.="  AND d.RegionRecID=:Region ";
}

if($Territory!='-1')
{
$sql.=" AND d.TerritoryRecID=:Territory";
}
if($Headquarter!='-1')
{
$sql.=" AND d.RegionTerritoryHQRecID=:Headquarter ";
}

$sql.=" ORDER BY d.EmployeeName";
$sql=$pdo->prepare($sql);
if($Region!='-1')
{
$sql->bindValue('Region',$Region); 
}
if($Territory!='-1')
{
$sql->bindValue('Territory',$Territory); 
}
if($Headquarter!='-1')
{
$sql->bindValue('Headquarter',$Headquarter); 
}
$sql->execute();

$Result=$sql->fetchAll(PDO::FETCH_ASSOC);
foreach($Result as $row)
{
	$data['SORecID']	= $row['RecID'];
	$data['SOName'] 	= htmlspecialchars($row['EmployeeName']);
	
	$arrCus[] 			= $data;
}				

echo (json_encode($arrCus));
?>