<?php
/*******************************************************************************************************
 SrNo.	Date			Name		Description
********************************************************************************************************/
include '../../common/global.php';

$TargetAmount			= $_GET['TargetAmount'];
$TargetChildTempRecID	= $_GET['TargetChildTempRecID'];

$TargetHeaderRecID		= $_GET['TargetHeaderRecID'];
$TargetTypeRecID		= $_GET['TargetTypeRecID'];
$CustomerSegmentRecID			= $_GET['CustomerSegmentRecID'];
//$MonthRecID				= $_GET['MonthRecID'];
$SORecID				= $_GET['SORecID'];
$monthnumber			= $_GET['monthnumber'];
$ProductSegmentRecID	= $_GET['ProductSegmentRecID'];

$pdo = Database::connect();
/*
$totalInsertedRecord=0;
$data 	= array();
$arrCus = array();
*/
$data 	= array();
$arrCus = array();
$arrCus[] = $data;

$AddedOnDateTime = date('Y-m-d H:i:s');


							
$UpdateInTmp = $pdo->prepare("UPDATE target_child_temp tct
									INNER JOIN target_child tc ON tct.TargetChildRecID=tc.RecID
									 SET tct.Month".$monthnumber."TargetAmount=:TargetAmount 
									 WHERE tct.RecID=:TargetChildTempRecID AND tct.SORecID=:SORecID ");
$UpdateInTmp->bindValue('TargetAmount',$TargetAmount);
$UpdateInTmp->bindValue('TargetChildTempRecID',$TargetChildTempRecID);
$UpdateInTmp->bindValue('SORecID',$SORecID);
$UpdateInTmp->execute();


/*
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
	$data['TotalAmount']				= number_format($row['TotalAmount'],2);
	$TotalAmount=number_format($row['TotalAmount'],2); 
	$arrCus[] = $data;
}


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

/*
$CheckSumOfTargetAmount = $pdo->prepare("SELECT (tct.Month1TargetAmount+tct.Month2TargetAmount+tct.Month3TargetAmount+tct.Month4TargetAmount+tct.Month5TargetAmounttct.Month6TargetAmount+
tct.Month7TargetAmount+tct.Month8TargetAmount+tct.Month9TargetAmount+tct.Month10TargetAmount+tct.Month11TargetAmount+tct.Month12TargetAmount) as TotalMXPAmount FROM target_child_temp tct
									INNER JOIN target_child tc ON tct.TargetChildRecID=tc.RecID
									 WHERE tct.TargetHeaderRecID=:TargetHeaderRecID AND  tct.TargetTypeRecID=:TargetTypeRecID AND tct.CustomerSegmentRecID=:CustomerSegmentRecID 
									  AND tct.ProductSegmentRecID!=14 AND tct.SORecID=:SORecID ");
$CheckSumOfTargetAmount->bindValue('TargetHeaderRecID',$TargetHeaderRecID);
$CheckSumOfTargetAmount->bindValue('TargetTypeRecID',$TargetTypeRecID);
$CheckSumOfTargetAmount->bindValue('CustomerRecID',$CustomerRecID);
$CheckSumOfTargetAmount->bindValue('MonthRecID',$MonthRecID);
$CheckSumOfTargetAmount->bindValue('SORecID',$SORecID);
$CheckSumOfTargetAmount->execute();
$CheckSumOfTargetAmountDS	= $CheckSumOfTargetAmount->fetchAll();
foreach($CheckSumOfTargetAmountDS as $row)
{
	//$TotalAmount=$row['TotalAmount']; 
	$data['TotalMXPAmount']				= $row['TotalMXPAmount'];
	$TotalMXPAmount						= $row['TotalMXPAmount'];
	$arrCus[] = $data;
}

$CheckSumOfTargetAmount = $pdo->prepare("SELECT SUM(tct.TargetAmount) as TotalSDAmount FROM target_child_temp tct
									INNER JOIN target_child tc ON tct.TargetChildRecID=tc.RecID
									 WHERE tct.TargetHeaderRecID=:TargetHeaderRecID AND  tct.TargetTypeRecID=:TargetTypeRecID AND tct.CustomerRecID=:CustomerRecID 
									 AND tct.MonthRecID=:MonthRecID AND tct.ProductSegmentRecID=14 AND tct.SORecID=:SORecID ");
$CheckSumOfTargetAmount->bindValue('TargetHeaderRecID',$TargetHeaderRecID);
$CheckSumOfTargetAmount->bindValue('TargetTypeRecID',$TargetTypeRecID);
$CheckSumOfTargetAmount->bindValue('CustomerRecID',$CustomerRecID);
$CheckSumOfTargetAmount->bindValue('MonthRecID',$MonthRecID);
$CheckSumOfTargetAmount->bindValue('SORecID',$SORecID);
$CheckSumOfTargetAmount->execute();
$CheckSumOfTargetAmountDS	= $CheckSumOfTargetAmount->fetchAll();
foreach($CheckSumOfTargetAmountDS as $row)
{
	//$TotalAmount=$row['TotalAmount']; 
	$data['TotalSDAmount']				= $row['TotalSDAmount'];
	$TotalSDAmount						= $row['TotalSDAmount'];
	
	
	

	$arrCus[] = $data;
}
$data['ReagentGrandTotal']=$TotalMXPAmount+$TotalSDAmount;
$GrandTotal=$TotalMXPAmount+$TotalSDAmount;

$arrCus[] = $data;
	
$UpdateTargetTotalTxt =	"UPDATE target_child_total_temp tct
									INNER JOIN target_child_total tc ON tct.TargetTotalChildRecID=tc.RecID ";
if($TargetTypeRecID==1)
{
$UpdateTargetTotalTxt.=" SET tct.MachineTotal=:TotalAmount ";
}
else
{
$UpdateTargetTotalTxt.=" SET tct.MXPTotal=:TotalMXPAmount,tct.SDTotal=:TotalSDAmount,tct.GrandTotal=:GrandTotal ";
}

$UpdateTargetTotalTxt.="WHERE tct.TargetHeaderRecID=:TargetHeaderRecID AND  tct.TargetTypeRecID=:TargetTypeRecID AND tct.CustomerRecID=:CustomerRecID 
						 AND tct.MonthRecID=:MonthRecID AND tct.SORecID=:SORecID ";
$UpdateTargetTotal = $pdo->prepare($UpdateTargetTotalTxt);
if($TargetTypeRecID==1)
{
	$UpdateTargetTotal->bindValue('TotalAmount',$TotalAmount);
}
else
{
	$UpdateTargetTotal->bindValue('TotalMXPAmount',$TotalMXPAmount);
	$UpdateTargetTotal->bindValue('TotalSDAmount',$TotalSDAmount);
	$UpdateTargetTotal->bindValue('GrandTotal',$GrandTotal);
}
$UpdateTargetTotal->bindValue('TargetHeaderRecID',$TargetHeaderRecID);
$UpdateTargetTotal->bindValue('TargetTypeRecID',$TargetTypeRecID);
$UpdateTargetTotal->bindValue('CustomerRecID',$CustomerRecID);
$UpdateTargetTotal->bindValue('MonthRecID',$MonthRecID);
$UpdateTargetTotal->bindValue('SORecID',$SORecID);
$UpdateTargetTotal->execute();	
*/
?>

<?php
$html = '';
echo json_encode($arrCus);
//echo (json_encode($arrCus));
?>                                                                                                                                                                               