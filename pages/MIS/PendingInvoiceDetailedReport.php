<?php 
//require '../../common/database.php';
include '../../common/global.php';

ini_set('memory_limit','-1');
ini_set('max_execution_time', '-1');
set_time_limit(300);

//include_once("../../PHP_XLSXWriter-master/xlsxwriter.class.php");

//require '../../function/commonFunction.php';
//Region Territory Headquarter CompanyName ProductName EmployeeName CustomerName

//$CalYear		= $_GET['CalYear'];
$Region 		= $_GET['Region'];
$Territory 		= $_GET['Territory'];
$Headquarter	= $_GET['Headquarter'];
//$MonthFrom		= $_GET['MonthFrom'];
//$MonthTo		= $_GET['MonthTo'];
$Distributor	= $_GET['Distributor'];
$InvoiceNo		= $_GET['InvoiceNo'];
$ProductSegment	= $_GET['ProductSegment'];
$Product		= $_GET['Product'];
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
//$current_date3         = "$date-$month-$year";

$pdo = Database::connect();
$RegionNameFetch = '';
$TerritoryNameFetch = '';
$HQNameFetch = '';
$FinYear	='';



$sqlLx = $pdo->prepare('SELECT e.DesignationRecID FROM employee e
                        LEFT JOIN user u ON u.EmployeeRecID=e.RecID WHERE u.RecID=:LoggedInUser');
	$sqlLx->bindValue('LoggedInUser',$LoggedInUser);
	$sqlLx->execute();
	
	$Result=$sqlLx->fetchAll();
	foreach ($Result as $row)
	{
	$DesignationRecIDFetch=$row['DesignationRecID'];
	}
	
/*
$sqlL3 = $pdo->prepare('SELECT RecID,FinYear FROM fin_year WHERE RecID=:FinYear');
	$sqlL3->bindValue('FinYear',$CalYear);
	$sqlL3->execute();
	
	$Result=$sqlL3->fetchAll();
	foreach ($Result as $row)
	{
	$FinYear=$row['FinYear'];
	}

if($MonthFrom!='-1')
{
	$sqlL6 = $pdo->prepare('SELECT RecID,MonthName FROM fin_year_month WHERE FinYearRecID=:CalYear AND RecID=:Month');
	$sqlL6->bindValue('CalYear',$CalYear);
	$sqlL6->bindValue('Month',$MonthFrom);
	$sqlL6->execute();
	
	$Result=$sqlL6->fetchAll();
	foreach ($Result as $row)
	{
	$MonthFromNameFetch=$row['MonthName'];
	}
}

if($MonthTo!='-1')
{
	$sqlL6 = $pdo->prepare('SELECT RecID,MonthName FROM fin_year_month WHERE FinYearRecID=:CalYear AND RecID=:Month');
	$sqlL6->bindValue('CalYear',$CalYear);
	$sqlL6->bindValue('Month',$MonthTo);
	$sqlL6->execute();
	
	$Result=$sqlL6->fetchAll();
	foreach ($Result as $row)
	{
	$MonthToNameFetch=$row['MonthName'];
	}
}
*/

if($Region!='-1')
{
	$sqlL7 = $pdo->prepare('SELECT RecID,RegionName FROM region WHERE RecID=:Region');
	$sqlL7->bindValue('Region',$Region);
	$sqlL7->execute();
	
	$Result=$sqlL7->fetchAll();
	foreach ($Result as $row)
	{
	$RegionNameFetch=$row['RegionName'];
	}
}

if($Territory!='-1')
{
	$sqlL4 = $pdo->prepare('SELECT RecID,TerritoryName FROM region_territory WHERE RecID=:Territory AND RegionRecID=:Region');
	$sqlL4->bindValue('Territory',$Territory);
	$sqlL4->bindValue('Region',$Region);
	$sqlL4->execute();
	
	$Result=$sqlL4->fetchAll();
	foreach ($Result as $row)
	{
	$TerritoryNameFetch=$row['TerritoryName'];
	}
}

if($Headquarter!='-1')
{
	$sqlL5 = $pdo->prepare('SELECT RecID,RegionTerritoryHQName FROM region_territory_hq 
							WHERE RecID=:Headquarter AND RegionRecID=:Region AND RegionTerritoryRecID=:Territory');
	$sqlL5->bindValue('Headquarter',$Headquarter);
	$sqlL5->bindValue('Territory',$Territory);
	$sqlL5->bindValue('Region',$Region);
	$sqlL5->execute();
	
	$Result=$sqlL5->fetchAll();
	foreach ($Result as $row)
	{
	$HQNameFetch=$row['RegionTerritoryHQName'];
	}
}

if($Distributor!='')
{
	$sqlL6 = $pdo->prepare('SELECT RecID,DistributorName FROM distributor WHERE RecID =:Distributor ');
	$sqlL6->bindValue('Distributor',$Distributor);
	$sqlL6->execute();
	
	$Result=$sqlL6->fetchAll();
	foreach ($Result as $row)
	{
	$DistributorNameFetch=$row['DistributorName'];
	}
}

if($ProductSegment!='')
{
	$sqlL9 = $pdo->prepare('SELECT RecID,ProductSegment FROM productsegment WHERE RecID=:ProductSegment ');
	$sqlL9->bindValue('ProductSegment',$ProductSegment);
	$sqlL9->execute();
	
	$Result=$sqlL9->fetchAll();
	foreach ($Result as $row)
	{
		$ProductSegmentNameFetch=$row['ProductSegment'];
	}
}

if($Product!='')
{
	$sqlL9 = $pdo->prepare('SELECT RecID,ProductName FROM product WHERE RecID=:Product ');
	$sqlL9->bindValue('Product',$Product);
	$sqlL9->execute();
	
	$Result=$sqlL9->fetchAll();
	foreach ($Result as $row)
	{
		$ProductNameFetch=$row['ProductName'];
	}
}


$filename='PendingInvoiceSummary_'.$FinYear;

if($Region!='-1')
{
$filename.='_'.$RegionNameFetch;
}

if($Territory!='-1')
{
$filename.='_'.$TerritoryNameFetch;
}
if($Headquarter!='-1')
{
$filename.='_'.$HQNameFetch;
}

$finalfilename=$filename.'.csv';
// set headers to force download on csv format
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="'.$finalfilename.'"');

//File Download

$output='InvoiceNo,InvoiceDate,Region,Territory,Headquarter,Distributor,ProductCode,ProductName,Category,Rate,InvoiceQuantity,PendingQuantity,RetailSaleTrsNo,QuantitySold';
$output.="\n";

//$UploadDataQueryTxt ="SELECT * FROM vw_pendinginvoice_report ";


$UploadDataQueryTxt="SELECT m.MonthName,ps.InvoiceNo,ps.InvoiceDate,d.DistributorName,r.RegionName,tr.TerritoryName,hq.RegionTerritoryHQName,ppc.ProductCode,p.ProductName,ps.PackSizeQty AS PSQuantity,CONCAT(rsh.TrsYearRef,'/',rsh.TrsNo) as TRSYRNO,ps.QuantitySold AS PSQuantitySold,(ps.PackSizeQty-ps.QuantitySold) AS PendingQuantity,Category,Rate
							FROM primarysale ps 
							LEFT JOIN fin_year_month m ON m.RecID=ps.MonthRecID 
                            LEFT JOIN distributor d ON d.RecID=ps.DistributorRecID
                            LEFT JOIN distributor_ch dch ON d.RecID=dch.DistributorRecID
							LEFT JOIN region r ON r.RecID=dch.RegionRecID
							LEFT JOIN region_territory tr ON tr.RecID=dch.TerritoryRecID
							LEFT JOIN region_territory_hq hq ON hq.RecID=dch.HeadquarterRecID
							LEFT JOIN product_packsize_ch ppc ON ppc.RecID=ps.ProductPacksizeRecID
							LEFT JOIN product p ON p.RecID=ppc.ProductRecID
							LEFT JOIN productsegment pseg ON pseg.RecID=p.ProductSegmentRecID
                            LEFT JOIN retail_sale_ch rsct ON rsct.PrimarySaleRecID=ps.RecID AND rsct.InvoiceNo=ps.InvoiceNo 
                            LEFT JOIN retail_sale_header rsh ON rsh.RecID=rsct.RetailSaleHDRecID AND rsh.Post=1
							 ";
	//$UploadDataQueryTxt.=" LEFT JOIN user eu ON eu.EmployeeRecID= rswc.EmployeeRecID ";
/* 
LEFT JOIN employee rm ON (rm.RegionRecID=rsh.RegionRecID AND rm.DesignationRecID=1 AND rm.Active=1)
							LEFT JOIN employee tm ON (tm.TerritoryRecID=rsh.TerritoryRecID AND tm.DesignationRecID=2 AND tm.Active=1)
							LEFT JOIN employee hm ON (hm.RegionTerritoryHQRecID=rsh.HeadquarterRecID AND hm.Active=1 AND hm.DesignationRecID IN (3,7,8,9) AND hm.RecID=rsh.SORecID)
                            */
	$UploadDataQueryTxt.=" WHERE (ps.Quantity-ps.QuantitySold)>0 AND ps.InvoiceDate>'2022-01-01' ";
			
/*if($DesignationRecIDFetch==3 || $DesignationRecIDFetch==7 || $DesignationRecIDFetch==8 || $DesignationRecIDFetch==9)
{
   	$UploadDataQueryTxt.=" AND  rsh.AddedByUserRecID=:LoggedInUser"; 
}*/
if($Region!='-1')
{
	$UploadDataQueryTxt.=" AND  RegionRecID=:Region";
}
if($Territory!='-1')
{
	$UploadDataQueryTxt.=" AND TerritoryRecID=:Territory";
}

if($Headquarter!='-1')
{
	$UploadDataQueryTxt.=" AND  HeadquarterRecID=:Headquarter";
}

/*if($MonthFrom!='-1' && $MonthTo!='-1')
{
	$UploadDataQueryTxt.=" AND  rsh.FinYearMonthRecID BETWEEN :MonthFrom AND :MonthTo";
}*/

if($Distributor!='')
{
	$UploadDataQueryTxt.=" AND  DistributorRecID=:Distributor";
}
if($InvoiceNo!='')
{
	$UploadDataQueryTxt.=" AND InvoiceNo=:InvoiceNo ";
}

if($ProductSegment!='')
{
	$UploadDataQueryTxt.=" AND ProductSegmentRecID=:ProductSegment ";
}	
if($Product!='')
{
	$UploadDataQueryTxt.=" AND ProductRecID=:Product ";
}	



$UploadDataQueryTxt.=" ORDER BY MonthRecID,InvoiceDate,RegionName,TerritoryName,RegionTerritoryHQName,DistributorName,ProductName,InvoiceNo ";
//echo $UploadDataQueryTxt; exit;
$seq = $pdo->prepare($UploadDataQueryTxt);
//$seq->bindValue('CalYear',$CalYear);
/*if($DesignationRecIDFetch==3 || $DesignationRecIDFetch==7 || $DesignationRecIDFetch==8 || $DesignationRecIDFetch==9)
{
    $seq->bindValue('LoggedInUser',$LoggedInUser);
}*/
if($Region!='-1')
{
	$seq->bindValue('Region',$Region);
}	
if($Territory!='-1')
{
	$seq->bindValue('Territory',$Territory);
}

if($Headquarter!='-1')
{
	$seq->bindValue('Headquarter',$Headquarter);
}

/*if($MonthFrom!='-1' && $MonthTo!='-1')
{
	$seq->bindValue('MonthFrom',$MonthFrom);
	$seq->bindValue('MonthTo',$MonthTo);
}
*/
if($Distributor!='')
{
	$seq->bindValue('Distributor',$Distributor);
}

if($InvoiceNo!='')
{
	$seq->bindValue('InvoiceNo',$InvoiceNo);
}

if($ProductSegment!='')
{
	$seq->bindValue('ProductSegment',$ProductSegment);
}	
if($Product!='')
{
	$seq->bindValue('Product',$Product);
}	
$seq->execute();
$list = $seq->fetchAll();
foreach ($list as $rs) {
	// add new row
   
	//$Product =$rs['Product'];
    $output .= $rs['InvoiceNo'].','.$rs['InvoiceDate'].','.$rs['RegionName'].','.$rs['TerritoryName'].','.$rs['RegionTerritoryHQName'].','.$rs['DistributorName'].','.$rs['ProductCode'].',"'.$rs['ProductName'].'",'.$rs['Category'].','.$rs['Rate'].','.$rs['PSQuantity'].','.$rs['PendingQuantity'].','.$rs['TRSYRNO'].','.$rs['PSQuantitySold']."\n";
}

// export the output
echo $output;
exit;


?>