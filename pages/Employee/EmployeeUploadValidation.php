<?php
/*------------------------------------------------------------------------------------------------------------------------------------------
Sr.No.	Date 			Changed By 		Description
--------------------------------------------------------------------------------------------------------------------------------------------*/
$TruncateErrTableQry = "DELETE FROM employee_error WHERE UserRecID=$LoggedInUser";
$TET = $pdo->prepare($TruncateErrTableQry);
$TET->execute();

$TruncateErr1TableQry = "DELETE FROM employee_tmp WHERE UserRecID=$LoggedInUser";
$TET1 = $pdo->prepare($TruncateErr1TableQry);
$TET1->execute();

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
	$InsertError = "INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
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
						FROM employee_error WHERE UserRecID=:LoggedInUser";
	$SE = $pdo->prepare($SelectError);
	$SE->bindValue('LoggedInUser',$LoggedInUser);
	$SE->execute();
	
	$SelectErrorCount = "SELECT Count(*) AS ErrorCount FROM employee_error WHERE UserRecID=:LoggedInUser";
	$SErr = $pdo->prepare($SelectErrorCount);
	$SErr->bindValue('LoggedInUser',$LoggedInUser);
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
	$filename = "Employee_Error_Log".$datetime.".csv";
	file_put_contents("../../UPLOADS/Employee/ERROR_LOGS/" . $filename,$output);
	$FilePath1='../../UPLOADS/Employee/ERROR_LOGS/'.$filename;
	header("Location:$FilePath1");
	unlink($TMPFilePath);
}

$CheckOtherErr 	= 1;
$EachLine 		= $CSVDataArray[0];
$Arr			= explode(",",$EachLine);
$numcols 		= count($Arr); //Header Row

if($numcols!=12)
{
	$CheckOtherErr 			= 0;
	$CSVRowNo 				= '-';
	$Error 					= 'Invalid No. Of Columns';
	InsertError($CSVRowNo,$Error,$LoggedInUser);
	
	DownloadErrorFile($LoggedInUser);
}


if($CheckOtherErr==1)
{
	foreach($CSVDataArray as $EachLine)//Check this before adding or deleting columns in csv file.
	{ 
		list($EmployeeCode[],$EmployeeName[],$Username[],$Password[],$Designation[],$Region[],$Territory[],$Headquarter[],$PhoneNo[],$EmailID[],$DateOfJoining[],$UserRole[]) = explode(",",$EachLine);
	}

	
	if(strtoupper(trim($EmployeeCode[0]))!=strtoupper('EmployeeCode') || strtoupper(trim($EmployeeName[0]))!=strtoupper('EmployeeName') || strtoupper(trim($Username[0]))!=strtoupper('Username') || strtoupper(trim($Password[0]))!=strtoupper('Password') || strtoupper(trim($Designation[0]))!=strtoupper('Designation') || strtoupper(trim($Region[0]))!=strtoupper('Region') || strtoupper(trim($Territory[0]))!=strtoupper('Territory') || strtoupper(trim($Headquarter[0]))!=strtoupper('Headquarter') || strtoupper(trim($PhoneNo[0]))!=strtoupper('PhoneNo') || strtoupper(trim($EmailID[0]))!=strtoupper('EmailID') || strtoupper(trim($DateOfJoining[0]))!=strtoupper('DateOfJoining (DD/MM/YYYY)') || strtoupper(trim($UserRole[0]))!=strtoupper('UserRole'))
	{

		$CSVRowNo 				= '1';
		$Error 					= 'Invalid Column Header';
		InsertError($CSVRowNo,$Error,$LoggedInUser);
	}
	
	
	//Less than 2 rows present
	if($CountRows<1)
	{
		$CSVRowNo 				= '0';
		$Error 					= 'No Records Present';
		InsertError($CSVRowNo,$Error,$LoggedInUser);
	}
}

//*************************************************************
//Check for errors
$CheckErrors = "SELECT COUNT(*) AS CountErr FROM employee_error WHERE UserRecID=$LoggedInUser";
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
	$TruncateErrTableQry = "DELETE FROM employee_error WHERE UserRecID=$LoggedInUser";
	$TET = $pdo->prepare($TruncateErrTableQry);
	$TET->execute();
	
	//Insert data into dummy table for validations
	$csv_file = $TMPFilePath;
	
	 $CsvFilepath = $filelocation.$NextPgUpPath;
	
	$UploadDataQueryTxt = "SET @position :=1; 
						   LOAD DATA LOCAL INFILE '$CsvFilepath' INTO TABLE employee_tmp		
							   FIELDS TERMINATED BY ',' 
							   OPTIONALLY ENCLOSED BY '\"'
							   LINES TERMINATED BY '\r\n' 							   
							   IGNORE 1 LINES(EmployeeCode,EmployeeName,Username,Password,Designation,Region,Territory,Headquarter,PhoneNo,EmailID,
							   DateOfJoining,UserRole)
							   SET RowNo = (@position := @position + 1),CSVFilePath=:FilePath,UserRecID=:UploadedByRecID";
	
		
	$seq = $pdo->prepare($UploadDataQueryTxt);
	$seq->bindValue('FilePath',$NextPgUpPath);
	$seq->bindValue('UploadedByRecID',$LoggedInUser);
	$seq->execute();
	$seq->closeCursor();
	
	$CurrDate = date('Y-m-d');
	
	
	//trim employee data
	$UpdateEmployeed = $pdo->prepare("UPDATE employee_tmp 
													SET EmployeeCode=LTRIM(RTRIM(EmployeeCode)) ,EmployeeName=LTRIM(RTRIM(EmployeeName)),Username=LTRIM(RTRIM(Username)),Password=LTRIM(RTRIM(Password)),Designation=LTRIM(RTRIM(Designation)),Region=LTRIM(RTRIM(Region)),Territory=LTRIM(RTRIM(Territory)) ,Headquarter=LTRIM(RTRIM(Headquarter)),EmailID=LTRIM(RTRIM(EmailID)),UserRole=LTRIM(RTRIM(UserRole))");
	$UpdateEmployeed->execute();
	
	
	//---------------------------------------------//	//------------------------------------------------------------------------------------------------------------------------------------------------------------------
	//Check validation
	//1. Employee Code
	//a) cannot be empty
	$CheckEmployeeCodeIfBlank = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
													SELECT RowNo,'Employee Code is blank',UserRecID
													FROM employee_tmp 
													WHERE EmployeeCode='' AND UserRecID=$LoggedInUser");
	$CheckEmployeeCodeIfBlank->execute();
	
	//b) Alphabets and Numbers
	$CheckEmployeeCodeInputChar = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
													SELECT RowNo,'Only alphabets and numbers allowed in Employee Code',UserRecID
													FROM employee_tmp 
													WHERE EmployeeCode!='' AND UserRecID=$LoggedInUser AND EmployeeCode NOT REGEXP '^[a-zA-Z0-9]*$'");
	$CheckEmployeeCodeInputChar->execute();
	
	//c) Unique
	$CheckEmployeeCodeIfUnique = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
													SELECT RowNo,'Employee Code already present',UserRecID
													FROM employee_tmp
													WHERE EmployeeCode!='' AND UserRecID=$LoggedInUser AND RTRIM(LTRIM(EmployeeCode)) IN (SELECT RTRIM(LTRIM(EmployeeCode)) FROM employee)");
	$CheckEmployeeCodeIfUnique->execute();
	
	//------------------------------------------------------------------------------------------------------------------------------------------------------------------
	//2. Employee Name
	//a) cannot be empty
	$CheckEmployeeNameIfBlank = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
													SELECT RowNo,'Employee Name is blank',UserRecID
													FROM employee_tmp
													WHERE EmployeeName='' AND UserRecID=$LoggedInUser");
	$CheckEmployeeNameIfBlank->execute();
	
	//b) Alphabets , Numbers and Dot
	$CheckEmployeeNameInputChar = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
													SELECT RowNo,'Only alphabets allowed in Employee Name',UserRecID
													FROM employee_tmp 
													WHERE EmployeeName!='' AND UserRecID=$LoggedInUser AND LTRIM(RTRIM(EmployeeName)) NOT REGEXP '^[a-zA-Z ]*$'");
	$CheckEmployeeNameInputChar->execute();
	
	//------------------------------------------------------------------------------------------------------------------------------------------------------------------
	//3. Username
	//a) cannot be empty
	$CheckUsernameIfBlank = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
												SELECT RowNo,'Username is blank',UserRecID
												FROM employee_tmp
												WHERE Username='' AND UserRecID=$LoggedInUser");
	$CheckUsernameIfBlank->execute();
	
	//b) Alphabets and Numbers
	$CheckUsernameInputChar = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
												SELECT RowNo,'Only alphabets and numbers allowed in Username',UserRecID
												FROM employee_tmp 
												WHERE Username!='' AND UserRecID=$LoggedInUser AND Username NOT REGEXP '^[a-zA-Z0-9 ]*$'");
	$CheckUsernameInputChar->execute();
	
	//c) Unique within file
	$CheckDuplicateUsername = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
												SELECT DISTINCT A.RowNo,'Duplicate Username',A.UserRecID
													FROM `employee_tmp` A ,  employee_tmp B
													WHERE A.Username=B.Username
													AND A.EmployeeCode!=B.EmployeeCode
													AND A.RecID NOT IN(
													SELECT employee_tmp.RecID
													FROM employee_tmp
													INNER JOIN (SELECT EmployeeCode,Username
																	FROM employee_tmp
																	GROUP BY Username
																	HAVING COUNT(*) > 1
																) dup
													ON employee_tmp.EmployeeCode = dup.EmployeeCode
													AND employee_tmp.Username = dup.Username
													)");
	$CheckDuplicateUsername->execute();
	
	
	//d)unique Unsername in master
	$CheckUsernameIfUnique = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
													SELECT RowNo,'Username already present',UserRecID
													FROM employee_tmp
													WHERE Username!='' AND UserRecID=$LoggedInUser 
													AND RTRIM(LTRIM(Username)) IN (SELECT RTRIM(LTRIM(Username)) FROM employee)");
	$CheckUsernameIfUnique->execute();
	
	
	//d) Unique in common DB - AppUsername
	/*$pdo1 		= Database1::connect();
	$commondb 	= Database1::$dbName;
	$maindb 	= Database::$dbName;
			
	$CheckUniqueInCommonDB = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
												SELECT et.RowNo,'Username already present',et.UserRecID
													FROM employee_tmp et
													WHERE et.Username!='' AND UserRecID=$LoggedInUser AND et.Username IN(SELECT AppUsername FROM ".$commondb.".employee WHERE DbName='$maindb')");
	$CheckUniqueInCommonDB->execute();
	*/
	//------------------------------------------------------------------------------------------------------------------------------------------------------------------
	//4. Password
	//a) cannot be empty
	$CheckPasswordIfBlank = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
												SELECT RowNo,'Password is blank',UserRecID
												FROM employee_tmp
												WHERE Password='' AND UserRecID=$LoggedInUser");
	$CheckPasswordIfBlank->execute();
	
	//b) Alphabets and Numbers and special char
	$CheckPasswordInputChar = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
												SELECT RowNo,'Only alphabets and numbers allowed in Password',UserRecID
												FROM employee_tmp 
												WHERE Password!='' AND UserRecID=$LoggedInUser AND Password NOT REGEXP '^[a-zA-Z0-9]*$'");
	$CheckPasswordInputChar->execute();
	
	//------------------------------------------------------------------------------------------------------------------------------------------------------------------
	//5. Designation
	//a) cannot be empty
	$CheckDesignationIfBlank = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
													SELECT RowNo,'Designation is blank',UserRecID
													FROM employee_tmp
													WHERE Designation='' AND UserRecID=$LoggedInUser");
	$CheckDesignationIfBlank->execute();
	
	//b) Alphabets and Numbers
	$CheckDesignationInputChar = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
													SELECT RowNo,'Only alphabets, numbers and Dot allowed in Designation',UserRecID
													FROM employee_tmp 
													WHERE Designation!='' AND UserRecID=$LoggedInUser AND LTRIM(RTRIM(Designation)) NOT REGEXP '^[a-zA-Z0-9 .]*$'");
	$CheckDesignationInputChar->execute();
	
	//c) valid 
	$CheckDesignationIfValid = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
													SELECT RowNo,'Invalid Designation',UserRecID
													FROM employee_tmp 
													WHERE Designation!='' AND UserRecID=$LoggedInUser AND LTRIM(RTRIM(Designation)) NOT IN(SELECT Designation FROM designation)");
	$CheckDesignationIfValid->execute();
	
	//------------------------------------------------------------------------------------------------------------------------------------------------------------------
	//6. Region
	//a) cannot be empty if applicable acc. to designation
	$CheckRegionIfBlank = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
												SELECT RowNo,'Region is blank',UserRecID
												FROM employee_tmp
												WHERE Region='' AND UserRecID=$LoggedInUser AND LTRIM(RTRIM(Designation)) IN (SELECT Designation FROM designation WHERE RegionApplicable=1)");
	$CheckRegionIfBlank->execute();
	
	//b) Alphabets and Numbers
	$CheckRegionInputChar = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
												SELECT RowNo,'Only alphabets and numbers allowed in Region',UserRecID
												FROM employee_tmp 
												WHERE Region!='' AND UserRecID=$LoggedInUser AND LTRIM(RTRIM(Region)) NOT REGEXP '^[a-zA-Z0-9]*$'");
	$CheckRegionInputChar->execute();
	
	//c) valid
	$CheckRegionIfValid = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
											SELECT RowNo,'Invalid Region',UserRecID
											FROM employee_tmp 
											WHERE Region!='' AND UserRecID=$LoggedInUser AND LTRIM(RTRIM(Region)) NOT IN(SELECT RegionName FROM region)");
	$CheckRegionIfValid->execute();
	
	//------------------------------------------------------------------------------------------------------------------------------------------------------------------
	//7. Territory
	//a) cannot be empty if applicable acc. to designation
	$CheckTerritoryIfBlank = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
												SELECT RowNo,'Territory is blank',UserRecID
												FROM employee_tmp
												WHERE Territory='' AND UserRecID=$LoggedInUser AND LTRIM(RTRIM(Designation)) IN (SELECT Designation FROM designation WHERE TerritoryApplicable=1)");
	$CheckTerritoryIfBlank->execute();
	
	//b) Alphabets and Numbers and special char
	$CheckTerritoryInputChar = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
													SELECT RowNo,'Only alphabets, numbers and /*-+\.()@ characters allowed in Territory',UserRecID
													FROM employee_tmp 
													WHERE Territory!='' AND UserRecID=$LoggedInUser AND LTRIM(RTRIM(Territory)) NOT REGEXP '^[a-zA-Z0-9 /*--_+\.()@]*$'");
	$CheckTerritoryInputChar->execute();
	
	//c) valid 
	$CheckTerritoryIfValid = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
													SELECT RowNo,'Invalid Territory',UserRecID
													FROM employee_tmp 
													WHERE Territory!='' AND UserRecID=$LoggedInUser AND LTRIM(RTRIM(Territory)) NOT IN(SELECT TerritoryName 
													FROM region_territory)");
	$CheckTerritoryIfValid->execute();
	
	//------------------------------------------------------------------------------------------------------------------------------------------------------------------
	//8. Headquarter
	//a) cannot be empty if applicable acc. to designation
	$CheckHeadquarterIfBlank = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
													SELECT RowNo,'Headquarter is blank',UserRecID
													FROM employee_tmp
													WHERE Headquarter='' AND UserRecID=$LoggedInUser AND LTRIM(RTRIM(Designation)) IN (SELECT Designation FROM designation WHERE HeadquarterApplicable=1)");
	$CheckHeadquarterIfBlank->execute();
	
	//b) Alphabets and Numbers and special char
	$CheckHeadquarterInputChar = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
													SELECT RowNo,'Only alphabets, numbers and /*-+\.()@ characters allowed in Headquarter',UserRecID
													FROM employee_tmp 
													WHERE Headquarter!='' AND UserRecID=$LoggedInUser AND LTRIM(RTRIM(Headquarter)) NOT REGEXP '^[a-zA-Z0-9 /*--_+\.()@]*$'");
	$CheckHeadquarterInputChar->execute();
	
	//c) Valid
	$CheckHeadquarterIfValid = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
													SELECT RowNo,'Invalid Headquarter',UserRecID
													FROM employee_tmp 
													WHERE Headquarter!='' AND UserRecID=$LoggedInUser AND LTRIM(RTRIM(Headquarter)) NOT IN(SELECT RegionTerritoryHQName 
													FROM region_territory_hq)");
	$CheckHeadquarterIfValid->execute();
	
	//------------------------------------------------------------------------------------------------------------------------------------------------------------------
	//9. Phone No
	//a) cannot be empty
	$CheckPhoneNoIfBlank = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
												SELECT RowNo,'Phone No is blank',UserRecID
												FROM employee_tmp
												WHERE PhoneNo='' AND UserRecID=$LoggedInUser");
	$CheckPhoneNoIfBlank->execute();
	
	//b) Numbers
	$CheckPhoneNoInputChar = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
												SELECT RowNo,'Only numbers allowed in Phone No',UserRecID
												FROM employee_tmp 
												WHERE PhoneNo!='' AND UserRecID=$LoggedInUser AND PhoneNo NOT REGEXP '^[0-9]*$'");
	$CheckPhoneNoInputChar->execute();
	
	//c) Valid length 7-15 digits
	$CheckPhoneNoLength = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
												SELECT RowNo,'Invalid Phone No length',UserRecID
												FROM employee_tmp 
												WHERE PhoneNo!='' AND UserRecID=$LoggedInUser AND (CHAR_LENGTH(PhoneNo)<7 OR CHAR_LENGTH(PhoneNo)>15)");
	$CheckPhoneNoLength->execute();
	
	//------------------------------------------------------------------------------------------------------------------------------------------------------------------
	//10. Email ID
	//a) cannot be empty
	$CheckEmailIDIfBlank = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
												SELECT RowNo,'Email ID is blank',UserRecID
												FROM employee_tmp
												WHERE EmailID='' AND UserRecID=$LoggedInUser");
	$CheckEmailIDIfBlank->execute();
	
	//b) valid format
	$CheckEmailIDIfValid = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
												SELECT RowNo,'Invalid Email ID format',UserRecID
												FROM employee_tmp 
												WHERE EmailID!='' AND UserRecID=$LoggedInUser AND LTRIM(RTRIM(EmailID)) NOT REGEXP '^[[:alnum:]._%-]+@[[:alnum:].-]+[.][[:alnum:]]{2,4}$'");
	$CheckEmailIDIfValid->execute();
	
	//------------------------------------------------------------------------------------------------------------------------------------------------------------------
	//11. Date of Joining
	//a) cannot be empty
	$CheckDateOfJoiningIfBlank = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
													SELECT RowNo,'Date of Joining is blank',UserRecID
													FROM employee_tmp
													WHERE DateOfJoining='' AND UserRecID=$LoggedInUser");
	$CheckDateOfJoiningIfBlank->execute();
	
	//b) Numbers and -
	$CheckDateOfJoiningInputChar = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
													SELECT RowNo,'Only numbers and / allowed in Date of Joining',UserRecID
													FROM employee_tmp 
													WHERE DateOfJoining!='' AND UserRecID=$LoggedInUser AND DateOfJoining NOT REGEXP '^[0-9 /]*$'");
	$CheckDateOfJoiningInputChar->execute();
	
	//c) Date less than current date
	$CheckDateOfJoiningIfGreaterDnToday = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
															SELECT RowNo,'Date of Joining greater than current date',UserRecID
															FROM employee_tmp 
															WHERE DateOfJoining!='' AND UserRecID=$LoggedInUser AND DateOfJoining>CURDATE()");
	$CheckDateOfJoiningIfGreaterDnToday->execute();
	
	//d) valid format yyyy-mm-dd
	$CheckDateOfJoiningIfValid = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
															SELECT RowNo,'Invalid Date of Joining format',UserRecID
															FROM employee_tmp 
															WHERE DateOfJoining!='' AND UserRecID=$LoggedInUser AND (DateOfJoining='0000-00-00' 
															OR STR_TO_DATE(DateOfJoining,'%d/%m/%Y') IS NULL)");
	$CheckDateOfJoiningIfValid->execute(); 
	
	//------------------------------------------------------------------------------------------------------------------------------------------------------------------
	//12. User Role
	//a) cannot be empty
	$CheckUserRoleIfBlank = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
												SELECT RowNo,'User Role is blank',UserRecID
												FROM employee_tmp
												WHERE UserRole='' AND UserRecID=$LoggedInUser");
	$CheckUserRoleIfBlank->execute();
	
	//b) Alphabets and Numbers
	$CheckUserRoleInputChar = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
												SELECT RowNo,'Only alphabets, numbers and Dot allowed in User Role',UserRecID
												FROM employee_tmp 
												WHERE UserRole!='' AND UserRecID=$LoggedInUser AND UserRole NOT REGEXP '^[a-zA-Z0-9 .]*$'");
	$CheckUserRoleInputChar->execute();
	
	//c) valid
	$CheckUserRoleIfValid = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
												SELECT RowNo,'Invalid User Role',UserRecID
												FROM employee_tmp 
												WHERE UserRole!='' AND UserRecID=$LoggedInUser AND UserRole NOT IN(SELECT UserRole FROM user_role)");
	$CheckUserRoleIfValid->execute();
	
	//------------------------------------------------------------------------------------------------------------------------------------------------------------------
	//13. Target POB
	//a) cannot be empty
	/*$CheckTargetPOBIfBlank = $pdo->prepare("INSERT INTO employee_error(EmployeeTmpRecID,CSVRowNo,Error)
												SELECT RecID,RowNo,'Target POB is blank'
												FROM employee_tmp
												WHERE TargetPOB=''");
	$CheckTargetPOBIfBlank->execute();
	
	//b) Numbers and dot
	$CheckTargetPOBInputChar = $pdo->prepare("INSERT INTO employee_error(EmployeeTmpRecID,CSVRowNo,Error)
													SELECT RecID,RowNo,'Only numbers and dot allowed in Target POB'
													FROM employee_tmp 
													WHERE TargetPOB!='' AND TargetPOB NOT REGEXP '^[0-9.]*$'");
	$CheckTargetPOBInputChar->execute();
	*/
	//------------------------------------------------------------------------------------------------------------------------------------------------------------------
	//14. Target Conversion
	//a) cannot be empty
	/*$CheckTargetConversionIfBlank = $pdo->prepare("INSERT INTO employee_error(EmployeeTmpRecID,CSVRowNo,Error)
														SELECT RecID,RowNo,'Target Conversion is blank'
														FROM employee_tmp
														WHERE TargetConversion=''");
	$CheckTargetConversionIfBlank->execute();
	
	//b) Numbers
	$CheckTargetConversionInputChar = $pdo->prepare("INSERT INTO employee_error(EmployeeTmpRecID,CSVRowNo,Error)
														SELECT RecID,RowNo,'Only numbers allowed in Target Conversion'
														FROM employee_tmp 
														WHERE TargetConversion!='' AND TargetConversion NOT REGEXP '^[0-9]*$'");
	$CheckTargetConversionInputChar->execute();
	*/
	//------------------------------------------------------------------------------------------------------------------------------------------------------------------
	//15. Unit
	//a) cannot be empty
	/*$CheckUnitIfBlank = $pdo->prepare("INSERT INTO employee_error(EmployeeTmpRecID,CSVRowNo,Error)
											SELECT RecID,RowNo,'Unit is blank'
											FROM employee_tmp
											WHERE Unit=''");
	$CheckUnitIfBlank->execute();
	
	//b) Alphabets
	$CheckUnitInputChar = $pdo->prepare("INSERT INTO employee_error(EmployeeTmpRecID,CSVRowNo,Error)
											SELECT RecID,RowNo,'Only alphabets allowed in Unit'
											FROM employee_tmp 
											WHERE Unit!='' AND Unit NOT REGEXP '^[a-zA-Z ]*$'");
	$CheckUnitInputChar->execute();
	
	//c) valid
	$CheckUnitIfValid = $pdo->prepare("INSERT INTO employee_error(EmployeeTmpRecID,CSVRowNo,Error)
											SELECT RecID,RowNo,'Invalid Unit'
											FROM employee_tmp 
											WHERE Unit!='' AND Unit NOT IN(SELECT CompanyName FROM company)");
	$CheckUnitIfValid->execute();
	
	//d) Unique Employee code and  Unit name in file
	$CheckUnitDuplicate = $pdo->prepare("INSERT INTO employee_error(EmployeeTmpRecID,CSVRowNo,Error)
												SELECT employee_tmp.RecID,employee_tmp.RowNo,'Duplicate Unit for Employee Code'
													FROM employee_tmp
													INNER JOIN (SELECT RecID,RowNo,EmployeeCode,Unit
																	FROM employee_tmp
																	GROUP BY EmployeeCode,Unit
																	HAVING COUNT(*) > 1
																) dup
													ON employee_tmp.EmployeeCode = dup.EmployeeCode
													AND employee_tmp.Unit = dup.Unit
													WHERE employee_tmp.RowNo NOT IN (SELECT RowNo
																	FROM employee_tmp
																	GROUP BY EmployeeCode,Unit
																	HAVING COUNT(*) > 1)");
	$CheckUnitDuplicate->execute();
	
	//d) Unique Employee code and  Unit name in master
	$CheckUnitEmployeeCodeUniqueInMaster = $pdo->prepare("INSERT INTO employee_error(EmployeeTmpRecID,CSVRowNo,Error)
															SELECT RecID,RowNo,'Unit already present for Employee Code'
															FROM employee_tmp et
															INNER JOIN
															(
																SELECT EmployeeCode AS ECode,CompanyName AS UnitName
																	FROM employee_company ec 
																	LEFT JOIN employee e ON e.RecID=ec.EmployeeRecID
																	LEFT JOIN company c ON c.RecID=ec.CompanyRecID
															)X ON X.ECode=et.EmployeeCode 
															AND X.UnitName=et.Unit
															");
	$CheckUnitEmployeeCodeUniqueInMaster->execute();
	*/
	//------------------------------------------------------------------------------------------------------------------------------------------------------------------
	//Check if any error exist
	
	$CheckErrors = "SELECT COUNT(*) AS CountErr FROM employee_error WHERE UserRecID=$LoggedInUser";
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
		//Update Region and Territory RecID
		$UpdateRegionDetails = $pdo->prepare("UPDATE employee_tmp et
												INNER JOIN 
												(
													SELECT r.RecID AS RRecID,RegionName
														FROM region r 
												)X ON X.RegionName=et.Region
												SET et.TmpRegionRecID=X.RRecID 
												WHERE et.Region=X.RegionName ");
		$UpdateRegionDetails->execute();
		
		$UpdateTerritoryDetails = $pdo->prepare("UPDATE employee_tmp et
													INNER JOIN 
													(
														SELECT RecID,RegionRecID,TerritoryName
															FROM region_territory
													)X ON X.TerritoryName=et.Territory
													AND X.RegionRecID=et.TmpRegionRecID
													SET et.TmpTerritoryRecID=X.RecID
													WHERE et.Territory=X.TerritoryName
													AND et.TmpRegionRecID=X.RegionRecID");
		$UpdateTerritoryDetails->execute();
		
		$UpdateHQDetails = $pdo->prepare("UPDATE employee_tmp et
												INNER JOIN 
												(
													SELECT RecID,RegionRecID,RegionTerritoryRecID,RegionTerritoryHQName
														FROM region_territory_hq
												)X ON X.RegionTerritoryHQName=et.Headquarter
												AND X.RegionTerritoryRecID=et.TmpTerritoryRecID
												AND X.RegionRecID=et.TmpRegionRecID
												SET et.TmpHeadquarterRecID=X.RecID
												WHERE et.Headquarter=X.RegionTerritoryHQName
												AND et.TmpTerritoryRecID=X.RegionTerritoryRecID
												AND et.TmpRegionRecID=X.RegionRecID");
		$UpdateHQDetails->execute();
		
		//Validation
		//Check valid combination of Region, Territory, Headquarter
		//1. Region and Territory combination
		$CheckRegionTerritoryCombo = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
														SELECT RowNo,'Invalid Territory for Region',UserRecID
														FROM employee_tmp et,region_territory rt
														WHERE Territory!='' AND Designation IN (SELECT Designation FROM designation WHERE TerritoryApplicable=1)
														AND et.TmpTerritoryRecID=0 ");
		$CheckRegionTerritoryCombo->execute();
		
		//2. Region, Territory and Headquarter  
		$CheckRegionTerrHQCombo = $pdo->prepare("INSERT INTO employee_error(CSVRowNo,Error,UserRecID)
														SELECT RowNo,'Invalid Headquarter for Region and Territory',UserRecID
														FROM employee_tmp et,region_territory_hq rthq
														WHERE Headquarter!='' AND Designation IN (SELECT Designation FROM designation WHERE HeadquarterApplicable=1)
														AND et.TmpHeadquarterRecID=0 ");
		$CheckRegionTerrHQCombo->execute();
		
		//------------------------------------------------------------------------------------------------------------------------------------------------------------------
		//Check if any error exist
		$CheckErrors = "SELECT COUNT(*) AS CountErr FROM employee_error WHERE UserRecID=$LoggedInUser";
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
			//Insert record in table
			$SelectDistinctEmployeeCode = $pdo->prepare("SELECT DISTINCT EmployeeCode FROM employee_tmp WHERE UserRecID=$LoggedInUser");
			$SelectDistinctEmployeeCode->execute();
			$SelectDistinctEmployeeCodeDS = $SelectDistinctEmployeeCode->fetchAll();
			foreach($SelectDistinctEmployeeCodeDS as $ecrow)
			{
				$EmployeeCode 	= $ecrow['EmployeeCode'];
				$Active			= 1;
				
				$SelectDetailsOnEmpCode = $pdo->prepare("SELECT EmployeeName,Username,Password,d.Designation,Region,Territory,Headquarter,PhoneNo,EmailID,DateOfJoining,
																ur.UserRole,TmpRegionRecID,TmpTerritoryRecID,TmpHeadquarterRecID,
																d.RecID AS DRecID, ur.RecID AS URRecID,d.RegionApplicable,d.TerritoryApplicable,
																d.HeadquarterApplicable
																FROM employee_tmp et
																LEFT JOIN designation d ON d.Designation=et.Designation
																LEFT JOIN user_role ur ON ur.UserRole=et.UserRole
																WHERE EmployeeCode=:EmployeeCode AND UserRecID=$LoggedInUser");
				$SelectDetailsOnEmpCode->bindValue('EmployeeCode',$EmployeeCode);
				$SelectDetailsOnEmpCode->execute();
				$SelectDetailsOnEmpCodeDS 	= $SelectDetailsOnEmpCode->fetch();
				$EmployeeName				= $SelectDetailsOnEmpCodeDS['EmployeeName'];
				$EmpUsername				= $SelectDetailsOnEmpCodeDS['Username'];	
				$Password					= $SelectDetailsOnEmpCodeDS['Password'];
				$Designation				= $SelectDetailsOnEmpCodeDS['Designation'];
				$DRecID						= $SelectDetailsOnEmpCodeDS['DRecID'];
				$Region						= $SelectDetailsOnEmpCodeDS['Region'];
				$Territory					= $SelectDetailsOnEmpCodeDS['Territory'];
				$Headquarter				= $SelectDetailsOnEmpCodeDS['Headquarter']; 
				$PhoneNo					= $SelectDetailsOnEmpCodeDS['PhoneNo'];
				$EmailID					= $SelectDetailsOnEmpCodeDS['EmailID'];
				$TmpDateOfJoining			= $SelectDetailsOnEmpCodeDS['DateOfJoining'];
				$UserRole					= $SelectDetailsOnEmpCodeDS['UserRole'];
				$URRecID					= $SelectDetailsOnEmpCodeDS['URRecID'];
				
				$date_array = explode("/",$TmpDateOfJoining); // split the array
				$vday = $date_array[0]; //day seqment
				$vmonth = $date_array[1]; //month segment
				$vyear = $date_array[2]; //year segment
				
				$DateOfJoining = "$vyear-$vmonth-$vday"; // join them together
				
				
				$RegionApplicable			= $SelectDetailsOnEmpCodeDS['RegionApplicable'];
				$TerritoryApplicable		= $SelectDetailsOnEmpCodeDS['TerritoryApplicable'];
				$HeadquarterApplicable		= $SelectDetailsOnEmpCodeDS['HeadquarterApplicable'];
				
				if($RegionApplicable==1)
				{
					$TmpRegionRecID				= $SelectDetailsOnEmpCodeDS['TmpRegionRecID'];
				}
				else
				{
					$TmpRegionRecID=0;
				}
				
				if($TerritoryApplicable==1)
				{
					$TmpTerritoryRecID			= $SelectDetailsOnEmpCodeDS['TmpTerritoryRecID'];
				}
				else
				{
					$TmpTerritoryRecID=0;
				}
				
				if($HeadquarterApplicable==1)
				{
					$TmpHeadquarterRecID		= $SelectDetailsOnEmpCodeDS['TmpHeadquarterRecID'];
				}
				else
				{
					$TmpHeadquarterRecID=0;
				}
				
				//1. Insert into employee - main DB
				$InsertEmpMain = $pdo->prepare("INSERT INTO employee(EmployeeCode,EmployeeName,Username,Password,PhoneNo,EmailID,DateOfJoining,RegionRecID,TerritoryRecID,
													RegionTerritoryHQRecID,DesignationRecID,Active,UserRoleRecID)
													VALUES(:EmployeeCode,:EmployeeName,:Username,:Password,:PhoneNo,:EmailID,:DateOfJoining,:RegionRecID,:TerritoryRecID,
													:RegionTerritoryHQRecID,:DesignationRecID,:Active,:UserRoleRecID)");
				$InsertEmpMain->bindValue('EmployeeCode',$EmployeeCode);
				$InsertEmpMain->bindValue('EmployeeName',$EmployeeName);
				$InsertEmpMain->bindValue('Username',$EmpUsername);
				$InsertEmpMain->bindValue('Password',$Password);
				$InsertEmpMain->bindValue('PhoneNo',$PhoneNo);
				$InsertEmpMain->bindValue('EmailID',$EmailID);
				$InsertEmpMain->bindValue('DateOfJoining',$DateOfJoining);
				$InsertEmpMain->bindValue('RegionRecID',$TmpRegionRecID);
				$InsertEmpMain->bindValue('TerritoryRecID',$TmpTerritoryRecID);
				$InsertEmpMain->bindValue('RegionTerritoryHQRecID',$TmpHeadquarterRecID);
				$InsertEmpMain->bindValue('DesignationRecID',$DRecID);
				$InsertEmpMain->bindValue('Active',$Active);
				$InsertEmpMain->bindValue('UserRoleRecID',$URRecID);
				$InsertEmpMain->execute();
				
				$EmpRecID = $pdo->lastInsertId();
				
				//2. Insert into user - main DB
				$InsertUserMain = $pdo->prepare("INSERT INTO user(Username,Password,UsernameAlias,EmployeeRecID) 
													VALUES(:Username,:Password,:UsernameAlias,:EmployeeRecID)");
				$InsertUserMain->bindValue('Username',$EmpUsername);
				$InsertUserMain->bindValue('Password',$Password);
				$InsertUserMain->bindValue('UsernameAlias',$EmployeeName);
				$InsertUserMain->bindValue('EmployeeRecID',$EmpRecID);
				$InsertUserMain->execute();
				$UserRecID = $pdo->lastInsertId();
				
			
				
			}
			header("Location:EmployeeUploadSuccess.php");
		}
	}
	
	//------------------------------------------------------------------------------------------------------------------------------------------------------------------
	
}//Else of 1st If End

?>