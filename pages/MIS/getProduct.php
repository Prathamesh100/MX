<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description
**************************************************************************************************************************************************/
include '../../common/global.php';


$ProductSegment = $_GET['ProductSegment'];

$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();


$data['PRecID']	= '';
$data['PName'] 	= 'SELECT';
$arrCus[] 		= $data;

$sql = "SELECT RecID,ProductName FROM product
		WHERE RecID !='' ";

if($ProductSegment!='-1')
{
$sql.="  AND ProductSegmentRecID=:ProductSegment ";
}

$sql.=" ORDER BY ProductName";
$sql=$pdo->prepare($sql);

if($ProductSegment!='-1')
{
$sql->bindValue('ProductSegment',$ProductSegment); 
}

$sql->execute();

$Result=$sql->fetchAll(PDO::FETCH_ASSOC);
foreach($Result as $row)
{
	$data['PRecID']	= $row['RecID'];
	$data['PName'] 	= htmlspecialchars($row['ProductName']);
	
	$arrCus[] 			= $data;
}				

echo (json_encode($arrCus));
?>