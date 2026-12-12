<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$PSRecID	= $_GET['PSRecID'];
//$Checked	= $_GET['Checked'];

$pdo 	= Database::connect();

$data=0;

 $SelectPriceListDetailsQry = 'SELECT PrimarySaleRecID FROM primary_sale_del_temp WHERE UserRecID=:LoggedInUser ';
			
$seq = $pdo->prepare($SelectPriceListDetailsQry);
$seq->bindValue('LoggedInUser',$LoggedInUser);
$seq->execute();
foreach($seq as $row)
{
		$PrimarySaleRecID=$row['PrimarySaleRecID'];

	
    $DeleteRecord	= $pdo->prepare("Delete FROM primarysale where RecID=:PrimarySaleRecID ");
    $DeleteRecord->bindValue('PrimarySaleRecID',$PrimarySaleRecID);
    $DeleteRecord->execute();

}
    $DeleteRecord2	= $pdo->prepare("DELETE FROM primary_sale_del_temp where UserRecID=:LoggedInUser");
    $DeleteRecord2->bindValue('LoggedInUser',$LoggedInUser);
    $DeleteRecord2->execute();

/*$SelectRT = $pdo->prepare("SELECT COUNT(*) AS PrimaryCount FROM primarysale 
								WHERE RecID=:key ");

$SelectRT->bindValue('key',$key);
$SelectRT->execute();
$SelectRTDS	= $SelectRT->fetchAll();		
foreach($SelectRTDS as $row)
 {  
 	$PrimaryCount 			= $row['PrimaryCount'];
	$data=$PrimaryCount;
}
*/
echo (json_encode($data));
?>