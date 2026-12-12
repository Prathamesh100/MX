<?php
/*******************************************************************************************************
 SrNo.	Date			Name		Description
********************************************************************************************************/
include '../../common/global.php';

$TargetTypeRecID		= $_POST['TargetTypeRecID'];

$pdo = Database::connect();
$UpdateInTmp = $pdo->prepare("UPDATE target_child tc
									INNER JOIN target_child_temp tct ON tct.TargetChildRecID=tc.RecID
									 SET tc.Month1TargetAmount=tct.Month1TargetAmount,tc.Month1Quantity=tct.Month1Quantity,
									 	 tc.Month2TargetAmount=tct.Month2TargetAmount,tc.Month2Quantity=tct.Month2Quantity,
										 tc.Month3TargetAmount=tct.Month3TargetAmount,tc.Month3Quantity=tct.Month3Quantity,
										 tc.Month4TargetAmount=tct.Month4TargetAmount,tc.Month4Quantity=tct.Month4Quantity,
										 tc.Month5TargetAmount=tct.Month5TargetAmount,tc.Month5Quantity=tct.Month5Quantity,
										 tc.Month6TargetAmount=tct.Month6TargetAmount,tc.Month6Quantity=tct.Month6Quantity,
										 tc.Month7TargetAmount=tct.Month7TargetAmount,tc.Month7Quantity=tct.Month7Quantity,
										 tc.Month8TargetAmount=tct.Month8TargetAmount,tc.Month8Quantity=tct.Month8Quantity,
										 tc.Month9TargetAmount=tct.Month9TargetAmount,tc.Month9Quantity=tct.Month9Quantity,
										 tc.Month10TargetAmount=tct.Month10TargetAmount,tc.Month10Quantity=tct.Month10Quantity,
										 tc.Month11TargetAmount=tct.Month11TargetAmount,tc.Month11Quantity=tct.Month11Quantity,
										 tc.Month12TargetAmount=tct.Month12TargetAmount,tc.Month12Quantity=tct.Month12Quantity ");

$UpdateInTmp->execute();


$UpdateInTotalTmpTxt ="UPDATE target_child_total tc
									INNER JOIN target_child_total_temp tct ON tct.TargetTotalChildRecID=tc.RecID ";
if($TargetTypeRecID==1)
{
$UpdateInTotalTmpTxt.=" SET tc.MachineTotal=tct.MachineTotal ";
}
else
{
$UpdateInTotalTmpTxt.=" SET tc.MXPTotal=tct.MXPTotal,tc.SDTotal=tct.SDTotal,tc.GrandTotal=tct.GrandTotal ";
}
$UpdateInTotalTmp = $pdo->prepare($UpdateInTotalTmpTxt);
$UpdateInTotalTmp->execute();



	
?>

<?php
$html = '';
echo json_encode($html);
//echo (json_encode($arrCus));
?>                                                                                                                                                                               