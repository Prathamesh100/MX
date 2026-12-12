<?php
/*******************************************************************************************************
 SrNo.	Date			Name		Description
********************************************************************************************************/
include '../../common/global.php';

$mainchildid	= $_GET['mainchildid'];

$pdo = Database::connect();
/*
$SelectChildRecord = $pdo->prepare("SELECT RetailSaleHDRecID,DistributorRecID,InvoiceNo,ProductPacksizeRecID,ProductRecID,ProductSegmentRecID 
									FROM retail_sale_ch WHERE RecID=:RecID");
$SelectChildRecord->bindValue('RecID',$mainchildid);
$SelectChildRecord->execute();
$SelectChildRecordDS 	= $SelectChildRecord->fetch();
$RetailSaleHDRecID 			= $SelectChildRecordDS['RetailSaleHDRecID'];
$DistributorRecID 			= $SelectChildRecordDS['DistributorRecID'];
$InvoiceNo		 			= $SelectChildRecordDS['InvoiceNo'];
$ProductPacksizeRecID		= $SelectChildRecordDS['ProductPacksizeRecID'];
$ProductRecID	 			= $SelectChildRecordDS['ProductRecID'];
$ProductSegmentRecID		= $SelectChildRecordDS['ProductSegmentRecID'];
*/
$UpdateTmpRecord = $pdo->prepare("UPDATE retail_sale_ch_temp SET Quantity=0, RetailSaleChildRecID=0
									WHERE RetailSaleChildRecID=:RecID");
$UpdateTmpRecord->bindValue('RecID',$mainchildid);
$UpdateTmpRecord->execute();

/*
$UpdateChildTempRecord = $pdo->prepare("UPDATE retail_sale_ch_temp SET UpdatedInChild=0
										WHERE RetailSaleHdRecID=:RetailSaleHDRecID AND DistributorRecID=:DistributorRecID
										AND InvoiceNo=:InvoiceNo AND ProductPacksizeRecID=:ProductPacksizeRecID
										AND ProductRecID=:ProductRecID AND ProductSegmentRecID=:ProductSegmentRecID");
$UpdateChildTempRecord->bindValue('RetailSaleHDRecID',$RetailSaleHDRecID);
$UpdateChildTempRecord->bindValue('DistributorRecID',$DistributorRecID);
$UpdateChildTempRecord->bindValue('InvoiceNo',$InvoiceNo);
$UpdateChildTempRecord->bindValue('ProductPacksizeRecID',$ProductPacksizeRecID);
$UpdateChildTempRecord->bindValue('ProductRecID',$ProductRecID);
$UpdateChildTempRecord->bindValue('ProductSegmentRecID',$ProductSegmentRecID);
$UpdateChildTempRecord->execute();
*/

$DeleteRecord = $pdo->prepare("DELETE FROM retail_sale_ch WHERE RecID=:RecID");
$DeleteRecord->bindValue('RecID',$mainchildid);
$DeleteRecord->execute();



?>

<?php
$html = '';
echo json_encode($html);
?>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           