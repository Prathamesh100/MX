<?php 
//require '../../common/database.php';
include '../../common/global.php';

ini_set('memory_limit','-1');
ini_set('max_execution_time', '-1');
set_time_limit(300);

include_once("../../PHP_XLSXWriter-master/xlsxwriter.class.php");


$CalYear		    = $_GET['CalYear'];
$SingleMonth		= $_GET['SingleMonth'];
$DRRegion   		= $_GET['DRRegion'];
$DRTerritory   		= $_GET['DRTerritory'];

$current_date3  = date('Y-m-d');

$pdo = Database::connect();

$VRegionName = $VTerritoryName = '';

if($DRRegion!=-1)
{
    $SelectRegion = $pdo->prepare("SELECT RegionName FROM region WHERE RecID=:RecID");
    $SelectRegion->bindValue('RecID',$DRRegion);
    $SelectRegion->execute();
    $SelectRegionDS      = $SelectRegion->fetch();
    $VRegionName         = $SelectRegionDS['RegionName'];
}

if($DRTerritory!=-1)
{
    $SelectRegion = $pdo->prepare("SELECT TerritoryName FROM region_territory WHERE RecID=:RecID");
    $SelectRegion->bindValue('RecID',$DRTerritory);
    $SelectRegion->execute();
    $SelectRegionDS      = $SelectRegion->fetch();
    $VTerritoryName      = $SelectRegionDS['TerritoryName'];
}


//-------------------------------------------------------------------------------------------------------------------------------------------

$TruncateAttendanceTmpQry = $pdo->prepare("TRUNCATE TABLE daily_report_attendance_temp");
$TruncateAttendanceTmpQry->execute();


$SelectMonth = $pdo->prepare("SELECT FromDate,ToDate,NoOfDays,MonthName,MonthCode FROM fin_year_month WHERE RecID=:RecID AND FinYearRecID=:FinYearRecID");
$SelectMonth->bindValue('FinYearRecID',$CalYear);
$SelectMonth->bindValue('RecID',$SingleMonth);
$SelectMonth->execute();
$SelectMonthDS      = $SelectMonth->fetch();
$YearMonthFromDate  = $SelectMonthDS['FromDate'];
$YearMonthToDate    = $SelectMonthDS['ToDate'];
$NoOfDays           = $SelectMonthDS['NoOfDays'];
$VMonthName         = $SelectMonthDS['MonthName'];
$MonthCode          = $SelectMonthDS['MonthCode'];
$MonthCodeArr       = explode('/',$MonthCode);

for($i=1;$i<=$NoOfDays;$i++)
{
	$AttendanceDate=$MonthCodeArr[0]."-".$MonthCodeArr[1]."-".$i;	
    
    $SelectEmployeeTxt = "SELECT DISTINCT EmployeeRecID 
                                FROM daily_report_header drh
                                LEFT JOIN employee e ON e.RecID=drh.EmployeeRecID
                                WHERE DailyReportDate=:DailyReportDate AND Post=1 ";
    
    if($DRRegion!=-1)$SelectEmployeeTxt.=" AND RegionRecID=:RegionRecID";
    if($DRTerritory!=-1)$SelectEmployeeTxt.=" AND TerritoryRecID=:TerritoryRecID";
    $SelectEmployeeTxt.=" ORDER BY EmployeeRecID";
    
    $SelectEmployeeQuery = $pdo->prepare($SelectEmployeeTxt);
    $SelectEmployeeQuery->bindValue('DailyReportDate',$AttendanceDate);
    if($DRRegion!=-1)$SelectEmployeeQuery->bindValue('RegionRecID',$DRRegion);
    if($DRTerritory!=-1)$SelectEmployeeQuery->bindValue('TerritoryRecID',$DRTerritory);
    $SelectEmployeeQuery->execute();
    $SelectEmployeeQueryDS = $SelectEmployeeQuery->fetchAll();
    
    foreach($SelectEmployeeQueryDS as $emprow)
    {
        if(strtotime($AttendanceDate)<strtotime($current_date3))
        {
            $EmployeeRecid = $emprow['EmployeeRecID'];
                        
            $SelectCountRowsQry = $pdo->prepare("SELECT COUNT(*) AS DRCount 
                                                    FROM daily_report_header  
                                                    WHERE DailyReportDate=:DailyReportDate
                                                    AND Post=1 AND EmployeeRecID=:EmployeeRecID");
            $SelectCountRowsQry->bindValue('DailyReportDate',$AttendanceDate);
            $SelectCountRowsQry->bindValue('EmployeeRecID',$EmployeeRecid);
            $SelectCountRowsQry->execute();
            $SelectCountRowsQryDS = $SelectCountRowsQry->fetch();
            $DRCount             = $SelectCountRowsQryDS['DRCount'];
            
            if($DRCount>0)
            {
                $SelectQueryDRHeaderQuery = $pdo->prepare("SELECT drh.RecID AS DRHeader,DurationRecID, DRTypeRecID,DRInitials
                                                                FROM daily_report_header drh 
                                                                LEFT JOIN dr_type drt ON drt.RecID=drh.DRTypeRecID
                                                                WHERE DailyReportDate=:DailyReportDate
                                                                AND Post=1 AND EmployeeRecID=:EmployeeRecID");
                $SelectQueryDRHeaderQuery->bindValue('DailyReportDate',$AttendanceDate);
                $SelectQueryDRHeaderQuery->bindValue('EmployeeRecID',$EmployeeRecid);
                $SelectQueryDRHeaderQuery->execute();
                $SelectQueryDRHeaderQueryDS = $SelectQueryDRHeaderQuery->fetchAll();
                $k=0;
                $AttendanceStatus = "";
                foreach($SelectQueryDRHeaderQueryDS as $eachrow)
                {
                    $DRHeader                   = $eachrow['DRHeader'];
                    $DurationRecID              = $eachrow['DurationRecID'];
                    $DRTypeRecID                = $eachrow['DRTypeRecID'];
                    $DRInitials                 = $eachrow['DRInitials'];
                    
                    
                    /*if($DurationRecID==2 && $k==1)//half day
                    {
                        $AttendanceStatus.=" - ".$DRInitials;
                    }
                    else
                    {
                       $AttendanceStatus = $DRInitials; 
                    }*/
                    
                    if($DurationRecID==2 && $k==0)//half day
                    {
                        $AttendanceStatus.=$DRInitials." - ";
                    }
                    else
                    {
                       $AttendanceStatus.= $DRInitials; 
                    }
                    
                    $k++;
                }
            }
            else
            {
                $AttendanceStatus="A";
            } 
        }
        else
        {
            $AttendanceStatus=" ";
        }
        
        $TempTableCheckQuery = $pdo->prepare("SELECT COUNT(*) AS tempEmpCount FROM daily_report_attendance_temp WHERE EmpRecID=:EmployeeRecID");
        $TempTableCheckQuery->bindValue('EmployeeRecID',$EmployeeRecid);
        $TempTableCheckQuery->execute();
        $TempTableCheckQueryDS = $TempTableCheckQuery->fetch();
        $tempEmpCount           = $TempTableCheckQueryDS['tempEmpCount'];
        
        if($tempEmpCount>0)
        {
            $UpdateEmpTempTableQuery = $pdo->prepare("UPDATE daily_report_attendance_temp SET date".$i."=:AttendanceStatus 
                                                            WHERE EmpRecID=:EmployeeRecID");
            $UpdateEmpTempTableQuery->bindValue('EmployeeRecID',$EmployeeRecid);
            $UpdateEmpTempTableQuery->bindValue('AttendanceStatus',$AttendanceStatus);
            $UpdateEmpTempTableQuery->execute();
        }
        else
        {
            $InsertEmpTempTableQuery = $pdo->prepare("INSERT INTO daily_report_attendance_temp(EmpRecID,date".$i.") VALUES (:EmployeeRecID,:AttendanceStatus)");
            $InsertEmpTempTableQuery->bindValue('EmployeeRecID',$EmployeeRecid);
            $InsertEmpTempTableQuery->bindValue('AttendanceStatus',$AttendanceStatus);
            $InsertEmpTempTableQuery->execute();
        }
    }
}



$MonthAndYear='/'.$MonthCodeArr[1].'/'.$MonthCodeArr[0];
$HeaderMonthYr = '-'.$MonthCodeArr[1].'-'.$MonthCodeArr[0];

$ColumnHeaderArr = array('REGION','TERRITORY','EMPLOYEE CODE',
                                                'EMPLOYEE NAME',
                                                '01'.$MonthAndYear,'02'.$MonthAndYear,'03'.$MonthAndYear,
                                                '04'.$MonthAndYear,'05'.$MonthAndYear,'06'.$MonthAndYear,
                                                '07'.$MonthAndYear,'08'.$MonthAndYear,'09'.$MonthAndYear,
                                                '10'.$MonthAndYear,'11'.$MonthAndYear,'12'.$MonthAndYear,
                                                '13'.$MonthAndYear,'14'.$MonthAndYear,'15'.$MonthAndYear,
                                                '16'.$MonthAndYear,'17'.$MonthAndYear,'18'.$MonthAndYear,
                                                '19'.$MonthAndYear,'20'.$MonthAndYear,'21'.$MonthAndYear,
                                                '22'.$MonthAndYear,'23'.$MonthAndYear,'24'.$MonthAndYear,
                                                '25'.$MonthAndYear,'26'.$MonthAndYear,'27'.$MonthAndYear,
                                                '28'.$MonthAndYear,'29'.$MonthAndYear,'30'.$MonthAndYear,
                                                '31'.$MonthAndYear );

$EmployeeAttendanceTempData = $pdo->prepare("SELECT RegionName AS 'REGION',TerritoryName AS 'TERRITORY', EmployeeCode AS 'EMPLOYEE CODE',
                                                EmployeeName AS 'EMPLOYEE NAME',
                                                date1 AS '01".$MonthAndYear."',date2 AS '02".$MonthAndYear."',date3 AS '03".$MonthAndYear."',
                                                date4 AS '04".$MonthAndYear."',date5 AS '05".$MonthAndYear."',date6 AS '06".$MonthAndYear."',
                                                date7 AS '07".$MonthAndYear."',date8 AS '08".$MonthAndYear."',date9 AS '09".$MonthAndYear."',
                                                date10 AS '10".$MonthAndYear."',date11 AS '11".$MonthAndYear."',date12 AS '12".$MonthAndYear."',
                                                date13 AS '13".$MonthAndYear."',date14 AS '14".$MonthAndYear."',date15 AS '15".$MonthAndYear."',
                                                date16 AS '16".$MonthAndYear."',date17 AS '17".$MonthAndYear."',date18 AS '18".$MonthAndYear."',
                                                date19 AS '19".$MonthAndYear."',date20 AS '20".$MonthAndYear."',date21 AS '21".$MonthAndYear."',
                                                date22 AS '22".$MonthAndYear."',date23 AS '23".$MonthAndYear."',date24 AS '24".$MonthAndYear."',
                                                date25 AS '25".$MonthAndYear."',date26 AS '26".$MonthAndYear."',date27 AS '27".$MonthAndYear."',
                                                date28 AS '28".$MonthAndYear."',date29 AS '29".$MonthAndYear."',date30 AS '30".$MonthAndYear."',
                                                date31 AS '31".$MonthAndYear."' 
                                                FROM daily_report_attendance_temp drt
                                                LEFT JOIN employee e ON e.RecID=drt.EmpRecID
                                                LEFT JOIN region r ON r.RecID=e.RegionRecID
                                                LEFT JOIN region_territory rt ON rt.RecID=e.TerritoryRecID
                                                ORDER BY r.RegionName,rt.TerritoryName,e.EmployeeName ");
$EmployeeAttendanceTempData->execute();
$EmployeeAttendanceTempDataDS = $EmployeeAttendanceTempData->fetchAll();
$NumRows        = count($EmployeeAttendanceTempDataDS);
$ColumnTotal    = $EmployeeAttendanceTempData->columnCount();



$output="";
$output.=",";
$output.="Employee Attendance";
$output.="\n\n";
$output.=",";
$output.="Month - ".$VMonthName." ".$MonthCodeArr[0]." ";
$output.="\n\n";
$output.=",";
$output.="Region - ".$VRegionName;
$output.="\n\n";
$output.=",";
$output.="Territory - ".$VTerritoryName;  
$output.="\n\n";

$output .="SR.NO.,";

for ($i = 0; $i <$ColumnTotal; $i++)
{
    $output .= '"'.$ColumnHeaderArr["$i"].'",';
}


$output.="\n";	
$error='';

$j=0;
foreach($EmployeeAttendanceTempDataDS as $oprow)
{
    $output.=($j+1).",";
    for ($i = 0; $i<$ColumnTotal; $i++) 
	{
       $output .='"'.$oprow["$i"].'",';
	   $error .='"'.$oprow["$i"].'",';
    }
    $output .="\n";
    $j++;
}

$filename = "Attendance-".$VMonthName.'-'.$MonthCodeArr[0].'_'.$current_date3.".csv";


header('Content-type: application/csv');
header('Content-Disposition: attachment; filename='.$filename);

echo $output;





?>