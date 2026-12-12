<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description
**************************************************************************************************************************************************/
include '../../common/global.php';

$EditHdn            = $_GET['EditHdn'];
$DailyReportDate    = $_GET['drdate'];
$DurationRecID      = $_GET['durationid'];
$DRTypeRecID        = $_GET['drtypeid'];
$CallTypeRecID      = $_GET['calltypeid'];
$HidEmp             = $_GET['emp'];
$DRHeaderid         = $_GET['DRHeaderID'];

function fetchempname($empid)
{
    $pdo 	= Database::connect();
    $Qry = $pdo->prepare("SELECT EmployeeName FROM employee WHERE RecID=:RecID");
    $Qry->bindValue('RecID',$empid);
    $Qry->execute();
    if($Qry->rowCount()>0)
    {
        $QryDS = $Qry->fetch();
        $EmployeeName = $QryDS['EmployeeName'];
    }
    else
    {
        $EmployeeName = 'SELECT';
    }
    return $EmployeeName;
}  

$pdo 	= Database::connect();
$data 	= array();

$Colleague1RecID = $Colleague2RecID = $Colleague3RecID = '';
$Colleague1Name = $Colleague2Name = $Colleague3Name = 'SELECT';

if($EditHdn==2 && $DRHeaderid>0)//Edit Mode
{
    $FetchEnteredDataQry = $pdo->prepare("SELECT Colleague1RecID,Colleague2RecID,Colleague3RecID
                                                FROM daily_report_header
                                                WHERE RecID=:RecID");
    $FetchEnteredDataQry->bindValue('RecID',$DRHeaderid);
    $FetchEnteredDataQry->execute();
    $FetchEnteredDataQryDS = $FetchEnteredDataQry->fetch();
    $Colleague1RecID = $FetchEnteredDataQryDS['Colleague1RecID'];
    $Colleague2RecID = $FetchEnteredDataQryDS['Colleague2RecID'];
    $Colleague3RecID = $FetchEnteredDataQryDS['Colleague3RecID'];
    
    $Colleague1Name = fetchempname($Colleague1RecID);
    $Colleague2Name = fetchempname($Colleague2RecID);
    $Colleague3Name = fetchempname($Colleague3RecID);
    
    $firsttrsPresent = 1;
    $CopyChildFlag      = 0;
    $CopyChildFromRecID = 0;
    $deletechild = 0;
}
else//New or Edit mode
{
    //Check if current user in colleague with this combo
    
    $CheckIfInColleagueQry = $pdo->prepare("SELECT MIN(RecID) AS MINRecID,Colleague1RecID,Colleague2RecID,Colleague3RecID,EmployeeRecID
                                                FROM daily_report_header
                                                WHERE :value IN(Colleague1RecID,Colleague2RecID,Colleague3RecID)
                                                AND DailyReportDate=:DailyReportDate AND DurationRecID=:DurationRecID
                                                AND DRTypeRecID=:DRTypeRecID AND CallTypeRecID=:CallTypeRecID AND Post=1");
    $CheckIfInColleagueQry->bindValue('DailyReportDate',$DailyReportDate); 
    $CheckIfInColleagueQry->bindValue('DurationRecID',$DurationRecID); 
    $CheckIfInColleagueQry->bindValue('DRTypeRecID',$DRTypeRecID); 
    $CheckIfInColleagueQry->bindValue('CallTypeRecID',$CallTypeRecID); 
    $CheckIfInColleagueQry->bindValue('value',$HidEmp); 
    $CheckIfInColleagueQry->execute();
    $CheckIfInColleagueQryDS  = $CheckIfInColleagueQry->fetch();
    $ColleagueInTrsRecID      = $CheckIfInColleagueQryDS['MINRecID'];
    $Colleague1RecID          = $CheckIfInColleagueQryDS['Colleague1RecID'];
    $Colleague2RecID          = $CheckIfInColleagueQryDS['Colleague2RecID'];
    $Colleague3RecID          = $CheckIfInColleagueQryDS['Colleague3RecID'];
    $FirstEmployeeRecID       = $CheckIfInColleagueQryDS['EmployeeRecID'];
    
    if($ColleagueInTrsRecID==NULL)
    {
        $firsttrsPresent = 0;
        $CopyChildFlag      = 0;
        $CopyChildFromRecID = 0;
        //$deletechild = 1;   
        
        if($DRHeaderid!='')
        {
            $FetchEnteredDataQry = $pdo->prepare("SELECT DRTypeRecID,DailyReportDate,DurationRecID,CallTypeRecID,Colleague1RecID,Colleague2RecID,Colleague3RecID
                                                    FROM daily_report_header
                                                    WHERE RecID=:RecID");
            $FetchEnteredDataQry->bindValue('RecID',$DRHeaderid);
            $FetchEnteredDataQry->execute();
            $FetchEnteredDataQryDS = $FetchEnteredDataQry->fetch();
            $existingDRTypeRecID = $FetchEnteredDataQryDS['DRTypeRecID'];
            $existingDailyReportDate = $FetchEnteredDataQryDS['DailyReportDate'];
            $existingDurationRecID = $FetchEnteredDataQryDS['DurationRecID'];
            $existingCallTypeRecID = $FetchEnteredDataQryDS['CallTypeRecID'];
            $existingColleague1RecID = $FetchEnteredDataQryDS['Colleague1RecID'];
            $existingColleague2RecID = $FetchEnteredDataQryDS['Colleague2RecID'];
            $existingColleague3RecID = $FetchEnteredDataQryDS['Colleague3RecID'];
            
            if($existingDRTypeRecID==$DRTypeRecID && $existingDailyReportDate==$DailyReportDate && $existingDurationRecID==$DurationRecID && $existingCallTypeRecID==$CallTypeRecID)
            {
                $deletechild = 0;  
            }
            else
            {
                $deletechild = 1; 
            }   
        }
        else
        {
            $deletechild = 1;   
        }
    }
    else if($ColleagueInTrsRecID!=NULL && $ColleagueInTrsRecID>0)
    {
        $firsttrsPresent = 1;
        
        
        if($HidEmp==$Colleague1RecID)
        {
            $Colleague1RecID = $FirstEmployeeRecID;
        }
        else if($HidEmp==$Colleague2RecID)
        {
            $Colleague2RecID = $FirstEmployeeRecID;
        }
        else if($HidEmp==$Colleague3RecID)
        {
            $Colleague3RecID = $FirstEmployeeRecID;
        }
        
        //Check if this combo record created for colleague
        $CheckColleagueNewRecordQry = $pdo->prepare("SELECT RecID FROM daily_report_header
                                                        WHERE DailyReportDate=:DailyReportDate AND DurationRecID=:DurationRecID
                                                        AND DRTypeRecID=:DRTypeRecID AND CallTypeRecID=:CallTypeRecID
                                                        AND Colleague1RecID=:Colleague1RecID AND Colleague2RecID=:Colleague2RecID
                                                        AND Colleague3RecID=:Colleague3RecID AND EmployeeRecID=:EmployeeRecID");
        $CheckColleagueNewRecordQry->bindValue('DailyReportDate',$DailyReportDate); 
        $CheckColleagueNewRecordQry->bindValue('DurationRecID',$DurationRecID); 
        $CheckColleagueNewRecordQry->bindValue('DRTypeRecID',$DRTypeRecID); 
        $CheckColleagueNewRecordQry->bindValue('CallTypeRecID',$CallTypeRecID);
        $CheckColleagueNewRecordQry->bindValue('Colleague1RecID',$Colleague1RecID);
        $CheckColleagueNewRecordQry->bindValue('Colleague2RecID',$Colleague2RecID);
        $CheckColleagueNewRecordQry->bindValue('Colleague3RecID',$Colleague3RecID);
        $CheckColleagueNewRecordQry->bindValue('EmployeeRecID',$HidEmp); 
        $CheckColleagueNewRecordQry->execute();
        $CheckColleagueNewRecordQryDS = $CheckColleagueNewRecordQry->fetch();
        $ColleagueTrs = $CheckColleagueNewRecordQryDS['RecID'];
        
        if($ColleagueTrs>0 AND $ColleagueTrs==$DRHeaderid)//Edit mode without change
        {
            $deletechild = 0;
        }
        else
        {
            $deletechild = 1;
        }
        
        $CopyChildFlag      = 1;
        $CopyChildFromRecID = $ColleagueInTrsRecID;
        $Colleague1Name = fetchempname($Colleague1RecID);
        $Colleague2Name = fetchempname($Colleague2RecID);
        $Colleague3Name = fetchempname($Colleague3RecID);
    }
}

$data['firsttrsPresent']        = $firsttrsPresent;
$data['CopyChildFlag']          = $CopyChildFlag;
$data['CopyChildFromRecID']     = $CopyChildFromRecID;
$data['deletechild']            = $deletechild;

$data['firsttrsColleague1RecID']= $Colleague1RecID;
$data['firsttrsColleague2RecID']= $Colleague2RecID;
$data['firsttrsColleague3RecID']= $Colleague3RecID;

$data['firsttrsColleague1Name'] = $Colleague1Name;
$data['firsttrsColleague2Name'] = $Colleague2Name;
$data['firsttrsColleague3Name'] = $Colleague3Name;
echo (json_encode($data));


?>