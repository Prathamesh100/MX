<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description
**************************************************************************************************************************************************/
include '../../common/global.php';

$Region    		= $_GET['Region'];
$Territory    	= $_GET['Territory'];
$Headquarter    = $_GET['Headquarter'];
$Emp            = $_GET['Emp'];

$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();


$data['ERecID']	= '';
$data['EName'] 	= 'SELECT';
$arrCus[] 		= $data;

$sql = "SELECT d.RecID,d.EmployeeName 
        FROM employee d
		WHERE d.RecID !=:Emp 
        AND Active=1 ";


if($Region>0)
{
$sql.="  AND d.RegionRecID=:Region ";
}

if($Territory>0)
{
$sql.=" AND d.TerritoryRecID=:Territory";
}
/*if($Headquarter>0)
{
$sql.=" AND d.RegionTerritoryHQRecID=:Headquarter ";
}*/

$sql.=" ORDER BY d.EmployeeName";
$sql=$pdo->prepare($sql);
$sql->bindValue('Emp',$Emp); 
if($Region>0)
{
$sql->bindValue('Region',$Region); 
}
if($Territory>0)
{
$sql->bindValue('Territory',$Territory); 
}
/*if($Headquarter>0)
{
$sql->bindValue('Headquarter',$Headquarter); 
}*/
$sql->execute();

$Result=$sql->fetchAll(PDO::FETCH_ASSOC);
foreach($Result as $row)
{
	$data['ERecID']	= $row['RecID'];
	$data['EName'] 	= htmlspecialchars($row['EmployeeName']);
	
	$arrCus[] 			= $data;
}				

echo (json_encode($arrCus));
?>