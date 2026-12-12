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


$filename='PendingInvoice_'.date('Y-m-d His');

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

$output='Month,InvoiceNo,InvoiceDate,Region,Territory,Distributor,ProductCode,ProductName,Category,MfgDate,ExpiryDate,Rate,InvoiceQuantity,PostedQuantity,PendingQuantity,ClosingValue';
$output.="\n";

//$UploadDataQueryTxt ="SELECT * FROM vw_pendinginvoice_report ";
/*select `m`.`MonthName` AS `MonthName`,`ps`.`InvoiceNo` AS `InvoiceNo`,`ps`.`InvoiceDate` AS `InvoiceDate`,`d`.`DistributorName` AS `DistributorName`,`r`.`RegionName` AS `RegionName`,`tr`.`TerritoryName` AS `TerritoryName`,`hq`.`RegionTerritoryHQName` AS `RegionTerritoryHQName`,`ppc`.`ProductCode` AS `ProductCode`,`p`.`ProductName` AS `ProductName`,`ps`.`Quantity` AS `Quantity`,`ps`.`QuantitySold` AS `QuantitySold`,(`ps`.`Quantity` - `ps`.`QuantitySold`) AS `PendingQuantity`,`ps`.`Quantity` AS `PSQuantity`,`ps`.`QuantitySold` AS `PSQuantitySold`,`dch`.`RegionRecID` AS `RegionRecID`,`dch`.`TerritoryRecID` AS `TerritoryRecID`,`dch`.`HeadquarterRecID` AS `HeadquarterRecID`,`ps`.`DistributorRecID` AS `DistributorRecID`,`p`.`ProductSegmentRecID` AS `ProductSegmentRecID`,`ppc`.`ProductRecID` AS `ProductRecID`,`ps`.`MonthRecID` AS `MonthRecID`,`ps`.`Category` AS `Category`,`ps`.`Rate` AS `Rate` 
    from (((((((((`tp_mx_retail_sale`.`primarysale` `ps` 
   left join `tp_mx_retail_sale`.`fin_year_month` `m` on((`m`.`RecID` = `ps`.`MonthRecID`))) 
   left join `tp_mx_retail_sale`.`distributor` `d` on((`d`.`RecID` = `ps`.`DistributorRecID`))) 
   left join `tp_mx_retail_sale`.`distributor_ch` `dch` on((`d`.`RecID` = `dch`.`DistributorRecID`))) 
   left join `tp_mx_retail_sale`.`region` `r` on((`r`.`RecID` = `dch`.`RegionRecID`))) 
   left join `tp_mx_retail_sale`.`region_territory` `tr` on((`tr`.`RecID` = `dch`.`TerritoryRecID`))) 
   left join `tp_mx_retail_sale`.`region_territory_hq` `hq` on((`hq`.`RecID` = `dch`.`HeadquarterRecID`))) 
   left join `tp_mx_retail_sale`.`product_packsize_ch` `ppc` on((`ppc`.`RecID` = `ps`.`ProductPackSizeRecID`))) 
   left join `tp_mx_retail_sale`.`product` `p` on((`p`.`RecID` = `ppc`.`ProductRecID`))) 
   left join `tp_mx_retail_sale`.`productsegment` `pseg` on((`pseg`.`RecID` = `p`.`ProductSegmentRecID`)))*/

$UploadDataQueryTxt="SELECT DISTINCT ps.RecID as PrimarySaleRecID,m.MonthName,ps.InvoiceNo,ps.InvoiceDate,d.DistributorCode,d.DistributorName,r.RegionName,tr.TerritoryName,ppc.ProductCode,p.ProductName,pseg.ProductSegmentAlias,ps.MfgDate,ps.ExpiryDate,ps.Rate,ps.Quantity as PSQuantity,ps.QuantitySold as PSQuantitySold,(ps.Quantity-ps.QuantitySold) AS PendingQuantity
							FROM primarysale ps 
							LEFT JOIN fin_year_month m ON m.RecID=ps.MonthRecID 
                            LEFT JOIN distributor d ON d.RecID=ps.DistributorRecID
                            LEFT JOIN distributor_ch dch ON d.RecID=dch.DistributorRecID
							LEFT JOIN region r ON r.RecID=dch.RegionRecID
							LEFT JOIN region_territory tr ON tr.RecID=dch.TerritoryRecID
							LEFT JOIN product_packsize_ch ppc ON ppc.RecID=ps.ProductPacksizeRecID
							LEFT JOIN product p ON p.RecID=ppc.ProductRecID
							LEFT JOIN productsegment pseg ON pseg.RecID=p.ProductSegmentRecID
							 ";
	//$UploadDataQueryTxt.=" LEFT JOIN user eu ON eu.EmployeeRecID= rswc.EmployeeRecID ";
/* 
LEFT JOIN employee rm ON (rm.RegionRecID=rsh.RegionRecID AND rm.DesignationRecID=1 AND rm.Active=1)
							LEFT JOIN employee tm ON (tm.TerritoryRecID=rsh.TerritoryRecID AND tm.DesignationRecID=2 AND tm.Active=1)
							LEFT JOIN employee hm ON (hm.RegionTerritoryHQRecID=rsh.HeadquarterRecID AND hm.Active=1 AND hm.DesignationRecID IN (3,7,8,9) AND hm.RecID=rsh.SORecID)
                            */
	$UploadDataQueryTxt.=" WHERE (Quantity-QuantitySold)>0 ";
			
/*if($DesignationRecIDFetch==3 || $DesignationRecIDFetch==7 || $DesignationRecIDFetch==8 || $DesignationRecIDFetch==9)
{
   	$UploadDataQueryTxt.=" AND  rsh.AddedByUserRecID=:LoggedInUser"; 
}*/
if($Region!='-1')
{
	$UploadDataQueryTxt.=" AND  dch.RegionRecID=:Region";
}
if($Territory!='-1')
{
	$UploadDataQueryTxt.=" AND dch.TerritoryRecID=:Territory";
}
/*
if($Headquarter!='-1')
{
	$UploadDataQueryTxt.=" AND  HeadquarterRecID=:Headquarter";
}
*/
/*if($MonthFrom!='-1' && $MonthTo!='-1')
{
	$UploadDataQueryTxt.=" AND  rsh.FinYearMonthRecID BETWEEN :MonthFrom AND :MonthTo";
}*/

if($Distributor!='')
{
	$UploadDataQueryTxt.=" AND  ps.DistributorRecID=:Distributor";
}
if($InvoiceNo!='')
{
	$UploadDataQueryTxt.=" AND ps.InvoiceNo=:InvoiceNo ";
}

if($ProductSegment!='')
{
	$UploadDataQueryTxt.=" AND p.ProductSegmentRecID=:ProductSegment ";
}	
if($Product!='')
{
	$UploadDataQueryTxt.=" AND ppc.ProductRecID=:Product ";
}	



$UploadDataQueryTxt.=" ORDER BY MonthRecID,InvoiceDate,RegionName,TerritoryName,DistributorName,ProductSegmentRecID,ProductName,InvoiceNo ";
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
/*
if($Headquarter!='-1')
{
	$seq->bindValue('Headquarter',$Headquarter);
}
*/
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
   //,'.$rs['RegionTerritoryHQName'].'
	//$Product =$rs['Product'];
    //$PendingQty= $rs['MfgDate'];
    $PendingQty= $rs['PendingQuantity'];
    if($rs['MfgDate']=='0000-00-00')
    {
        $rs['MfgDate']='';
    }
    
    if($rs['ExpiryDate']=='0000-00-00')
    {
        $rs['ExpiryDate']='';
    }
    
    $Rate = $rs['Rate'];
    $ClosingValue = $PendingQty * $Rate;
    $output .= $rs['MonthName'].','.$rs['InvoiceNo'].','.$rs['InvoiceDate'].','.$rs['RegionName'].','.$rs['TerritoryName'].','.$rs['DistributorCode'].'  - '.$rs['DistributorName'].','.$rs['ProductCode'].',"'.$rs['ProductName'].'",'.$rs['ProductSegmentAlias'].','.$rs['MfgDate'].','.$rs['ExpiryDate'].','.$rs['Rate'].','.$rs['PSQuantity'].','.$rs['PSQuantitySold'].','.$rs['PendingQuantity'].','.$ClosingValue."\n";
}

// export the output
echo $output;
exit;


?>