<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$PSRecID	= $_GET['PSRecID'];
$Checked	= $_GET['Checked'];

$pdo 	= Database::connect();

$data=0;
if($Checked==1)
{
    $InsertRecord	= $pdo->prepare("INSERT INTO primary_sale_del_temp (PrimarySaleRecID,UserRecID) VALUES (:PSRecID,:LoggedInUser)");
    $InsertRecord->bindValue('PSRecID',$PSRecID);
    $InsertRecord->bindValue('LoggedInUser',$LoggedInUser); 
    $InsertRecord->execute();
}
else
{
    $DeleteRecord	= $pdo->prepare("Delete FROM primary_sale_del_temp WHERE PrimarySaleRecID=:PSRecID AND UserRecID=:LoggedInUser");
    $DeleteRecord->bindValue('PSRecID',$PSRecID);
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