<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');

if($RetailSaleTAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$TargetRecID 	= $_GET['TargetRecID'];
$Edit				= $_GET['Edit'];
$BtnType			= $_GET['BtnType'];

$CurrentYear=date("Y");
$CurrentDate		= date('Y-m-d');

$AddedOnDateTime = date('Y-m-d H:i:s');



$CheckFinYearRecID = $pdo->prepare("SELECT *
									FROM fin_year 
									WHERE FinYear=:CurrentYear ");

	$CheckFinYearRecID->bindValue('CurrentYear',$CurrentYear);
	$CheckFinYearRecID->execute();
	$CheckFinYearRecIDDS 	= $CheckFinYearRecID->fetch();
	$FinYearRecID 					= $CheckFinYearRecIDDS['RecID'];
	
$CheckLoggedInUserDetails = $pdo->prepare("SELECT EmployeeRecID,RegionRecID,TerritoryRecID,RegionTerritoryHQRecID,e.DesignationRecID
											FROM user u 
											LEFT JOIN employee e ON e.RecID=u.EmployeeRecID
											LEFT JOIN designation d ON d.RecID=e.DesignationRecID
											WHERE u.RecID=:loggedInUser");
$CheckLoggedInUserDetails->bindValue('loggedInUser',$LoggedInUser);
$CheckLoggedInUserDetails->execute();
$CheckLoggedInUserDetailsDS 	= $CheckLoggedInUserDetails->fetch();
$LogInRegionRecID				= $CheckLoggedInUserDetailsDS['RegionRecID'];
$LogInTerritoryRecID			= $CheckLoggedInUserDetailsDS['TerritoryRecID'];
$LogInRegionTerritoryHQRecID	= $CheckLoggedInUserDetailsDS['RegionTerritoryHQRecID'];
$LogInDesignationRecID			= $CheckLoggedInUserDetailsDS['DesignationRecID'];
	
	
		 
		 
		 
		 
		 
		 /////////////////////////////////////////////////////
		  $InserProductSegmenttxt=" INSERT INTO productsegmenttemp(ProductSegment,ProductSegmentRecID,Alias)
										SELECT ProductSegment,RecID,ProductSegmentAlias
										FROM productsegment 
										WHERE RecID NOT IN (SELECT ProductSegmentRecID FROM productsegmenttemp) ";
		  $InsertIntoProductSegment = $pdo->prepare($InserProductSegmenttxt);  
		  $InsertIntoProductSegment->execute();
		  
		  $UpdateQryTxt="UPDATE productsegmenttemp tct
						INNER JOIN (
						SELECT tc.RecID,tc.ProductSegmentAlias FROM productsegment tc
						) X ON X.RecID=tct.ProductSegmentRecID
						SET tct.Alias=X.ProductSegmentAlias ";
		 $UpdateQry = $pdo->prepare($UpdateQryTxt);
		 $UpdateQry->execute();
		////////////////////////////////////////////////////////
		
		
			//For next month of Max Month in header, Create Header record and route to child screen
			if($Edit=='' && $LogInDesignationRecID!=5)
			{
				$InsertHeader = $pdo->prepare("INSERT INTO targetheader(YearRecID,RegionRecID,TerritoryRecID,HQRecID)
													VALUES(:FinYearRecID,:RegionRecID,:TerritoryRecID,:HeadquarterRecID)");
				$InsertHeader->bindValue('FinYearRecID',$FinYearRecID);
				$InsertHeader->bindValue('RegionRecID',$LogInRegionRecID);
				$InsertHeader->bindValue('TerritoryRecID',$LogInTerritoryRecID);
				$InsertHeader->bindValue('HeadquarterRecID',$LogInRegionTerritoryHQRecID);
				
				$InsertHeader->execute();
				
				$TargetRecID = $pdo->lastInsertId();
			}
			if(!headers_sent())	
			{
				header("Location:TargetChild.php?TargetRecID=$TargetRecID&Edit=$Edit&BtnType=$BtnType");
			}
			else
			{
				echo "<script>window.location.href='TargetChild.php?TargetRecID=$TargetRecID&Edit=$Edit&BtnType=$BtnType';</script>";
			}
	
	

?>