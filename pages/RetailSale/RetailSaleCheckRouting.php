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

$RetailSaleRecID 	= $_GET['RetailSaleRecID'];
$Edit				= $_GET['Edit'];
$BtnType			= $_GET['BtnType'];

$CurrentDate		= date('Y-m-d');

$AddedOnDateTime = date('Y-m-d H:i:s');



	$CheckOpenTrsFrLogInHQ = $pdo->prepare("SELECT COUNT(*) AS OpenRec
												FROM retail_sale_header rswc
												WHERE SORecID=:LoggedInUser
												AND (Post=0 AND NoChildPost=0)");
	$CheckOpenTrsFrLogInHQ->bindValue('LoggedInUser',$LoggedInUser);
	$CheckOpenTrsFrLogInHQ->execute();
	$CheckOpenTrsFrLogInHQDS 	= $CheckOpenTrsFrLogInHQ->fetch();
	$OpenRec 					= $CheckOpenTrsFrLogInHQDS['OpenRec'];




//Log in user details
$CheckLoggedInUserDetails = $pdo->prepare("SELECT EmployeeRecID,RegionRecID,TerritoryRecID,RegionTerritoryHQRecID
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


//Check if Trs Created for logged in users HQ.
$CheckLoggedInUserHQTrsCount = $pdo->prepare("SELECT COUNT(*) AS TotalLogInHQTrs, MAX(FinYearMonthRecID) AS MAXMonthRecID
												FROM retail_sale_header rsh 
												WHERE SORecID=:loggedInUser");
$CheckLoggedInUserHQTrsCount->bindValue('loggedInUser',$LoggedInUser);
$CheckLoggedInUserHQTrsCount->execute();
$CheckLoggedInUserHQTrsCountDS 	= $CheckLoggedInUserHQTrsCount->fetch();
$TotalLogInHQTrs				= $CheckLoggedInUserHQTrsCountDS['TotalLogInHQTrs'];
$MAXMonthRecID					= $CheckLoggedInUserHQTrsCountDS['MAXMonthRecID'];

if($TotalLogInHQTrs>0)//Record Present
{
	//Fetch Max Month details
	$SelectMaxMonthDetails = $pdo->prepare("SELECT MonthCode FROM fin_year_month WHERE RecID=:RecID");
	$SelectMaxMonthDetails->bindValue('RecID',$MAXMonthRecID);
	$SelectMaxMonthDetails->execute();
	$SelectMaxMonthDetailsDS 	= $SelectMaxMonthDetails->fetch();
	$MaxMonthCode				= $SelectMaxMonthDetailsDS['MonthCode'];
	
	 $MaxMonthArr 		= explode('/',$MaxMonthCode);
	 $NextMonthCode2 	= $MaxMonthArr[1]+1;
	 $NextMonthCode2 	= str_pad($NextMonthCode2,2,0,STR_PAD_LEFT);
	 
	 if($NextMonthCode2>12)
	 {
	 	$NextMonthCode2 	= '01';
		$NextMonthCode1 	= $MaxMonthArr[0]+1;
		$NextMonthFullCode 	= $NextMonthCode1.'/'.$NextMonthCode2;
	 }
	 else
	 {
	 	$NextMonthFullCode 	= $MaxMonthArr[0].'/'.$NextMonthCode2;
	 }
	 
	 //Fetch Next month details
	 $SelectNextMonthDetails = $pdo->prepare("SELECT RecID,FromDate FROM fin_year_month WHERE MonthCode=:MonthCode");
	 $SelectNextMonthDetails->bindValue('MonthCode',$NextMonthFullCode);
	 $SelectNextMonthDetails->execute();
	 $SelectNextMonthDetailsDS 	= $SelectNextMonthDetails->fetch();
	 $NextMonthRecID 			= $SelectNextMonthDetailsDS['RecID'];
	 $NextMonthFromDate			= $SelectNextMonthDetailsDS['FromDate'];
	
	if($NextMonthRecID=='' || $NextMonthRecID==NULL)
	{
		if(!headers_sent())	
		{
			header("Location:RetailSaleErrorPage.php?ErrorType=1");
		}
		else
		{
			echo "<script>window.location.href='RetailSaleErrorPage.php?ErrorType=1';</script>";
		}
	}
	else if($NextMonthFromDate>$CurrentDate)
	{
		if(!headers_sent())	
		{
			header("Location:RetailSaleErrorPage.php?ErrorType=2");
		}
		else
		{
			echo "<script>window.location.href='RetailSaleErrorPage.php?ErrorType=2';</script>";
		}
	}
	else
	{
		if($OpenRec<=0)
		{

			//For next month of Max Month in header, Create Header record and route to child screen
			$InsertHeader = $pdo->prepare("INSERT INTO retail_sale_header(FinYearMonthRecID,RegionRecID,TerritoryRecID,HeadquarterRecID,SORecID,
											AddedOnDateTime,AddedByUserRecID)
												VALUES(:FinYearMonthRecID,:RegionRecID,:TerritoryRecID,:HeadquarterRecID,:SORecID,:AddedOnDateTime,:AddedByUserRecID)");
			$InsertHeader->bindValue('FinYearMonthRecID',$NextMonthRecID);
			$InsertHeader->bindValue('RegionRecID',$LogInRegionRecID);
			$InsertHeader->bindValue('TerritoryRecID',$LogInTerritoryRecID);
			$InsertHeader->bindValue('HeadquarterRecID',$LogInRegionTerritoryHQRecID);
			$InsertHeader->bindValue('SORecID',$LoggedInUser);
			$InsertHeader->bindValue('AddedOnDateTime',$AddedOnDateTime);
			$InsertHeader->bindValue('AddedByUserRecID',$LoggedInUser);
			$InsertHeader->execute();
			
			$RetailSaleRecID = $pdo->lastInsertId();
			
			if(!headers_sent())	
			{
				header("Location:RetailSaleChild.php?RetailSaleRecID=$RetailSaleRecID&Edit=$Edit&BtnType=$BtnType");
			}
			else
			{
				echo "<script>window.location.href='RetailSaleChild.php?RetailSaleRecID=$RetailSaleRecID&Edit=$Edit&BtnType=$BtnType';</script>";
			}
		}
		else
		{
			
			if(!headers_sent())	
			{
				header("Location:RetailSaleView.php");
			}
			else
			{
				echo "<script>window.location.href='RetailSaleView.php';</script>";
			}
		}
	}
}
else
{
	if(!headers_sent())	
	{
		header("Location:RetailSaleNew.php?RetailSaleRecID=$RetailSaleRecID&Edit=$Edit&BtnType=$BtnType");
	}
	else
	{
		echo "<script>window.location.href='RetailSaleNew.php?RetailSaleRecID=$RetailSaleRecID&Edit=$Edit&BtnType=$BtnType';</script>";
	}
}
?>