<?php
/*******************************************************************************************************
 SrNo.	Date			Name		Description
********************************************************************************************************/
include '../../common/global.php';

$tmprecid	= $_GET['tmprecid'];
$nrval		= $_GET['nrval'];

$data 	= array();
$arrCus = array();
$pdo 	= Database::connect();

$SelectDetails = $pdo->prepare("SELECT DistributorRecID,ProductRecID,RetailSaleHdRecID,InvoiceNo 
								FROM retail_sale_ch_temp 
								WHERE RecID=:RecID");
$SelectDetails->bindValue('RecID',$tmprecid);
$SelectDetails->execute();
$SelectDetailsDS 	= $SelectDetails->fetch();
$DistributorRecID 	= $SelectDetailsDS['DistributorRecID'];
$ProductRecID 		= $SelectDetailsDS['ProductRecID'];
$RetailSaleHdRecID	= $SelectDetailsDS['RetailSaleHdRecID'];
$RetailSaleInvoiceNo	= $SelectDetailsDS['InvoiceNo'];

//Check in Tmp
$SelectValTxt = "SELECT COUNT(*) AS DuplicateCount
					FROM retail_sale_ch_temp
					WHERE NR=:NR AND DistributorRecID=:DistributorRecID 
					AND ProductRecID=:ProductRecID AND RetailSaleHdRecID=:RetailSaleHDRecID
					AND InvoiceNo=:RetailSaleInvoiceNo
					AND RecID!=:RecID";
$SelectValQry = $pdo->prepare($SelectValTxt);
$SelectValQry->bindValue('RecID',$tmprecid);
$SelectValQry->bindValue('NR',$nrval);
$SelectValQry->bindValue('DistributorRecID',$DistributorRecID);
$SelectValQry->bindValue('ProductRecID',$ProductRecID);
$SelectValQry->bindValue('RetailSaleHDRecID',$RetailSaleHdRecID);
$SelectValQry->bindValue('RetailSaleInvoiceNo',$RetailSaleInvoiceNo);
$SelectValQry->execute();
$SelectValQryDS = $SelectValQry->fetch();
$DuplicateCount = $SelectValQryDS['DuplicateCount'];


$data['DuplicateCount']	= $DuplicateCount;
$arrCus[] 				= $data;

echo (json_encode($arrCus));
?>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           