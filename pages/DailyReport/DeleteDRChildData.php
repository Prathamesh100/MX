<?php
//Created By Tejasvi 

include '../../common/global.php';
include '../../common/globalrights.php';
$pdo = Database::connect();

$data 		= array();
$arrV	 	= array();
$arrData	= array();

$ErrAdd 	= $ErrEdit = '';
$ErrorP     = '';

$TabIssueErr  = '';
$Tabissueedit = 0;


$VId					= $_POST['VId'];
$DRRecID				= $_POST['DRRecID'];
$childRecID				= $_POST['childRecID'];


try
{
    $DelProductsQry = $pdo->prepare("DELETE FROM daily_report_child WHERE DRHeaderRecID=:DRHeaderRecID AND RecID=:RecID");
    $DelProductsQry->bindValue('DRHeaderRecID',$DRRecID);
    $DelProductsQry->bindValue('RecID',$childRecID);
    $DelProductsQry->execute();

    $data['status']	= "Success";
    $data['message']= "Record Deleted Succesfully.";
}
catch (Exception $e)
{
    $data['status']	= "Error";
    $data['message']= $e->getMessage();
}
    

//------------------------------------------------------------------------------------------------------------------------------------------------

	


$arrData[] = $data;   
echo (json_encode($arrData));

$pdo 	= Database::disconnect();
?>