<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description
**************************************************************************************************************************************************/
include '../../common/global.php';

$Region    		= $_GET['Region'];
/**/$Territory  = $_GET['Territory'];
$Headquarter    = $_GET['Headquarter'];/**/

$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();


$data['ERecID']	= '';
$data['EName'] 	= 'SELECT';
$arrCus[] 		= $data;

$sql = "SELECT d.RecID,d.EmployeeName 
        FROM employee d
		WHERE d.RecID !=''  ";
//AND DesignationRecID IN(3,7,8,9) //removed for manager entry change.

if($Region!='')
{
$sql.="  AND d.RegionRecID=:Region ";
}
/**/
if($Territory!='')
{
$sql.=" AND d.TerritoryRecID=:Territory";
}
if($Headquarter!='')
{
$sql.=" AND d.RegionTerritoryHQRecID=:Headquarter ";
}
/**/
$sql.=" ORDER BY d.EmployeeName";
$sql=$pdo->prepare($sql);
if($Region!='')
{
$sql->bindValue('Region',$Region); 
}
/**/if($Territory!='')
{
$sql->bindValue('Territory',$Territory); 
}
if($Headquarter!='')
{
$sql->bindValue('Headquarter',$Headquarter); 
}/**/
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