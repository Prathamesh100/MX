<?php
//Created By Tejasvi 

include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

$data 		= array();
$arrV	 	= array();
$arrData	= array();

$DRRecID	= $_POST['DRRecID'];
$isjointcall= $_POST['isjointcall'];


// if colleague entry present for this record, delete colleague entry
if($isjointcall==1)
{
    $DeleteColleagueChildEntryQry = $pdo->prepare("DELETE FROM daily_report_child 
                                                        WHERE DRHeaderRecID IN (SELECT RecID FROM daily_report_header WHERE JointCallRecID=:JointCallRecID)");
    $DeleteColleagueChildEntryQry->bindValue('JointCallRecID',$DRRecID);
    $DeleteColleagueChildEntryQry->execute();
    
    $DeleteColleagueHeaderEntryQry = $pdo->prepare("DELETE FROM daily_report_header WHERE JointCallRecID=:JointCallRecID");
    $DeleteColleagueHeaderEntryQry->bindValue('JointCallRecID',$DRRecID);
    $DeleteColleagueHeaderEntryQry->execute();
}

try
{
    $PostQry = $pdo->prepare("UPDATE daily_report_header SET Post=0,PostedByUserRecID=0,PostedDateTime='0000-00-00 00:00:00'
                                WHERE RecID=:RecID");
    $PostQry->bindValue('RecID',$DRRecID);
    $PostQry->execute();
    
    $UnpostLogEntryQry = $pdo->prepare("INSERT INTO daily_report_unpostlog(DRHeaderRecID,UnpostDoneByUserRecID,WasJointCall) 
                                            VALUES(:DRHeaderRecID,:UnpostDoneByUserRecID,:WasJointCall)");
    $UnpostLogEntryQry->bindValue('DRHeaderRecID',$DRRecID);
    $UnpostLogEntryQry->bindValue('UnpostDoneByUserRecID',$LoggedInUser);
    $UnpostLogEntryQry->bindValue('WasJointCall',$isjointcall);
    $UnpostLogEntryQry->execute();

    $data['status']	= "Success";
    $data['message']= "Record Unposted Succesfully.";
}
catch(Exception $e)
{
    $data['status']	= "Error";
    $data['message']= "Something went wrong";//$e->getMessage();
}



$arrData[] = $data;   
echo (json_encode($arrData));

$pdo 	= Database::disconnect();
?>