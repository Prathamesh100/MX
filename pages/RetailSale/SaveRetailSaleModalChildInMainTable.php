<?php
/*******************************************************************************************************
 SrNo.	Date			Name		Description
********************************************************************************************************/
include '../../common/global.php';

$TmpHeaderid	= $_GET['TmpHeaderid'];

$pdo = Database::connect();
/*
$totalInsertedRecord=0;
$data 	= array();
$arrCus = array();
*/
$AddedOnDateTime = date('Y-m-d H:i:s');

$InsertInChildQry = $pdo->prepare("INSERT INTO retail_sale_ch(RetailSaleHDRecID,DistributorRecID,InvoiceNo,ProductPacksizeRecID,ProductSegmentRecID,ProductRecID,Quantity,NR,Amount,
										AddedOnDateTime,AddedByUserRecID,RetailSaleTmpRecID,PackSize,PrimarySaleRecID)
										SELECT RetailSaleHdRecID,DistributorRecID,InvoiceNo,ProductPacksizeRecID,
												ProductSegmentRecID,ProductRecID,Quantity,NR,Amount,:Datetime,UserRecID,RecID,PackSize,PrimarySaleRecID
											FROM retail_sale_ch_temp 
											WHERE RetailSaleHdRecID=:RetailSaleHdRecID AND UpdatedInChild=0 
											AND Quantity>0 AND NR>0
											AND RetailSaleChildRecID=0 AND IsValid=1 "); //AND InsertInChild=1
$InsertInChildQry->bindValue('RetailSaleHdRecID',$TmpHeaderid);
$InsertInChildQry->bindValue('Datetime',$AddedOnDateTime);
$InsertInChildQry->execute();

/*$totalInsertedRecord =$InsertInChildQry->rowCount();
 
 $data['InsertedCount']	= $totalInsertedRecord;
$arrCus[] 				= $data;
  */
  /*
$UpdateInChildQry = $pdo->prepare("UPDATE retail_sale_ch rsc
										INNER JOIN
										(
											SELECT RecID,RetailSaleHdRecID,DistributorRecID,InvoiceNo,ProductPacksizeRecID,
												ProductSegmentRecID,ProductRecID,Quantity,NR,Amount,UserRecID,PackSize 
												FROM retail_sale_ch_temp 
												WHERE RetailSaleHdRecID=:RetailSaleHdRecID AND UpdatedInChild=0 
												AND Quantity>0 AND NR>0
												AND InsertInChild=0
										) X ON X.RetailSaleHdRecID=rsc.RetailSaleHDRecID
										AND X.RecID=rsc.RetailSaleTmpRecID
										AND X.DistributorRecID=rsc.DistributorRecID
										AND X.ProductPacksizeRecID=rsc.ProductPacksizeRecID
										AND X.ProductRecID=rsc.ProductRecID
										AND X.NR=rsc.NR
										SET rsc.Quantity=X.Quantity,rsc.NR=X.NR,rsc.Amount=X.Amount,rsc.PackSize=X.PackSize,
										rsc.LastEditedByUserRecID=X.UserRecID");
$UpdateInChildQry->bindValue('RetailSaleHdRecID',$TmpHeaderid);
$UpdateInChildQry->execute();

*/
/*$UpdateInTmp = $pdo->prepare("UPDATE retail_sale_ch_temp rst
									INNER JOIN retail_sale_ch rs ON rs.RetailSaleTmpRecID=rst.RecID AND rs.RetailSaleHdRecID=rst.RetailSaleHdRecID
									 SET UpdatedInChild=1,rst.RetailSaleChildRecID=rs.RecID
									WHERE rs.RetailSaleHdRecID=:RetailSaleHdRecID AND UpdatedInChild=0 
									AND rs.Quantity>0 AND rs.NR>0");
$UpdateInTmp->bindValue('RetailSaleHdRecID',$TmpHeaderid);
$UpdateInTmp->execute();*/

	$DeleteRecord = $pdo->prepare("DELETE FROM retail_sale_ch_temp WHERE RetailSaleHdRecID=:RetailSaleHdRecID AND Quantity>0 AND NR>0 AND IsValid=1 ");
	$DeleteRecord->bindValue('RetailSaleHdRecID',$TmpHeaderid);
	$DeleteRecord->execute();
?>

<?php
$html = '';
echo json_encode($html);
//echo (json_encode($arrCus));
?>                                                                                                                                                                               