<?php
/*******************************************************************************************************
 SrNo.	Date			Name		Description
********************************************************************************************************/
include '../../common/global.php';

$TargetAmount			= $_GET['TargetAmount'];
$TargetChildTempRecID	= $_GET['TargetChildTempRecID'];

$TargetHeaderRecID		= $_GET['TargetHeaderRecID'];
$TargetTypeRecID		= $_GET['TargetTypeRecID'];
$CustomerSegmentRecID	= $_GET['CustomerSegmentRecID'];
$ProductSegmentRecID	= $_GET['ProductSegmentRecID'];
$SORecID				= $_GET['SORecID'];
$monthnumber			= $_GET['monthnumber'];

$pdo = Database::connect();
/*
$totalInsertedRecord=0;
*/
$data 	= array();
$arrCus = array();
$arrCus[] = $data;

$AddedOnDateTime = date('Y-m-d H:i:s');

/*
$CheckSumOfTargetAmount = $pdo->prepare("SELECT SUM(tct.TargetAmount) as TotalAmount FROM target_child_temp tct
									INNER JOIN target_child tc ON tct.TargetChildRecID=tc.RecID
									 WHERE tct.TargetHeaderRecID=:TargetHeaderRecID AND tct.TargetTypeRecID=:TargetTypeRecID AND tct.CustomerRecID=:CustomerRecID 
									 AND tct.MonthRecID=:MonthRecID AND tct.SORecID=:SORecID ");
$CheckSumOfTargetAmount->bindValue('TargetHeaderRecID',$TargetHeaderRecID);
$CheckSumOfTargetAmount->bindValue('TargetTypeRecID',$TargetTypeRecID);
$CheckSumOfTargetAmount->bindValue('CustomerRecID',$CustomerRecID);
$CheckSumOfTargetAmount->bindValue('MonthRecID',$MonthRecID);
$CheckSumOfTargetAmount->bindValue('SORecID',$SORecID);
$CheckSumOfTargetAmount->execute();
$CheckSumOfTargetAmountDS	= $CheckSumOfTargetAmount->fetchAll();
foreach($CheckSumOfTargetAmountDS as $row)
{
	$TotalAmount=$row['TotalAmount']; 
}
*/

							
$UpdateInTmpTxt="UPDATE target_child_temp tct
									INNER JOIN target_child tc ON tct.TargetChildRecID=tc.RecID ";
if($TargetTypeRecID==1)
{
	$UpdateInTmpTxt.="	 SET tct.Month".$monthnumber."TargetAmount=:TargetAmount*tc.TargetRate,tct.Month".$monthnumber."Quantity=:TargetAmount ";
}
else
{
	$UpdateInTmpTxt.="	 SET tct.Month".$monthnumber."TargetAmount=:TargetAmount ";
}
$UpdateInTmpTxt.="	 WHERE tct.RecID=:TargetChildTempRecID AND tct.SORecID=:SORecID ";
$UpdateInTmp = $pdo->prepare($UpdateInTmpTxt);
$UpdateInTmp->bindValue('TargetAmount',$TargetAmount);
$UpdateInTmp->bindValue('TargetChildTempRecID',$TargetChildTempRecID);
$UpdateInTmp->bindValue('SORecID',$SORecID);
$UpdateInTmp->execute();

/*
$UpdateInTmp = $pdo->prepare("UPDATE target_summary_child_temp tct
									INNER JOIN target_summary_child tc ON tct.TargetChildTotalRecID=tc.RecID
									 SET tct.TargetAmount=:TargetAmount 
									 WHERE tct.RecID=:TargetHeaderRecID AND tct.TargetTypeRecID=:TargetTypeRecID AND tct.MonthRecID=:MonthRecID AND tct.SORecID=:SORecID");
$UpdateInTmp->bindValue('TargetAmount',$TargetAmount);
$UpdateInTmp->bindValue('TargetHeaderRecID',$TargetHeaderRecID);
$UpdateInTmp->bindValue('TargetTypeRecID',$TargetTypeRecID);
$UpdateInTmp->bindValue('MonthRecID',$MonthRecID);
$UpdateInTmp->bindValue('SORecID',$SORecID);
$UpdateInTmp->execute();
*/



$CheckSumOfTargetAmount = $pdo->prepare("SELECT (tct.Month1TargetAmount+tct.Month2TargetAmount+tct.Month3TargetAmount+tct.Month4TargetAmount+tct.Month5TargetAmount+tct.Month6TargetAmount
+tct.Month7TargetAmount+tct.Month8TargetAmount+tct.Month9TargetAmount+tct.Month10TargetAmount+tct.Month11TargetAmount+tct.Month12TargetAmount) as TotalAmount FROM target_child_temp tct
									INNER JOIN target_child tc ON tct.TargetChildRecID=tc.RecID
									 WHERE tct.TargetHeaderRecID=:TargetHeaderRecID AND tct.TargetTypeRecID=:TargetTypeRecID 
									 AND tct.CustomerSegmentRecID=:CustomerSegmentRecID AND tct.ProductSegmentRecID=:ProductSegmentRecID 
									 AND tct.SORecID=:SORecID ");
$CheckSumOfTargetAmount->bindValue('TargetHeaderRecID',$TargetHeaderRecID);
$CheckSumOfTargetAmount->bindValue('TargetTypeRecID',$TargetTypeRecID);
$CheckSumOfTargetAmount->bindValue('CustomerSegmentRecID',$CustomerSegmentRecID);
$CheckSumOfTargetAmount->bindValue('ProductSegmentRecID',$ProductSegmentRecID);
$CheckSumOfTargetAmount->bindValue('SORecID',$SORecID);
$CheckSumOfTargetAmount->execute();
$CheckSumOfTargetAmountDS	= $CheckSumOfTargetAmount->fetchAll();
foreach($CheckSumOfTargetAmountDS as $row)
{
	//$data['TotalAmount']				= number_format($row['TotalAmount'],2);
	$TotalAmount=number_format($row['TotalAmount'],2); 
	//$arrCus[] = $data;
}



//other customer segment sub total
/*
$CheckSumOfOtherCustomerSegAmount = $pdo->prepare("SELECT (tct.Month1TargetAmount+tct.Month2TargetAmount+tct.Month3TargetAmount+tct.Month4TargetAmount+tct.Month5TargetAmount+tct.Month6TargetAmount
+tct.Month7TargetAmount+tct.Month8TargetAmount+tct.Month9TargetAmount+tct.Month10TargetAmount+tct.Month11TargetAmount+tct.Month12TargetAmount) as OtherCustomerSegmentTotalAmount FROM target_child tct
									 WHERE tct.TargetHeaderRecID=:TargetHeaderRecID AND tct.TargetTypeRecID=:TargetTypeRecID 
									 AND tct.CustomerSegmentRecID!=:CustomerSegmentRecID AND tct.CustomerSegmentRecID!=4 AND tct.ProductSegmentRecID=:ProductSegmentRecID 
									 AND tct.SORecID=:SORecID ");
$CheckSumOfOtherCustomerSegAmount->bindValue('TargetHeaderRecID',$TargetHeaderRecID);
$CheckSumOfOtherCustomerSegAmount->bindValue('TargetTypeRecID',$TargetTypeRecID);
$CheckSumOfOtherCustomerSegAmount->bindValue('CustomerSegmentRecID',$CustomerSegmentRecID);
$CheckSumOfOtherCustomerSegAmount->bindValue('ProductSegmentRecID',$ProductSegmentRecID);
$CheckSumOfOtherCustomerSegAmount->bindValue('SORecID',$SORecID);
$CheckSumOfOtherCustomerSegAmount->execute();
$CheckSumOfOtherCustomerSegAmountDS	= $CheckSumOfOtherCustomerSegAmount->fetchAll();
foreach($CheckSumOfOtherCustomerSegAmountDS as $otherrow)
{
	$data['OtherCustomerSegmentTotalAmount']				= number_format($otherrow['OtherCustomerSegmentTotalAmount'],2);
	$OtherCustomerSegmentTotalAmount=$otherrow['OtherCustomerSegmentTotalAmount']; 
	$arrCus[] = $data;
}
$GrandTotal=number_format($TotalAmount+$OtherCustomerSegmentTotalAmount,2);
$data['GrandTotal']=$GrandTotal;
$arrCus[] = $data;
*/

$CheckTargetAmountTxt ="SELECT tct.Month".$monthnumber."TargetAmount as SegmentTotalAmount FROM target_child_temp tct
									 WHERE tct.RecID=:TargetChildTempRecID ";
$CheckTargetAmount = $pdo->prepare($CheckTargetAmountTxt);

$CheckTargetAmount->bindValue('TargetChildTempRecID',$TargetChildTempRecID);
$CheckTargetAmount->execute();
$CheckTargetAmountDS	= $CheckTargetAmount->fetchAll();
foreach($CheckTargetAmountDS as $roxw)
{
	$data['SegmentTotalAmount']				= $roxw['SegmentTotalAmount'];
	//$TotalAmount=$row['TotalAmount']; 
	$arrCus[] = $data;
}


	
$UpdateTargetTotalTxt =	"UPDATE target_child_total_temp tct
									INNER JOIN target_child_total tc ON tct.TargetTotalChildRecID=tc.RecID ";
if($TargetTypeRecID==1)
{
$UpdateTargetTotalTxt.=" SET tct.MachineTotal=:TotalAmount ";
}
else
{
$UpdateTargetTotalTxt.=" SET tct.MXPTotal=:TotalAmount ";
}

$UpdateTargetTotalTxt.="WHERE tct.TargetHeaderRecID=:TargetHeaderRecID AND  tct.TargetTypeRecID=:TargetTypeRecID AND tct.CustomerSegmentRecID=:CustomerSegmentRecID 
						 AND tct.SORecID=:SORecID AND tct.ProductSegmentRecID=:ProductSegmentRecID ";
$UpdateTargetTotal = $pdo->prepare($UpdateTargetTotalTxt);
$UpdateTargetTotal->bindValue('TotalAmount',$TotalAmount);
$UpdateTargetTotal->bindValue('TargetHeaderRecID',$TargetHeaderRecID);
$UpdateTargetTotal->bindValue('TargetTypeRecID',$TargetTypeRecID);
$UpdateTargetTotal->bindValue('CustomerSegmentRecID',$CustomerSegmentRecID);
$UpdateTargetTotal->bindValue('ProductSegmentRecID',$ProductSegmentRecID);
$UpdateTargetTotal->bindValue('SORecID',$SORecID);
$UpdateTargetTotal->execute();	

?>

<?php
$html = '';
echo json_encode($arrCus);
//echo (json_encode($arrCus));
?>                                                                                                                                                                               