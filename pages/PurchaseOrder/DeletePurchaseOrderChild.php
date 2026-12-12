<?php
/*******************************************************************************************************
 SrNo.	Date			Name		Description
********************************************************************************************************/
include '../../common/global.php';

$mainchildid	= $_GET['mainchildid'];

$pdo = Database::connect();


$DeleteRecord = $pdo->prepare("DELETE FROM purchaseorderchild WHERE RecID=:RecID");
$DeleteRecord->bindValue('RecID',$mainchildid);
$DeleteRecord->execute();



?>

<?php
$html = '';
echo json_encode($html);
?>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           