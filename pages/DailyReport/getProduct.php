<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description
**************************************************************************************************************************************************/
include '../../common/global.php';

$ProdSeg = $_GET['ProdSeg'];

$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();


/*$data['RecID']	         = '';
$data['ProductName'] 	 = 'SELECT';
$arrCus[] 		         = $data;*/

$SelectCustQry = $pdo->prepare("SELECT * FROM product WHERE ProductSegmentRecID=:ProductSegmentRecID ORDER BY ProductName");
$SelectCustQry->bindValue('ProductSegmentRecID',$ProdSeg);
$SelectCustQry->execute();

$Result=$SelectCustQry->fetchAll(PDO::FETCH_ASSOC);
foreach($Result as $row)
{
	$data['RecID']	        = $row['RecID'];
	$data['ProductName'] 	= htmlspecialchars($row['ProductName']);
	$arrCus[] 			    = $data;
}				

echo (json_encode($arrCus));
?>