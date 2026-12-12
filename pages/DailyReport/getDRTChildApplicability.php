<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description
**************************************************************************************************************************************************/
include '../../common/global.php';

$drtypeid = $_GET['drtypeid'];

$pdo 	= Database::connect();
$data 	= array();

$sql=$pdo->prepare("SELECT ChildApplicable FROM dr_type WHERE RecID=:drtypeid");
$sql->bindValue('drtypeid',$drtypeid); 
$sql->execute();

$Result=$sql->fetch();
$ChildApplicable = $Result['ChildApplicable'];
if($ChildApplicable==null)
{
    $ChildApplicable = 0;
}
$data['ChildApplicable']= $ChildApplicable;
echo (json_encode($data));
?>