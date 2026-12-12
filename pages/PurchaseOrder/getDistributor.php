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


/*$data['DRecID']	= '';
$data['DName'] 	= 'SELECT';
$arrCus[] 		= $data;
*/
$sql = "SELECT d.RecID,d.DistributorCode,d.DistributorName FROM distributor d
		LEFT JOIN distributor_ch dc ON dc.DistributorRecID=d.RecID
		WHERE d.Active=1 ";

if($Region!='')
{
$sql.="  AND dc.RegionRecID=:Region ";
}

if($Territory!='')
{
$sql.=" AND dc.TerritoryRecID=:Territory";
}
if($Headquarter!='')
{
$sql.=" AND dc.HeadquarterRecID=:Headquarter ";
}

$sql.=" ORDER BY d.DistributorName";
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
	$data['DRecID']	= $row['RecID'];
	$data['DName'] 	= $row['DistributorCode'].' | '.$row['DistributorName'];
	
	$arrCus[] 			= $data;
}				

echo (json_encode($arrCus));
?>