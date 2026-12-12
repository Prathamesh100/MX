<?php
/*******************************************************************************************************
 SrNo.	Date			Name		Description
********************************************************************************************************/
include '../../common/global.php';

$ModalCustomerRecID			= $_POST['ModalCustomerRecID'];
$StateRecID					= $_POST['StateRecID'];
$DistrictRecID				= $_POST['DistrictRecID'];
$CustomerSegmentRecID		= $_POST['CustomerSegmentRecID'];
$CustomerSubSegmentRecID	= $_POST['CustomerSubSegmentRecID'];

$pdo = Database::connect();
$UpdateInTmp = $pdo->prepare("UPDATE target_child tc
									INNER JOIN target_child_temp tct ON tct.TargetChildRecID=tc.RecID
									 SET tc.TargetAmount=tct.TargetAmount ");

$UpdateInTmp->execute();


$UpdateInTotalTmp = $pdo->prepare("UPDATE target_child_total tc
									INNER JOIN target_child_total_temp tct ON tct.TargetTotalChildRecID=tc.RecID
									 SET tc.MachineTotal=tct.MachineTotal ");

$UpdateInTotalTmp->execute();



$UpdateInCustomer = $pdo->prepare("UPDATE customer
							 	SET CustomerSegmentRecID=:CustomerSegmentRecID,CustomerSubSegmentRecID=:CustomerSubSegmentRecID,
								StateRecID=:StateRecID,DistrictRecID=:DistrictRecID 
							 	WHERE RecID=:ModalCustomerRecID ");
$UpdateInCustomer->bindValue('StateRecID',$StateRecID);
$UpdateInCustomer->bindValue('CustomerSegmentRecID',$CustomerSegmentRecID);
$UpdateInCustomer->bindValue('CustomerSubSegmentRecID',$CustomerSubSegmentRecID);
$UpdateInCustomer->bindValue('DistrictRecID',$DistrictRecID);
$UpdateInCustomer->bindValue('ModalCustomerRecID',$ModalCustomerRecID);
$UpdateInCustomer->execute();



	
?>

<?php
$html = '';
echo json_encode($html);
//echo (json_encode($arrCus));
?>                                                                                                                                                                               