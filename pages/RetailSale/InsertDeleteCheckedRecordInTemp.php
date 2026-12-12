<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$RSCRecID	= $_GET['RSCRecID'];
$Checked	= $_GET['Checked'];

$pdo 	= Database::connect();

$data=0;
if($Checked==1)
{
    $InsertRecord	= $pdo->prepare("INSERT INTO retail_sale_del_temp (RetailSaleChildRecID,UserRecID) VALUES (:RSCRecID,:LoggedInUser)");
    $InsertRecord->bindValue('RSCRecID',$RSCRecID);
    $InsertRecord->bindValue('LoggedInUser',$LoggedInUser); 
    $InsertRecord->execute();
}
else
{
    $DeleteRecord	= $pdo->prepare("Delete FROM retail_sale_del_temp WHERE RetailSaleChildRecID=:RSCRecID AND UserRecID=:LoggedInUser");
    $DeleteRecord->bindValue('RSCRecID',$RSCRecID);
    $DeleteRecord->bindValue('LoggedInUser',$LoggedInUser);
    $DeleteRecord->execute();
}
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