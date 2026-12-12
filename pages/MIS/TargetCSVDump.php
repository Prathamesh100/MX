<?php 
//require '../../common/database.php';
include '../../common/global.php';

ini_set('memory_limit','-1');
ini_set('max_execution_time', '-1');
set_time_limit(300);

//include_once("../../PHP_XLSXWriter-master/xlsxwriter.class.php");

//require '../../function/commonFunction.php';
//Region Territory Headquarter CompanyName ProductName EmployeeName CustomerName

$Region			= $_GET['Region'];
$Territory		= $_GET['Territory'];
$Headquarter	= $_GET['Headquarter'];
$SO				= $_GET['SO'];
$TargetYear		= $_GET['TargetYear'];
$Customer		= $_GET['Customer'];
$TargetType		= $_GET['TargetType'];
//$LoggedInUser	= $_GET['LoggedInUser'];

$current_date3         = date('Y-m-d');

$pdo = Database::connect();

$FinYear	='';

$sqlL3 = $pdo->prepare('SELECT RecID,FinYear FROM fin_year WHERE RecID=:FinYear');
	$sqlL3->bindValue('FinYear',$TargetYear);
	$sqlL3->execute();
	
	$Result=$sqlL3->fetchAll();
	foreach ($Result as $row)
	{
	$FinYear=$row['FinYear'];
	}
/*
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
$filename='Target_'.$current_date3;



$finalfilename=$filename.'.csv';
// set headers to force download on csv format
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="'.$finalfilename.'"');

//File Download

$output='Sr.No.,Month,,DCM,Bases,RPP,Bases,Biogram,RPM,RVSEB,Emswab,Colorcult,Instaprep,Easybact,Mycobac,AR,Stains,Ultrapap,BCS-R,AST-R,MIC-R,Accessories,SD,MXPTotal,SDTotal,GrandTotal';
$output.="\n";

$i=1;
/*
$UploadDataQueryTxt = "SELECT tc.RecID as TargetChildRecID,pst.ColumnName,pst.Alias,tc.TargetAmount,c.CustomerName,fym.MonthName
								FROM target_child tc 
								LEFT JOIN productsegmenttemp pst ON tc.ProdSegTempRecID=pst.RecID 
								LEFT JOIN customer c ON c.RecID=tc.CustomerRecID
								LEFT JOIN fin_year_month fym ON fym.RecID=tc.MonthRecID
								WHERE tc.MonthRecID BETWEEN $MonthFrom AND $MonthTo "; // AND tc.TargetHeaderRecID=$TargetRecID AND tc.SORecID=$LoggedInUser 
*/
$UploadDataQueryTxt = "SELECT tc.RecID as TargetChildRecID,pst.ColumnName,pst.Alias,tc.TargetAmount,c.CustomerName,fym.MonthName,
								 MAX(CASE WHEN tc.ProductSegmentRecID = 1 THEN tc.TargetAmount END) AS Inst,
								 MAX(CASE WHEN tc.ProductSegmentRecID = 3 THEN tc.TargetAmount END) AS DCM,
								 MAX(CASE WHEN tc.ProductSegmentRecID = 4 THEN tc.TargetAmount END) AS Bases,
								 MAX(CASE WHEN tc.ProductSegmentRecID = 5 THEN tc.TargetAmount END) AS Suppl,
								 MAX(CASE WHEN tc.ProductSegmentRecID = 6 THEN tc.TargetAmount END) AS AD,
								 MAX(CASE WHEN tc.ProductSegmentRecID = 7 THEN tc.TargetAmount END) AS AR,
								 MAX(CASE WHEN tc.ProductSegmentRecID = 8 THEN tc.TargetAmount END) AS RPP,
								 MAX(CASE WHEN tc.ProductSegmentRecID = 9 THEN tc.TargetAmount END) AS RPM,
								 MAX(CASE WHEN tc.ProductSegmentRecID = 10 THEN tc.TargetAmount END) AS Acc,
								 MAX(CASE WHEN tc.ProductSegmentRecID = 11 THEN tc.TargetAmount END) AS Stains,
								 MAX(CASE WHEN tc.ProductSegmentRecID = 12 THEN tc.TargetAmount END) AS Myco,
								 MAX(CASE WHEN tc.ProductSegmentRecID = 13 THEN tc.TargetAmount END) AS UP,
								 MAX(CASE WHEN tc.ProductSegmentRecID = 14 THEN tc.TargetAmount END) AS SD,
								 MAX(CASE WHEN tc.ProductSegmentRecID = 15 THEN tc.TargetAmount END) AS IP,
								 MAX(CASE WHEN tc.ProductSegmentRecID = 16 THEN tc.TargetAmount END) AS Easybact,
								 MAX(CASE WHEN tc.ProductSegmentRecID = 17 THEN tc.TargetAmount END) AS RVSEB,
								 MAX(CASE WHEN tc.ProductSegmentRecID = 18 THEN tc.TargetAmount END) AS ASTR,
								 MAX(CASE WHEN tc.ProductSegmentRecID = 19 THEN tc.TargetAmount END) AS BCSR,
								 MAX(CASE WHEN tc.ProductSegmentRecID = 20 THEN tc.TargetAmount END) AS ASTM,
								 MAX(CASE WHEN tc.ProductSegmentRecID = 21 THEN tc.TargetAmount END) AS BCSM,
								 MAX(CASE WHEN tc.ProductSegmentRecID = 22 THEN tc.TargetAmount END) AS Machine,
								 MAX(CASE WHEN tc.ProductSegmentRecID = 23 THEN tc.TargetAmount END) AS CFDiscs,
								 MAX(CASE WHEN tc.ProductSegmentRecID = 24 THEN tc.TargetAmount END) AS CFDisc,
								 MAX(CASE WHEN tc.ProductSegmentRecID = 25 THEN tc.TargetAmount END) AS MICR,
								 MAX(CASE WHEN tc.ProductSegmentRecID = 26 THEN tc.TargetAmount END) AS Micro,
								 MAX(CASE WHEN tc.ProductSegmentRecID = 27 THEN tc.TargetAmount END) AS MICM
								FROM target_child tc 
								LEFT JOIN productsegmenttemp pst ON tc.ProdSegTempRecID=pst.RecID 
								LEFT JOIN customer c ON c.RecID=tc.CustomerRecID
								LEFT JOIN fin_year_month fym ON fym.RecID=tc.MonthRecID
								WHERE tc.MonthRecID BETWEEN $MonthFrom AND $MonthTo ";


		if($Customer!='')
		{
			$UploadDataQueryTxt.=" AND tc.CustomerRecID=$Customer ";
			
		}

$UploadDataQueryTxt.=" GROUP BY tc.MonthRecID ";
$seq = $pdo->prepare($UploadDataQueryTxt);	

$seq->execute();
$list = $seq->fetchAll();

foreach ($list as $rs) {

		$TargetChildRecID 			= $rs['TargetChildRecID'];
		$TargetAmount	 			= $rs['TargetAmount'];
		$Alias			 			= $rs['Alias'];
		$ColumnName					= $rs['ColumnName'];
		$CustomerName				= $rs['CustomerName'];
		$MonthName					= $rs['MonthName'];
		$Inst						= $rs['Inst'];
		$DCM						= $rs['DCM'];
		$Bases						= $rs['Bases'];
		$Suppl						= $rs['Suppl'];
		$AD							= $rs['AD'];
		$AR							= $rs['AR'];
		$RPP						= $rs['RPP'];
		$RPM						= $rs['RPM'];
		$Acc						= $rs['Acc'];
		$Stains						= $rs['Stains'];
		$Myco						= $rs['Myco'];
		$UP							= $rs['UP'];
		$SD							= $rs['SD'];
		$IP							= $rs['IP'];
		$Easybact					= $rs['Easybact'];
		$RVSEB						= $rs['RVSEB'];
		$ASTR						= $rs['ASTR'];
		$BCSR						= $rs['BCSR'];
		$ASTM						= $rs['ASTM'];
		$BCSM						= $rs['BCSM'];
		$Machine					= $rs['Machine'];
		$CFDiscs					= $rs['CFDiscs'];
		$CFDisc						= $rs['CFDisc'];
		$MICR						= $rs['MICR'];
		$Micro						= $rs['Micro'];
		$MICM						= $rs['MICM'];
		
		${'COL'.$i}= $rs['Alias'];		
		$i++;
		
		/*for($j=1;$j<$i;$j++)
		{
			$Amount = $TargetAmount;		
		}*/
	// add new row
    $output .= $FinYear.','.$MonthName.',"'.$CustomerName.'","'.$Inst.'",'.$DCM.','.$Bases.','.$Suppl.','.$AD.','.$AR.','.$RPP.','.$RPM.','.$Acc.','.$Stains.','.$Myco.','.$UP.','.$SD.','.$IP.','.$Easybact.','.$RVSEB.','.$ASTR.','.$BCSR.','.$ASTM.','.$BCSM.','.$Machine.','.$CFDiscs.','.$CFDiscs.','.$MICR.','.$Micro.','.$MICM.','."\n";
}

// export the output
echo $output;
exit;


?>