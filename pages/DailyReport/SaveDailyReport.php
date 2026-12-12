<?php
//Created By Tejasvi 

include '../../common/global.php';
include '../../common/globalrights.php';
$pdo = Database::connect();

$data 		= array();
$arrV	 	= array();
$arrData	= array();

$ErrAdd 	= $ErrEdit = '';
$ErrorP = '';

$TabIssueErr  = '';
$Tabissueedit = 0;


$Vmode					= $_POST['vmode'];
if(isset($_POST['DRRecID']))
{
$DRRecID                = $_POST['DRRecID'];
}
else
{
$DRRecID='';
}
$DailyReportDate		= $_POST['DailyReportDate'];
$DurationRecID			= $_POST['DurationRecID'];
$DRTypeRecID			= $_POST['DRTypeRecID'];
$MinDailyReportDate     = $_POST['MinDailyReportDate'];
$MaxDailyReportDate     = $_POST['MaxDailyReportDate'];
$ChildPresentHdn        = $_POST['ChildPresentHdn'];
$ChildApplicableHdn     = $_POST['ChildApplicableHdn'];
$CallTypeRecID          = $_POST['CallTypeRecID'];
$DistributorRecID1      = $_POST['DistributorRecID1'];
$DistributorRecID2      = $_POST['DistributorRecID2'];
$DistributorRecID3      = $_POST['DistributorRecID3'];
$HeaderRemark           = trim($_POST['HeaderRemark']);

$CopyChildFlag         = $_POST['CopyChildFlag'];
$CopyChildFromRecID    = $_POST['CopyChildFromRecID'];
$deletechild            = $_POST['deletechild'];
$hbtntype               = $_POST['hbtntype'];
$EmployeeRecID          = $_POST['EmployeeRecID'];


$dispMin   = convertdateto($MinDailyReportDate);
$dispMax   = convertdateto($MaxDailyReportDate);

if($DRTypeRecID==1)//Fieldwork
{
    $CallTypeRecID      = $_POST['CallTypeRecID'];
    if($CallTypeRecID==2)//Joint
    {
        $Colleague1RecID     = $_POST['Colleague1RecID'];
        $Colleague2RecID     = $_POST['Colleague2RecID'];
        $Colleague3RecID     = $_POST['Colleague3RecID'];
    }
    else
    {
        $Colleague1RecID = $Colleague2RecID = $Colleague3RecID = 0;
        $CopyChildFlag = $CopyChildFromRecID = 0;
    }
}
else
{
    $Colleague1RecID = $Colleague2RecID = $Colleague3RecID = 0;
    $CopyChildFlag = $CopyChildFromRecID = 0;
}


//*******Header Created by
if(($DailyReportDate<$MinDailyReportDate) || ($DailyReportDate>$MaxDailyReportDate))
{
    $Error = "Select DR Date within : ".$dispMin."  -  ".$dispMax;
   // $Error = "Select DR Date within : ".$MinDailyReportDate."  -  ".$MaxDailyReportDate;
    $data['status']	= "Error";
    $data['message']= $Error.'---'.$DailyReportDate;
}
else if($DurationRecID=='')
{
    $Error = "Select Duration";
    $data['status']	= "Error";
    $data['message']= $Error;
}
else if($DRTypeRecID=='')
{
    $Error = "Select DR Type";
    $data['status']	= "Error";
    $data['message']= $Error;
}
else if($ChildApplicableHdn==0 && $ChildPresentHdn>0)
{
    $Error = "Cannot change DR Type. Products present.";
    $data['status']	= "Error";
    $data['message']= $Error;
}
else if($DRTypeRecID==6 && $DistributorRecID1=='')
{
    $Error = "Select Distributor 1";
    $data['status']	= "Error";
    $data['message']= $Error;
}
else if($DRTypeRecID==1 && $CallTypeRecID=='')
{
    $Error = "Select Call Type";
    $data['status']	= "Error";
    $data['message']= $Error;
}
else if($CallTypeRecID==2 && $Colleague1RecID=='')
{
    $Error = "Select Colleague 1 Name";
    $data['status']	= "Error";
    $data['message']= $Error;
}
else if($DRTypeRecID==6 && $HeaderRemark=='')
{
    $Error = "Enter Remark ";
    $data['status']	= "Error";
    $data['message']= $Error;
}
else
{
    if($DRRecID>0 && $DRRecID!='')
    {
        $CheckRecID = $DRRecID;
        $EmployeeRecIDCheck = $EmployeeRecID;
    }
    else
    {
        $CheckRecID = -1;
        $EmployeeRecIDCheck = $LoggedInUser;
    }
    //Check if valid entries for Duration. FD-1 HD-2.
    $CheckNoOfEntryQry = $pdo->prepare("SELECT COUNT(*) AS HDCount,DurationRecID,RecID 
                                            FROM daily_report_header 
                                            WHERE DailyReportDate=:DailyReportDate AND RecID!=:RecID
                                            AND EmployeeRecID=:EmployeeRecID");
    $CheckNoOfEntryQry->bindValue('DailyReportDate',$DailyReportDate);
    $CheckNoOfEntryQry->bindValue('RecID',$CheckRecID);
    $CheckNoOfEntryQry->bindValue('EmployeeRecID',$EmployeeRecIDCheck);
    $CheckNoOfEntryQry->execute();
    $CheckNoOfEntryQryDS = $CheckNoOfEntryQry->fetch();
    $HDCount             = $CheckNoOfEntryQryDS['HDCount'];
    $checkDurationRecID  = $CheckNoOfEntryQryDS['DurationRecID'];
    
    if($checkDurationRecID==1 && $HDCount==1)
    {
        $Error = "Entry for selected DR Date already present";
        $data['status']	= "Error";
        $data['message']= $Error;
    }
    else if($checkDurationRecID==2 && $HDCount==2)
    {
        $Error = "Entry for selected DR Date already present";
        $data['status']	= "Error";
        $data['message']= $Error;
    }
    else if($checkDurationRecID==2 && $HDCount==1 && $checkDurationRecID!=$DurationRecID)
    {
        $Error = "Entry for selected DR Date already present";
        $data['status']	= "Error";
        $data['message']= $Error;
    }
    else
    {
        if($Vmode=='insert')
        {
            try
            {
                 $InsertQry = $pdo->prepare("INSERT INTO daily_report_header(EmployeeRecID,DailyReportDate,DurationRecID,DRTypeRecID,
                                                        CallTypeRecID,Colleague1RecID,Colleague2RecID,Colleague3RecID,IsJointCall,JointCallRecID,HeaderRemark,
                                                        DistributorRecID1,DistributorRecID2,DistributorRecID3)
                                                        VALUES(:EmployeeRecID,:DailyReportDate,:DurationRecID,:DRTypeRecID,:CallTypeRecID,
                                                        :Colleague1RecID,:Colleague2RecID,:Colleague3RecID,:IsJointCall,:JointCallRecID,:HeaderRemark,
                                                        :DistributorRecID1,:DistributorRecID2,:DistributorRecID3)");
                        $InsertQry->bindValue('EmployeeRecID',$LoggedInUser);
                        $InsertQry->bindValue('DailyReportDate',$DailyReportDate);
                        $InsertQry->bindValue('DurationRecID',$DurationRecID);
                        $InsertQry->bindValue('DRTypeRecID',$DRTypeRecID);
                        $InsertQry->bindValue('CallTypeRecID',$CallTypeRecID);
                        $InsertQry->bindValue('Colleague1RecID',$Colleague1RecID);
                        $InsertQry->bindValue('Colleague2RecID',$Colleague2RecID);
                        $InsertQry->bindValue('Colleague3RecID',$Colleague3RecID);
                        $InsertQry->bindValue('IsJointCall',$CopyChildFlag);
                        $InsertQry->bindValue('JointCallRecID',$CopyChildFromRecID);
                        $InsertQry->bindValue('HeaderRemark',$HeaderRemark);
                        $InsertQry->bindValue('DistributorRecID1',$DistributorRecID1);
                        $InsertQry->bindValue('DistributorRecID2',$DistributorRecID2);
                        $InsertQry->bindValue('DistributorRecID3',$DistributorRecID3);
                        $InsertQry->execute();

                        $DRRecID = $pdo->LastInsertId();

                $data['status']	= "Success";
                $data['message']= "Record Entered Succesfully.";
                $data['DRRecID']	= $DRRecID;
            }
            catch (Exception $e)
            {
                $data['status']	= "Error";
                $data['message']= $e->getMessage();
            }
        }
        else if($Vmode=='update')
        {
            try
            {
                $UpdateQry = $pdo->prepare("UPDATE daily_report_header SET DailyReportDate=:DailyReportDate,DurationRecID=:DurationRecID,
                                                        DRTypeRecID=:DRTypeRecID,CallTypeRecID=:CallTypeRecID,Colleague1RecID=:Colleague1RecID,
                                                        Colleague2RecID=:Colleague2RecID,Colleague3RecID=:Colleague3RecID,
                                                        TmpUpdatedUser=:TmpUpdatedUser,IsJointCall=:IsJointCall,JointCallRecID=:JointCallRecID,HeaderRemark=:HeaderRemark,
                                                        DistributorRecID1=:DistributorRecID1,DistributorRecID2=:DistributorRecID2,DistributorRecID3=:DistributorRecID3
                                                        WHERE RecID=:RecID");
                        $UpdateQry->bindValue('DailyReportDate',$DailyReportDate);
                        $UpdateQry->bindValue('DurationRecID',$DurationRecID);
                        $UpdateQry->bindValue('DRTypeRecID',$DRTypeRecID);
                        $UpdateQry->bindValue('CallTypeRecID',$CallTypeRecID);
                        $UpdateQry->bindValue('Colleague1RecID',$Colleague1RecID);
                        $UpdateQry->bindValue('Colleague2RecID',$Colleague2RecID);
                        $UpdateQry->bindValue('Colleague3RecID',$Colleague3RecID);
                        $UpdateQry->bindValue('TmpUpdatedUser',$LoggedInUser);
                        $UpdateQry->bindValue('IsJointCall',$CopyChildFlag);
                        $UpdateQry->bindValue('JointCallRecID',$CopyChildFromRecID);
                        $UpdateQry->bindValue('HeaderRemark',$HeaderRemark);
                        $UpdateQry->bindValue('DistributorRecID1',$DistributorRecID1);
                        $UpdateQry->bindValue('DistributorRecID2',$DistributorRecID2);
                        $UpdateQry->bindValue('DistributorRecID3',$DistributorRecID3);
                        $UpdateQry->bindValue('RecID',$DRRecID);
                        $UpdateQry->execute();

                $data['status']	= "Success";
                $data['message']= "Record Updated Succesfully.";
                $data['DRRecID']	= $DRRecID;
            }
            catch (Exception $e)
            {
                $data['status']	= "Error";
                $data['message']= $e->getMessage();
            }
        }
     
        if($CallTypeRecID==2 ) //&& $deletechild==1
        {
            $Deletechild = $pdo->prepare("DELETE FROM daily_report_child WHERE DRHeaderRecID=:DRHeaderRecID");
            $Deletechild->bindValue('DRHeaderRecID',$DRRecID);
            $Deletechild->execute();

            if($CopyChildFromRecID>0)
            {
                $CopyChildQry = $pdo->prepare("INSERT INTO daily_report_child(DRHeaderRecID,CustomerRecID,ProductSegmentRecID,ProductRecID,
                                                    Department,PersonContacted1,PersonContacted1PhoneNo,PersonContacted1EmailID,
                                                    PersonContacted2,PersonContacted2PhoneNo,PersonContacted2EmailID,PersonContacted3,PersonContacted3PhoneNo,
                                                    PersonContacted3EmailID,SampleProvided,Remark) 
                                                    SELECT :CurrentHeaderID,CustomerRecID,ProductSegmentRecID,ProductRecID,
                                                    Department,PersonContacted1,PersonContacted1PhoneNo,PersonContacted1EmailID,
                                                    PersonContacted2,PersonContacted2PhoneNo,PersonContacted2EmailID,PersonContacted3,PersonContacted3PhoneNo,
                                                    PersonContacted3EmailID,SampleProvided,Remark
                                                    FROM daily_report_child
                                                    WHERE DRHeaderRecID=:CopyChildFromRecID");
                $CopyChildQry->bindValue('CurrentHeaderID',$DRRecID);
                $CopyChildQry->bindValue('CopyChildFromRecID',$CopyChildFromRecID);
                $CopyChildQry->execute();
            }
        } 
    }
}
//------------------------------------------------------------------------------------------------------------------------------------------------

	


$arrData[] = $data;   
echo (json_encode($arrData));

$pdo 	= Database::disconnect();
?>