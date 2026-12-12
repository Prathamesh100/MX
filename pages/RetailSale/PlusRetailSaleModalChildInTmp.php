<?php
/*******************************************************************************************************
 SrNo.	Date			Name		Description
********************************************************************************************************/
include '../../common/global.php';

$tmprecid	= $_GET['tmprecid'];

$pdo = Database::connect();

$SetValTxt = "INSERT INTO retail_sale_ch_temp(RetailSaleHdRecID,DistributorRecID,InvoiceNo,ProductPacksizeRecID,ProductSegmentRecID,ProductRecID,Quantity,NR,UserRecID,PackSize,PrimarySaleRecID)
					SELECT RetailSaleHdRecID,DistributorRecID,InvoiceNo,ProductPacksizeRecID,ProductSegmentRecID,ProductRecID,0,NR,$LoggedInUser,PackSize,PrimarySaleRecID
						FROM retail_sale_ch_temp
						WHERE RecID=:RecID";


$SetValQry = $pdo->prepare($SetValTxt);
$SetValQry->bindValue('RecID',$tmprecid);
$SetValQry->execute();

?>

<?php
$html = '';
echo json_encode($html);
?>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           