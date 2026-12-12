<?php
/*******************************************************************************************************
 SrNo.	Date			Name		Description
********************************************************************************************************/
include '../../common/global.php';
$pdo = Database::connect();
$UpdateInTmp = $pdo->prepare("UPDATE price_list_child tc
									INNER JOIN price_list_child_temp tct ON tct.PriceListChildRecID=tc.RecID
									 SET tc.NewListPrice=tct.NewListPrice WHERE tct.NewListPrice!='' OR tct.NewListPrice!=0 ");

$UpdateInTmp->execute();
	
?>

<?php
$html = '';
echo json_encode($html);
//echo (json_encode($arrCus));
?>                                                                                                                                                                               