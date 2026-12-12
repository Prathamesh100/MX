<?php 
//require '../../common/database.php';
include '../../common/global.php';

ini_set('memory_limit','-1');
ini_set('max_execution_time', '-1');
set_time_limit(90000);

//include_once("../../PHP_XLSXWriter-master/xlsxwriter.class.php");

//require '../../function/commonFunction.php';
//Region Territory Headquarter CompanyName ProductName EmployeeName CustomerName

$pdo = Database::connect();

$filename = "CustomerDetails.csv";
// set headers to force download on csv format
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="'.$filename.'"');

//File Download

$output='CustomerCode,CustomerName,Region,Territory,Headquarter,State,District,CustomerSegment,SubSegment,CustomerType,Active';
$output.="\n";

$UploadDataQueryTxt="SELECT c.CustomerCode,c.CustomerName,r.RegionName,tr.TerritoryName,hq.RegionTerritoryHQName,s.StateName,
                    d.DistrictName,cs.CustomerSegment,css.CustomerSubSegmentName,c.CustomerType,c.Active
                    FROM customer c 
                    LEFT JOIN region r ON r.RecID=c.RegionRecID
                    LEFT JOIN region_territory tr ON tr.RecID=c.TerritoryRecID
                    LEFT JOIN region_territory_hq hq ON hq.RecID=c.RegionTerritoryHQRecID
                    LEFT JOIN state s ON s.RecID=c.StateRecID
                    LEFT JOIN district d ON d.RecID=c.DistrictRecID
                    LEFT JOIN customer_segment cs ON cs.RecID=c.CustomerSegmentRecID
                    LEFT JOIN customer_sub_segment css ON css.RecID=c.CustomerSubSegmentRecID ";


$UploadDataQueryTxt.=" WHERE c.RecID!=-1 ";

//$UploadDataQueryTxt.=" ORDER BY r.RegionName,tr.TerritoryName,hq.RegionTerritoryHQName,c.CustomerName ";
//echo $UploadDataQueryTxt; exit;
$seq = $pdo->prepare($UploadDataQueryTxt);

$seq->execute();
$list = $seq->fetchAll();
foreach ($list as $rs) {
	// add new row
    if($rs['Active']==1)
    {
        $Active='Active';
    }
    else
    {
        $Active='Inactive';
    }
	
    $output .= $rs['CustomerCode'].','.$rs['CustomerName'].','.$rs['RegionName'].','.$rs['TerritoryName'].','.$rs['RegionTerritoryHQName'].','.$rs['StateName'].','.$rs['DistrictName'].','.$rs['CustomerSegment'].',"'.$rs['CustomerSubSegmentName'].'","'.$rs['CustomerType'].'",'.$Active."\n";
}

// export the output
echo $output;
exit;


?>