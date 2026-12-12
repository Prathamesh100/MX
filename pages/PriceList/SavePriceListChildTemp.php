<?php
/*******************************************************************************************************
 SrNo.	Date			Name		Description
********************************************************************************************************/
include '../../common/global.php';

$NewListPrice			= $_GET['NewListPrice'];
$PriceListChildTempRecID	= $_GET['PriceListChildTempRecID'];


$pdo = Database::connect();
/*
$totalInsertedRecord=0;
$data 	= array();
$arrCus = array();
*/
$AddedOnDateTime = date('Y-m-d H:i:s');


							
$UpdateInTmp = $pdo->prepare("UPDATE price_list_child_temp tct
									INNER JOIN price_list_child tc ON tct.PriceListChildRecID=tc.RecID
									 SET tct.NewListPrice=:NewListPrice 
									 WHERE tct.PriceListChildRecID=:PriceListChildTempRecID ");
$UpdateInTmp->bindValue('NewListPrice',$NewListPrice);
$UpdateInTmp->bindValue('PriceListChildTempRecID',$PriceListChildTempRecID);
$UpdateInTmp->execute();

?>

<?php
$html = '';
echo json_encode($html);
//echo (json_encode($arrCus));
?>                                                                                                                                                                               