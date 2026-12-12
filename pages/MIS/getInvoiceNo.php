<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description
**************************************************************************************************************************************************/
include '../../common/global.php';

$Region    		= $_GET['Region'];
$Territory    	= $_GET['Territory'];
$Headquarter    = $_GET['Headquarter'];
$Distributor    = $_GET['Distributor'];

$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();


$data['IRecID']	= '';
$data['IName'] 	= 'SELECT';
$arrCus[] 		= $data;

$sql = "SELECT DISTINCT rsc.InvoiceNo FROM retail_sale_ch rsc
		LEFT JOIN distributor d ON d.RecID=rsc.DistributorRecID
		LEFT JOIN distributor_ch dc ON dc.DistributorRecID=d.RecID 
		WHERE d.RecID!='' ";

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
if($Distributor!='-1')
{
$sql.=" AND rsc.DistributorRecID=:Distributor ";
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
if($Distributor!='-1')
{
$sql->bindValue('Distributor',$Distributor); 
}
$sql->execute();

$Result=$sql->fetchAll(PDO::FETCH_ASSOC);
foreach($Result as $row)
{
	$data['IRecID']	= $row['InvoiceNo'];
	$data['IName'] 	= htmlspecialchars($row['InvoiceNo']);
	
	$arrCus[] 			= $data;
}				

echo (json_encode($arrCus));
?>