<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$RSCRecID	= $_GET['RSCRecID'];
//$Checked	= $_GET['Checked'];

$pdo 	= Database::connect();

$data=0;

 $SelectPriceListDetailsQry = 'SELECT RetailSaleChildRecID FROM retail_sale_del_temp WHERE UserRecID=:LoggedInUser ';
			
$seq = $pdo->prepare($SelectPriceListDetailsQry);
$seq->bindValue('LoggedInUser',$LoggedInUser);
$seq->execute();
foreach($seq as $row)
{
		$RetailSaleChildRecID=$row['RetailSaleChildRecID'];

    $UpdateTmpRecord = $pdo->prepare("UPDATE retail_sale_ch_temp SET Quantity=0, RetailSaleChildRecID=0
									WHERE RetailSaleChildRecID=:RecID");
$UpdateTmpRecord->bindValue('RecID',$RetailSaleChildRecID);
$UpdateTmpRecord->execute();
	
  /*  $DeleteRecord	= $pdo->prepare("Delete FROM primarysale where RecID=:PrimarySaleRecID ");
    $DeleteRecord->bindValue('PrimarySaleRecID',$PrimarySaleRecID);
    $DeleteRecord->execute();*/

    $DeleteRecord = $pdo->prepare("DELETE FROM retail_sale_ch WHERE RecID=:RecID");
$DeleteRecord->bindValue('RecID',$RetailSaleChildRecID);
$DeleteRecord->execute();
    
}
    $DeleteRecord2	= $pdo->prepare("DELETE FROM retail_sale_del_temp where UserRecID=:LoggedInUser");
    $DeleteRecord2->bindValue('LoggedInUser',$LoggedInUser);
    $DeleteRecord2->execute();


echo (json_encode($data));
?>