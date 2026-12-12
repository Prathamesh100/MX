<?php
/*------------------------------------------------------------------------------------------------------------------------------------------
Sr.No.	Date 			Changed By 		Description
--------------------------------------------------------------------------------------------------------------------------------------------*/
$TruncateErrTableQry = "DELETE FROM customer_error WHERE UserRecID=:LoggedInUser";
$TET = $pdo->prepare($TruncateErrTableQry);
$TET->bindValue('LoggedInUser',$LoggedInUser);
$TET->execute();

$TruncateErr1TableQry = "DELETE FROM customer_temp WHERE UserRecID=$LoggedInUser";
$TET1 = $pdo->prepare($TruncateErr1TableQry);
$TET1->execute();

$SelectEmpDetailNew	= $pdo->prepare("SELECT d.RecID as DesignationRecID,d.Designation,d.RegionApplicable,d.TerritoryApplicable,
										d.HeadquarterApplicable,r.RegionName,t.TerritoryName,hq.RegionTerritoryHQName,r.RecID AS RegionRecID,
										t.RecID AS TerritoryRecID, hq.RecID AS RegionTerritoryHQRecID,EmployeeName,r.RegionName,e.RecID AS EmployeeRecID
										FROM employee e 
										LEFT JOIN designation d ON d.RecID= e.DesignationRecID
										LEFT JOIN region r ON r.RecID=e.RegionRecID
										LEFT JOIN region_territory t ON t.RecID=e.TerritoryRecID
										LEFT JOIN region_territory_hq hq ON hq.RecID=e.RegionTerritoryHQRecID
										LEFT JOIN user u ON u.EmployeeRecID=e.RecID
										
										WHERE u.RecID=$LoggedInUser");
$SelectEmpDetailNew->execute();
$SelectEmpDetailNewDS		= $SelectEmpDetailNew->fetch();
$DesignationRecID		= $SelectEmpDetailNewDS['DesignationRecID'];
$Designation			= $SelectEmpDetailNewDS['Designation'];
$RegionApplicable		= $SelectEmpDetailNewDS['RegionApplicable'];
$TerritoryApplicable	= $SelectEmpDetailNewDS['TerritoryApplicable'];
$HeadquarterApplicable	= $SelectEmpDetailNewDS['HeadquarterApplicable'];
$TerritoryName			= $SelectEmpDetailNewDS['TerritoryName'];
$RegionTerritoryHQName	= $SelectEmpDetailNewDS['RegionTerritoryHQName'];
$RegionRecID			= $SelectEmpDetailNewDS['RegionRecID'];
$TerritoryRecID			= $SelectEmpDetailNewDS['TerritoryRecID'];
$HeadquarterRecID		= $SelectEmpDetailNewDS['RegionTerritoryHQRecID'];
$EmployeeName			= $SelectEmpDetailNewDS['EmployeeName'];
$EmployeeRecID			= $SelectEmpDetailNewDS['EmployeeRecID'];
$RegionName				= $SelectEmpDetailNewDS['RegionName'];

$CSVDataArray=file($TMPFilePath);
$Count=0;
$ErrorLogArray=[];
foreach($CSVDataArray as $filearray)
{
	$Count++;
}
$CountRows = $Count-1;


function InsertError($CSVRowNo,$Error,$LoggedInUser)
{
	$pdo = Database::connect();
	$InsertError = "INSERT INTO customer_error(CSVRowNo,Error,UserRecID)
						VALUES(:CSVRowNo,:Error,:LoggedInUser)";
	$IE = $pdo->prepare($InsertError);
	$IE->bindValue('CSVRowNo',$CSVRowNo);
	$IE->bindValue('Error',$Error);
	$IE->bindValue('LoggedInUser',$LoggedInUser);
	$IE->execute();
}

function DownloadErrorFile($LoggedInUser)
{
	$pdo = Database::connect();
	$SelectError = "SELECT CSVRowNo AS 'ROW NO.',Error AS 'ERROR'
						FROM customer_error WHERE UserRecID= $LoggedInUser ";

	$SE = $pdo->prepare($SelectError);

	$SE->execute();
	
	$SelectErrorCount = "SELECT Count(*) AS ErrorCount FROM customer_error WHERE UserRecID=$LoggedInUser ";
	$SErr = $pdo->prepare($SelectErrorCount);
	$SErr->execute();
	$SErrDS	= $SErr->fetch();
	$SErowCount 	= $SErrDS['ErrorCount'];
	$SEcolumnCount 	= 2;
	
	$output='';
	$output.=',';
	$output.="ERROR LOG";
	$output.="\n\n";
	
	// Get The Field Name
	$output .="SR.NO.,";
	for ($i = 0; $i < $SEcolumnCount; $i++)
	{
		$heading = $SE->getColumnMeta($i);
		$output .= '"'.$heading['name'].'",';
	}
	$output .="\n";
	
	// Get Records from the table
	for($j=0; $j<$SErowCount; $j++)
	{
		$output.=($j+1).",";
		$row = $SE->fetch();												   										   
		for ($i = 0; $i < $SEcolumnCount; $i++) 
		{
			if(($i==0) && ($row["$i"]==0))//row no
			{
				$output .=' - ,';
			}
			else
			{
				$output .='"'.$row["$i"].'",';
			}	
		}
		$output .="\n";	
	}
	
	$datetime=date("Y-m-d His");	
	//Generate CSV file											 
	$filename = "Customer_Error_Log".$datetime.".csv";
	file_put_contents("../../UPLOADS/Customer/ERROR_LOGS/" . $filename,$output);
	$FilePath1='../../UPLOADS/Customer/ERROR_LOGS/'.$filename;
	header("Location:$FilePath1");
	unlink($TMPFilePath);
}

$CheckOtherErr = 1;
$EachLine 	= $CSVDataArray[0];
$Arr		= explode(",",$EachLine);
$numcols 	= count($Arr); //Header Row

if($numcols!=6)
{
	$CheckOtherErr = 0;
	$CSVRowNo 					= '-';
	$Error 						= 'Invalid No. Of Columns';
	
	InsertError($CSVRowNo,$Error,$LoggedInUser);
	
	DownloadErrorFile($LoggedInUser);
}


if($CheckOtherErr==1)
{
	foreach($CSVDataArray as $EachLine)//Check this before adding or deleting columns in csv file.
	{ 
		list($CustomerName[],$Region[],$Territory[],$Headquarter[],$CustomerSegment[],$SubSegment[]) = explode(",",$EachLine);
	}

	
	if(strtoupper(trim($CustomerName[0]))!=strtoupper('CustomerName') || strtoupper(trim($Region[0]))!=strtoupper('Region') || strtoupper(trim($Territory[0]))!=strtoupper('Territory') || strtoupper(trim($Headquarter[0]))!=strtoupper('Headquarter') || strtoupper(trim($CustomerSegment[0]))!=strtoupper('CustomerSegment') || strtoupper(trim($SubSegment[0]))!=strtoupper('SubSegment'))
	{
		$CSVRowNo 					= '1';
		$Error 						= 'Invalid Column Header';
	
		InsertError($CSVRowNo,$Error,$LoggedInUser);
	}
	
	
	//Less than 2 rows present
	if($CountRows<1)
	{
		$CSVRowNo 					= '0';
		$Error 						= 'No Records Present';

		InsertError($CSVRowNo,$Error,$LoggedInUser);
	}
}

//*************************************************************
//Check for errors
$CheckErrors = "SELECT COUNT(*) AS CountErr FROM customer_error WHERE UserRecID=$LoggedInUser ";
$CE = $pdo->prepare($CheckErrors);
$CE->execute();
$CEDS		= $CE->fetch();
$CECount 	= $CEDS['CountErr'];

if($CECount>0)//1st If start
{
	DownloadErrorFile($LoggedInUser);
}
else //1st else If
{
	//CSV data is correct. 
	$TruncateErrTableQry = "DELETE FROM customer_error WHERE UserRecID=$LoggedInUser ";
	$TET = $pdo->prepare($TruncateErrTableQry);
	$TET->execute();
	
	//Insert data into dummy table for validations
	$csv_file = $TMPFilePath;
	
	$CsvFilepath = $filelocation.$NextPgUpPath;
	
	$UploadDataQueryTxt = "SET @position :=1; 
						   LOAD DATA LOCAL INFILE '$CsvFilepath' INTO TABLE customer_temp		
							   FIELDS TERMINATED BY ',' 
							   OPTIONALLY ENCLOSED BY '\"'
							   LINES TERMINATED BY '\r\n' 							   
							   IGNORE 1 LINES(CustomerName,Region,Territory,Headquarter,CustomerSegment,SubSegment)
							   SET RowNo=(@position := @position + 1),CSVFilePath=:FilePath,UserRecID=:LoggedInUser";
	
		
	$seq = $pdo->prepare($UploadDataQueryTxt);
	$seq->bindValue('FilePath',$NextPgUpPath);
	$seq->bindValue('LoggedInUser',$LoggedInUser);
	$seq->execute();
	$seq->closeCursor();
	
	//Update Region RecID in Tmp table
	$UpdateRegionRecIDInTmp	= $pdo->prepare("UPDATE customer_temp dt
												INNER JOIN
												(
													SELECT RecID,RegionName FROM region
												) X ON X.RegionName=dt.Region
												SET dt.RegionRecID=X.RecID");
	$UpdateRegionRecIDInTmp->execute();
	
	//Update Territory RecID in Tmp table
	$UpdateTerritoryRecIDInTmp	= $pdo->prepare("UPDATE customer_temp dt
												INNER JOIN
												(
													SELECT RecID,RegionRecID,TerritoryName
															FROM region_territory
													)X ON X.TerritoryName=dt.Territory
													AND X.RegionRecID=dt.RegionRecID
													SET dt.TerritoryRecID=X.RecID
													WHERE dt.Territory=X.TerritoryName
													AND dt.RegionRecID=X.RegionRecID");
	$UpdateTerritoryRecIDInTmp->execute();
	
	
	//Update Headquarter RecID in Tmp table
	$UpdateHeadquarterRecIDInTmp	= $pdo->prepare("UPDATE customer_temp dt
												INNER JOIN
												(
													SELECT RecID,RegionTerritoryHQName FROM region_territory_hq
												) X ON X.RegionTerritoryHQName=dt.Headquarter
												INNER JOIN
												(
													SELECT RecID FROM region
												) Y ON Y.RecID=dt.RegionRecID
												INNER JOIN
												(
													SELECT RecID FROM region_territory
												) Z ON Z.RecID=dt.TerritoryRecID
												SET dt.HeadquarterRecID=X.RecID");
	$UpdateHeadquarterRecIDInTmp->execute();
	
	
	//Update Customer Segment RecID in Tmp table
		$UpdateSubSegmentRecIDInTmp	= $pdo->prepare("UPDATE customer_temp dt
												INNER JOIN
												(
													SELECT RecID,CustomerSegment FROM customer_segment
												) X ON X.CustomerSegment=dt.CustomerSegment
												SET dt.CustomerSegmentRecID=X.RecID");
	$UpdateSubSegmentRecIDInTmp->execute();
	
	
	//Update Sub Segment RecID in Tmp table
	$UpdateCustSegmentRecIDInTmp	= $pdo->prepare("UPDATE customer_temp dt
												INNER JOIN
												(
													SELECT RecID,CustomerSubSegmentName FROM customer_sub_segment
												) X ON X.CustomerSubSegmentName=dt.SubSegment
												SET dt.SubSegmentRecID=X.RecID");
	$UpdateCustSegmentRecIDInTmp->execute();
	
	//Validation

//------------------------------------------------------------------------------------------------------------------------------------------------------------------
	//1. Customer Name
	//a) Cannot be blank
	$CheckCustNameIfBlank = $pdo->prepare("INSERT INTO customer_error(CSVRowNo,Error,UserRecID)
												SELECT RowNo,'Customer Name is blank',UserRecID 
												FROM customer_temp 
												WHERE CustomerName='' AND UserRecID=$LoggedInUser ");
	$CheckCustNameIfBlank->execute();
	
	//b) Alphabets and special char
	/*
	$CheckCustNameInputChar = $pdo->prepare("INSERT INTO customer_error(CSVRowNo,Error,UserRecID)
												SELECT RowNo,'Only alphanumeric and (- & ( _ | / . ) characters allowed in Customer Name',UserRecID 
												FROM customer_temp 
												WHERE CustomerName!='' AND UserRecID=$LoggedInUser AND CustomerName NOT REGEXP '^[a-zA-Z0-9 & _ | / . -( )]*$'");
	$CheckCustNameInputChar->execute();
	*/
	//c) duplicate customer name 
	$DuplicateCustomerName = $pdo->prepare("INSERT INTO customer_error(CSVRowNo,Error,UserRecID)
										SELECT RowNo,'Customer Name Already Present for that region',UserRecID
											FROM customer_temp
											WHERE RTRIM(LTRIM(CustomerName)) IN (SELECT dt.CustomerName FROM customer_temp dt,customer rt
																					WHERE rt.CustomerName=dt.CustomerName AND rt.RegionRecID=dt.RegionRecID AND rt.TerritoryRecID=dt.TerritoryRecID AND rt.RegionTerritoryHQRecID=dt.HeadquarterRecID)");																												
								
									
	$DuplicateCustomerName->execute();
	
	
	
	$DuplicateCustomerName1 = $pdo->prepare("INSERT INTO customer_error(CSVRowNo,Error,UserRecID)
										SELECT RowNo,'Customer Name Already Present',UserRecID
											FROM customer_temp
											GROUP BY CustomerName
											HAVING COUNT(*) > 1");													
														
									
	$DuplicateCustomerName1->execute();
	//------------------------------------------------------------------------------------------------------------------------------------------------------------------
	
	//2. Region
	//a) Cannot be blank
	$CheckRegionIfBlank = $pdo->prepare("INSERT INTO customer_error(CSVRowNo,Error,UserRecID)
												SELECT RowNo,'Region is blank',UserRecID 
												FROM customer_temp 
												WHERE Region='' AND UserRecID=$LoggedInUser ");
	$CheckRegionIfBlank->execute();
	
	//b) Alphabets 
	$CheckRegionInputChar = $pdo->prepare("INSERT INTO customer_error(CSVRowNo,Error,UserRecID)
												SELECT RowNo,'Only alphabets allowed in Region',UserRecID 
												FROM customer_temp 
												WHERE Region!='' AND UserRecID=$LoggedInUser AND Region NOT REGEXP '^[a-zA-Z ]*$'");
	$CheckRegionInputChar->execute();
	
	//c) should be valid from master
	$CheckRegionValidInRegion = $pdo->prepare("INSERT INTO customer_error(CSVRowNo,Error,UserRecID)
													SELECT RowNo,'Invalid Region',UserRecID 
													FROM customer_temp 
													WHERE Region!='' AND UserRecID=$LoggedInUser AND Region NOT IN (SELECT RegionName FROM region)");
	$CheckRegionValidInRegion->execute();
	
	
	//d)
	if($RegionApplicable==1)
	{
		$CheckRegionValidInRegion1 = $pdo->prepare("INSERT INTO customer_error(CSVRowNo,Error,UserRecID)
														SELECT RowNo,'Invalid Region For Logged In User',UserRecID 
														FROM customer_temp 
														WHERE Region!='' AND UserRecID=$LoggedInUser 
														AND RegionRecID NOT IN (SELECT e.RegionRecID FROM employee e
																				LEFT JOIN designation d ON d.RecID=e.DesignationRecID
																				LEFT JOIN user u ON u.EmployeeRecID=e.RecID
																				WHERE d.RegionApplicable=1 AND u.RecID=$LoggedInUser)");
		$CheckRegionValidInRegion1->execute();
	}	//------------------------------------------------------------------------------------------------------------------------------------------------------------------
	
	//3. Territory
	//a) Cannot be blank
	$CheckTerritoryIfBlank = $pdo->prepare("INSERT INTO customer_error(CSVRowNo,Error,UserRecID)
												SELECT RowNo,'Territory is blank',UserRecID 
												FROM customer_temp 
												WHERE Territory='' AND UserRecID=$LoggedInUser");
	$CheckTerritoryIfBlank->execute();
	
	//b) Alphabets
	$CheckTerritoryInputChar = $pdo->prepare("INSERT INTO customer_error(CSVRowNo,Error,UserRecID)
												SELECT RowNo,'Only alphabets allowed in Territory',UserRecID 
												FROM customer_temp 
												WHERE Territory!='' AND UserRecID=$LoggedInUser AND Territory NOT REGEXP '^[a-zA-Z ]*$'");
	$CheckTerritoryInputChar->execute();
	
	//c) Should be valid from master																					
	$CheckTerritoryValidInRegionTerritory = $pdo->prepare("INSERT INTO customer_error(CSVRowNo,Error,UserRecID)
																SELECT RowNo,'Invalid Territory',UserRecID 
																FROM customer_temp 
																WHERE Territory!='' AND UserRecID=$LoggedInUser
																AND RecID NOT IN(SELECT dt.RecID FROM customer_temp dt,region_territory rt
																					WHERE rt.TerritoryName=dt.Territory and rt.RegionRecID=dt.RegionRecID)");																			
	$CheckTerritoryValidInRegionTerritory->execute();
	
	if($TerritoryApplicable==1)
	{
		$CheckValidInTerritory1 = $pdo->prepare("INSERT INTO customer_error(CSVRowNo,Error,UserRecID)
														SELECT RowNo,'Invalid Territory For Logged In User',UserRecID 
														FROM customer_temp 
														WHERE Territory!='' AND UserRecID=$LoggedInUser 
														AND TerritoryRecID NOT IN (SELECT e.TerritoryRecID FROM employee e
																				LEFT JOIN designation d ON d.RecID=e.DesignationRecID
																				LEFT JOIN user u ON u.EmployeeRecID=e.RecID
																				WHERE d.TerritoryApplicable=1 AND u.RecID=$LoggedInUser)");
		$CheckValidInTerritory1->execute();
	}	
	//------------------------------------------------------------------------------------------------------------------------------------------------------------------
	
	//4. Headquarter
	//a) Cannot be blank
	$CheckHeadquarterIfBlank = $pdo->prepare("INSERT INTO customer_error(CSVRowNo,Error,UserRecID)
												SELECT RowNo,'Headquarter is blank',UserRecID 
												FROM customer_temp 
												WHERE Headquarter='' AND UserRecID=$LoggedInUser");
	$CheckHeadquarterIfBlank->execute();
	
	//b) Alphabets
	$CheckHeadquarterInputChar = $pdo->prepare("INSERT INTO customer_error(CSVRowNo,Error,UserRecID)
												SELECT RowNo,'Only alphanumeric allowed in Headquarter',UserRecID 
												FROM customer_temp 
												WHERE Headquarter!='' AND UserRecID=$LoggedInUser AND Headquarter NOT REGEXP '^[a-zA-Z0-9 -]*$'");
	$CheckHeadquarterInputChar->execute();
	
	
	//c) Should be valid from master																					
	$CheckHeadquarterValidInRegionTerritoryHQ = $pdo->prepare("INSERT INTO customer_error(CSVRowNo,Error,UserRecID)
																SELECT RowNo,'Invalid Headquarter',UserRecID 
																FROM customer_temp 
																WHERE Headquarter!='' AND UserRecID=$LoggedInUser
																AND RecID NOT IN(SELECT dt.RecID FROM customer_temp dt,region_territory_hq hq
																WHERE hq.RegionTerritoryHQName=dt.Headquarter and hq.RegionRecID=dt.RegionRecID and hq.RegionTerritoryRecID=dt.TerritoryRecID)");																			
	$CheckHeadquarterValidInRegionTerritoryHQ->execute();
	
	
	if($HeadquarterApplicable==1)
	{
		$CheckValidInTerritory1 = $pdo->prepare("INSERT INTO customer_error(CSVRowNo,Error,UserRecID)
														SELECT RowNo,'Invalid Headquarter For Logged In User',UserRecID 
														FROM customer_temp 
														WHERE Headquarter!='' AND UserRecID=$LoggedInUser 
														AND HeadquarterRecID NOT IN (SELECT e.RegionTerritoryHQRecID FROM employee e
																				LEFT JOIN designation d ON d.RecID=e.DesignationRecID
																				LEFT JOIN user u ON u.EmployeeRecID=e.RecID
																				WHERE d.HeadquarterApplicable=1 AND u.RecID=$LoggedInUser)");
		$CheckValidInTerritory1->execute();
	}	
	//------------------------------------------------------------------------------------------------------------------------------------------------------------------
	//5. Customer Segment
	//a) Cannot be blank
	$CheckCustomerSegmentIfBlank = $pdo->prepare("INSERT INTO customer_error(CSVRowNo,Error,UserRecID)
												SELECT RowNo,'Customer Segment is blank',UserRecID 
												FROM customer_temp 
												WHERE CustomerSegment='' AND UserRecID=$LoggedInUser");
	$CheckCustomerSegmentIfBlank->execute();
	
	//b) Alphabets
	$CheckCustomerSegmentInputChar = $pdo->prepare("INSERT INTO customer_error(CSVRowNo,Error,UserRecID)
												SELECT RowNo,'Only alphabets allowed in Customer Segment',UserRecID 
												FROM customer_temp 
												WHERE CustomerSegment!='' AND UserRecID=$LoggedInUser AND CustomerSegment NOT REGEXP '^[a-zA-Z]*$'");
	$CheckCustomerSegmentInputChar->execute();
	
	
	//c) Should be valid from master																					
	$CheckCustomerSegmentValidInRegionTerritory = $pdo->prepare("INSERT INTO customer_error(CSVRowNo,Error,UserRecID)
																SELECT RowNo,'Invalid Customer Segment',UserRecID 
																FROM customer_temp 
																WHERE CustomerSegment!='' AND UserRecID=$LoggedInUser
																AND CustomerSegment NOT IN (SELECT CustomerSegment FROM customer_segment)");																			
	$CheckCustomerSegmentValidInRegionTerritory->execute();
	

//------------------------------------------------------------------------------------------------------------------------------------------------------------------
	//6. Customer Sub Segment
	//a) Should be valid from master																					
	$CheckCustomerSubSegmentValid = $pdo->prepare("INSERT INTO customer_error(CSVRowNo,Error,UserRecID)
													SELECT RowNo,'Invalid Customer Sub Segment',UserRecID 
													FROM customer_temp 
													WHERE SubSegment!='' AND UserRecID=$LoggedInUser
													AND LTRIM(RTRIM(SubSegment)) NOT IN (SELECT LTRIM(TRIM(CustomerSubSegmentName)) FROM customer_sub_segment)");																			
	$CheckCustomerSubSegmentValid->execute();
	
	//b
	$CheckSubSegmentValidForCustSeg = $pdo->prepare("INSERT INTO customer_error(CSVRowNo,Error,UserRecID)
										SELECT RowNo,'Invalid Sub Segment For Customer Sub Segment',UserRecID 
										FROM customer_temp 
										WHERE SubSegment!='' AND UserRecID=$LoggedInUser 
										AND RecID NOT IN(SELECT dt.RecID FROM customer_temp dt,customer_sub_segment rt
														WHERE LTRIM(RTRIM(rt.CustomerSubSegmentName))=LTRIM(RTRIM(dt.SubSegment)) and rt.CustomerSegmentRecID=dt.CustomerSegmentRecID)");																															
	$CheckSubSegmentValidForCustSeg->execute();
	
	
	//Check if any error exist
	
	$CheckErrors = "SELECT COUNT(*) AS CountErr FROM customer_error WHERE UserRecID=$LoggedInUser ";
	$CE = $pdo->prepare($CheckErrors);
	$CE->execute();
	$CEDS		= $CE->fetch();
	$CECount 	= $CEDS['CountErr'];
	
	if($CECount>0)//1st If start
	{
		DownloadErrorFile($LoggedInUser);
	}
	else 
	{
		//Insert Record in Distributor table
		$InsertIntoCustomer = $pdo->prepare("INSERT INTO customer(CustomerName,RegionRecID,TerritoryRecID,RegionTerritoryHQRecID,CustomerSegmentRecID,Active,CustomerSubSegmentRecID)
													SELECT dt.CustomerName,dt.RegionRecID,dt.TerritoryRecID,hq.RecID,cs.RecID,1,css.RecID
														FROM customer_temp dt
														LEFT JOIN region_territory rt ON rt.TerritoryName=dt.Territory
														LEFT JOIN region_territory_hq hq ON hq.RegionTerritoryHQName=dt.Headquarter
														LEFT JOIN customer_segment cs ON cs.CustomerSegment=dt.CustomerSegment
														LEFT JOIN customer_sub_segment css ON css.CustomerSubSegmentName=dt.SubSegment AND css.CustomerSegmentRecID=cs.RecID
														WHERE rt.RegionRecID=dt.RegionRecID and hq.RegionTerritoryRecID=dt.TerritoryRecID 
														AND dt.UserRecID=$LoggedInUser");
		$InsertIntoCustomer->execute();
		
		header("Location:CustomerUploadSuccess.php");	
	}
	//------------------------------------------------------------------------------------------------------------------------------------------------------------------	
}//Else of 1st If End

?>