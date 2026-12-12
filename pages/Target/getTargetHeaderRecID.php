<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';



$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();

$CurrentYear=date("Y");


$arrCus[] = $data;

$CheckFinYearRecID = $pdo->prepare("SELECT *
									FROM fin_year 
									WHERE FinYear=:CurrentYear ");

	$CheckFinYearRecID->bindValue('CurrentYear',$CurrentYear);
	$CheckFinYearRecID->execute();
	$CheckFinYearRecIDDS 	= $CheckFinYearRecID->fetch();
	$FinYearRecID 					= $CheckFinYearRecIDDS['RecID'];
	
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
			$InsertHeader = $pdo->prepare("INSERT INTO targetheader(YearRecID,RegionRecID,TerritoryRecID,HQRecID)
												VALUES(:FinYearRecID,:RegionRecID,:TerritoryRecID,:HeadquarterRecID)");
			$InsertHeader->bindValue('FinYearRecID',$FinYearRecID);
			$InsertHeader->bindValue('RegionRecID',$LogInRegionRecID);
			$InsertHeader->bindValue('TerritoryRecID',$LogInTerritoryRecID);
			$InsertHeader->bindValue('HeadquarterRecID',$LogInRegionTerritoryHQRecID);
			
			$InsertHeader->execute();
			
			$TargetRecID = $pdo->lastInsertId();
			$data['TargetRecID']			=$TargetRecID;
			
		
			$arrCus[] = $data;
	
			
		

echo (json_encode($arrCus));
?>