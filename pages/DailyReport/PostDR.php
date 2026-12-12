<?php
//Created By Tejasvi 

include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

$data 		= array();
$arrV	 	= array();
$arrData	= array();

$DRRecID					= $_POST['DRRecID'];
$ChildPresentHdn			= $_POST['ChildPresentHdn'];
$ChildApplicableHdn			= $_POST['ChildApplicableHdn'];

if($ChildApplicableHdn==1 && $ChildPresentHdn==0)
{
    $data['status']	= "Error";
    $data['message']= "Products Not entered";
}
else
{
    try
    {
        $PostQry = $pdo->prepare("UPDATE daily_report_header SET Post=1,PostedByUserRecID=:PostedByUserRecID 
                                    WHERE RecID=:RecID");
        $PostQry->bindValue('PostedByUserRecID',$LoggedInUser);
        $PostQry->bindValue('RecID',$DRRecID);
        $PostQry->execute();

        $data['status']	= "Success";
        $data['message']= "Record Posted Succesfully.";
    }
    catch(Exception $e)
    {
        $data['status']	= "Error";
        $data['message']= "Something went wrong";//$e->getMessage();
    }
}


$arrData[] = $data;   
echo (json_encode($arrData));

$pdo 	= Database::disconnect();
?>