<?php 
//require '../../common/database.php';
include '../../common/global.php';

ini_set('memory_limit','-1');
ini_set('max_execution_time', '-1');
set_time_limit(300);

//include_once("../../PHP_XLSXWriter-master/xlsxwriter.class.php");

//require '../../function/commonFunction.php';
//Region Territory Headquarter CompanyName ProductName EmployeeName CustomerName

$CalYear		= $_GET['CalYear'];
$Region 		= $_GET['Region'];
$Territory 		= $_GET['Territory'];
$Headquarter	= $_GET['Headquarter'];
$MonthFrom		= $_GET['MonthFrom'];
$MonthTo		= $_GET['MonthTo'];
$Distributor	= $_GET['Distributor'];
$InvoiceNo		= $_GET['InvoiceNo'];
$ProductSegment	= $_GET['ProductSegment'];
$Product		= $_GET['Product'];
$DateRange				= $_GET['DateRange'];
$PONumber				= $_GET['PONumber'];
//$SORecID             = $_GET['SO'];
$CompanyRecID        = $_GET['Company'];
//$LoggedInUser	= $_GET['LoggedInUser'];
/*
echo 'Region '.$Region;
echo 'Territory '.$Territory;
echo 'HQ '.$Headquarter;
echo 'From Month '.$MonthFrom;
echo 'TO Month '.$MonthTo;
echo 'Distributor '.$Distributor;
echo 'Invoice NO '.$InvoiceNo;
echo 'PS '.$ProductSegment;
echo 'P '.$Product;
exit;
*/
$current_date3         = date('Y-m-d');

$pdo = Database::connect();
$RegionNameFetch = '';
$TerritoryNameFetch = '';
$HQNameFetch = '';
$FinYear	='';

if($DateRange!='')
{
	$TestDateRangeArr		= explode('-',$DateRange);
	
	$TestDateRangeArr[0]	= str_replace('/','-',$TestDateRangeArr[0]);
	$TestDateRangeArr[1]	= str_replace('/','-',$TestDateRangeArr[1]);
	
	$FromDate				= date('Y-m-d',strtotime($TestDateRangeArr[0])); 
	$ToDate					= date('Y-m-d',strtotime($TestDateRangeArr[1]));
}




$filename='POData_'.$current_date3;



$finalfilename=$filename.'.csv';
// set headers to force download on csv format
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="'.$finalfilename.'"');

//File Download

$output='Price List,Remark,Discount Percentage,Company,End Use,Rate Type,Customer,Address,Product Segment,P.O. No.,PO Trs. Date,Employee Name,Distributor Code, Distributor Name,Old Product Code,New Product Code,Product Name,HSN/SAC,Maximum Allowed %,Quantity,Unit1,Rate,MRP,Amount,Terms Amount,CGST,SGST,IGST,Amount,Add. Description,UDF';
$output.="\n";

$UserRoleRecIDQueryTxt="SELECT ur.RecID,e.TerritoryRecID
							FROM user_role ur 
							LEFT JOIN employee e ON e.UserRoleRecID=ur.RecID
							LEFT JOIN user u ON u.EmployeeRecID=e.RecID ";

$UserRoleRecIDQueryTxt.=" WHERE u.RecID='$LoggedInUser' ";
$UserRoleRecIDQuery = $pdo->prepare($UserRoleRecIDQueryTxt);
$UserRoleRecIDQuery->execute();
$x = $UserRoleRecIDQuery->fetchAll();
foreach ($x as $userrole) {
$UserRoleRecID = $userrole['RecID'];
$TerritoryRecID   = $userrole['TerritoryRecID'];
}

$UploadDataQueryTxt="SELECT poc.RecID,r.RegionName,rt.TerritoryName,rth.RegionTerritoryHQName,d.DistributorName,c.CustomerName,
							p.ProductName,poh.OrderRefNo,poc.Quantity,poc.ListPrice,poc.Amount,poc.DiscountPercentage,ps.PackSize,poc.DiscountAmount,
							poc.GSTPercentage,poc.RateInclusiveGST,poc.Rate,poc.GSTAmount,poc.Remark,ppc.ProductCode,ppc.AliasProductCode,prh.PriceListName,
							poh.Remark as HeaderRemark,poh.TrsDate as POTrsDate,co.CompanyName,e.EmployeeName,d.DistributorCode,prods.ProductSegment,eu.EndUse,rat.RateType
							FROM purchaseorderchild poc 
							LEFT JOIN purchaseorderheader poh ON poc.POHeaderRecID=poh.RecID
							LEFT JOIN company_unit co ON co.RecID=poh.CompanyRecID
							LEFT JOIN region r ON r.RecID=poh.RegionRecID
							LEFT JOIN region_territory rt ON rt.RecID=poh.TerritoryRecID 
							LEFT JOIN region_territory_hq rth ON rth.RecID=poh.HQRecID
							LEFT JOIN distributor d ON d.RecID=poh.DistributorRecID
							LEFT JOIN customer c ON c.RecID=poh.CustomerRecID
							LEFT JOIN product p ON p.RecID=poc.ProductRecID 
							LEFT JOIN product_packsize_ch ppc ON ppc.ProductRecID=p.RecID 
							LEFT JOIN pack_size ps ON ps.RecID=ppc.PackSizeRecID
                            LEFT JOIN productsegment prods ON prods.RecID=p.ProductSegmentRecID
							LEFT JOIN price_list_header prh ON prh.RecID=poc.PriceListRecID
                            LEFT JOIN end_use eu ON eu.RecID=poc.EndUseRecID
                            LEFT JOIN rate_type rat ON rat.RecID=poc.RateTypeRecID 
                            LEFT JOIN employee e ON e.RecID=poh.EmployeeRecID ";

	$UploadDataQueryTxt.=" WHERE  poh.TrsDate BETWEEN '$FromDate' AND '$ToDate' ";
	
	if($UserRoleRecID!=5)
	{
		$UploadDataQueryTxt.=" AND poh.TerritoryRecID='$TerritoryRecID' ";
	}

	
	
if($PONumber!='')
{
	//$UploadDataQueryTxt.=" AND  CONCAT_WS(poh.TrsYearRef,'/',poh.TrsNo)=:PONumber";
	$UploadDataQueryTxt.=" AND  poh.OrderRefNo=:PONumber ";
}
if($Distributor!='')
{
	$UploadDataQueryTxt.=" AND  poh.DistributorRecID=:Distributor ";
}
if($CompanyRecID!='')
{
	$UploadDataQueryTxt.=" AND  poh.CompanyRecID=:CompanyRecID ";
}
/*if($SORecID!='')
{
	$UploadDataQueryTxt.=" AND  poh.EmployeeRecID=:SORecID ";
}*/

$UploadDataQueryTxt.=" AND poh.Post=1 ";	

$UploadDataQueryTxt.=" ORDER BY poh.RecID";
//echo $UploadDataQueryTxt; exit;
$seq = $pdo->prepare($UploadDataQueryTxt);

if($PONumber!='')
{
	$seq->bindValue('PONumber',$PONumber);
}

if($Distributor!='')
{
	$seq->bindValue('Distributor',$Distributor);
}
if($CompanyRecID!='')
{
	$seq->bindValue('CompanyRecID',$CompanyRecID);
}
/*
if($SORecID!='')
{
	$seq->bindValue('SORecID',$SORecID);
}*/

$seq->execute();
$list = $seq->fetchAll();
foreach ($list as $rs) {
	// add new row
	$Amount =$rs['Rate']*$rs['Quantity'];
  //  $Distributor = $rs['DistributorCode'].' - '.$rs['DistributorName'];
    $output .= $rs['PriceListName'].',"'.$rs['HeaderRemark'].'",'.$rs['DiscountPercentage'].','.$rs['CompanyName'].','.$rs['EndUse'].','.$rs['RateType'].','.$rs['CustomerName'].',"'.$rs['RegionTerritoryHQName'].'-'.$rs['TerritoryName'].'-'.$rs['RegionName'].'","'.$rs['ProductSegment'].'",'.$rs['OrderRefNo'].','.$rs['POTrsDate'].',"'.$rs['EmployeeName'].'","'.$rs['DistributorCode'].'","'.$rs['DistributorName'].'","'.$rs['AliasProductCode'].'","'.$rs['ProductCode'].'","'.$rs['ProductName'].'",,,'.$rs['Quantity'].',,'.$rs['Rate'].',,'.$Amount.',".",,,,,"'.$rs['Remark'].'",,'."\n";
}

// export the output
echo $output;
exit;


?>