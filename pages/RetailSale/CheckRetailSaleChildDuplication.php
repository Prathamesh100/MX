<?php
/*******************************************************************************************************
 SrNo.	Date			Name		Description
********************************************************************************************************/
include '../../common/global.php';

$mainchildid	= $_GET['mainchildid'];
$nrval			= $_GET['nrval'];

$data 	= array();
$arrCus = array();
$pdo 	= Database::connect();

$SelectDetails = $pdo->prepare("SELECT DistributorRecID,ProductRecID,RetailSaleHDRecID,InvoiceNo FROM retail_sale_ch WHERE RecID=:RecID");
$SelectDetails->bindValue('RecID',$mainchildid);
$SelectDetails->execute();
$SelectDetailsDS 	= $SelectDetails->fetch();
$DistributorRecID 	= $SelectDetailsDS['DistributorRecID'];
$ProductRecID 		= $SelectDetailsDS['ProductRecID'];
$RetailSaleHdRecID	= $SelectDetailsDS['RetailSaleHDRecID'];
$RetailSaleInvoiceNo	= $SelectDetailsDS['InvoiceNo'];

//Check in Tmp
$SelectValTxt = "SELECT COUNT(*) AS DuplicateCount
					FROM retail_sale_ch
					WHERE NR=:NR AND DistributorRecID=:DistributorRecID 
					AND ProductRecID=:ProductRecID AND RetailSaleHDRecID=:RetailSaleHdRecID
					AND InvoiceNo=:RetailSaleInvoiceNo
					AND RecID!=:RecID";
$SelectValQry = $pdo->prepare($SelectValTxt);
$SelectValQry->bindValue('RecID',$mainchildid);
$SelectValQry->bindValue('NR',$nrval);
$SelectValQry->bindValue('DistributorRecID',$DistributorRecID);
$SelectValQry->bindValue('ProductRecID',$ProductRecID);
$SelectValQry->bindValue('RetailSaleHdRecID',$RetailSaleHdRecID);
$SelectValQry->bindValue('RetailSaleInvoiceNo',$RetailSaleInvoiceNo);
$SelectValQry->execute();
$SelectValQryDS = $SelectValQry->fetch();
$DuplicateCount = $SelectValQryDS['DuplicateCount'];


$data['DuplicateCount']	= $DuplicateCount;
$arrCus[] 				= $data;

echo (json_encode($arrCus));
?>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           