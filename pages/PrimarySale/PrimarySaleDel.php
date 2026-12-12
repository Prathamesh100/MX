<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$key	= $_GET['RecID'];

$pdo 	= Database::connect();

$data=0;
$DeleteRecord	= $pdo->prepare("DELETE FROM primarysale WHERE RecID=:key");
						$DeleteRecord->bindValue('key',$key);
						$DeleteRecord->execute();
						
$SelectRT = $pdo->prepare("SELECT COUNT(*) AS PrimaryCount FROM primarysale 
								WHERE RecID=:key ");

$SelectRT->bindValue('key',$key);
$SelectRT->execute();
$SelectRTDS	= $SelectRT->fetchAll();		
foreach($SelectRTDS as $row)
 {  
 	$PrimaryCount 			= $row['PrimaryCount'];
	$data=$PrimaryCount;
}

echo (json_encode($data));
?>