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


$data['DRecID']	= '';
$data['DName'] 	= 'SELECT';
$arrCus[] 		= $data;

$sql = "SELECT d.RecID,d.DistributorCode,d.DistributorName FROM distributor d
		LEFT JOIN distributor_ch dc ON dc.DistributorRecID=d.RecID 
		WHERE d.RecID !='' AND d.Active=1 ";

if($Region!='-1')
{
$sql.="  AND dc.RegionRecID=:Region ";
}

if($Territory!='-1')
{
$sql.=" AND dc.TerritoryRecID=:Territory";
}
if($Headquarter!='-1')
{
$sql.=" AND dc.HeadquarterRecID=:Headquarter ";
}

$sql.=" ORDER BY d.DistributorName";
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
    $Distributor = $row['DistributorCode'].' - '.$row['DistributorName'];
	$data['DRecID']	= $row['RecID'];
	$data['DName'] 	= htmlspecialchars($Distributor);
	
	$arrCus[] 			= $data;
}				

echo (json_encode($arrCus));
?>