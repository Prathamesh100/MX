<?php
/*------------------------------------------------------------------------------------------------------------------------------------------
Sr.No.	Date 			Changed By 		Description

--------------------------------------------------------------------------------------------------------------------------------------------*/
include '../../common/global.php';
include '../../common/globalrights.php';

if (!$user->is_loggedin())
	$user->redirect('../../index.php');


$pdo = Database::connect();
$output="";

$output="EmployeeCode,EmployeeName,Username,Password,Designation,Region,Territory,Headquarter,PhoneNo,EmailID,DateOfJoining,UserRole,TargetPOB,TargetConversion,Unit";

//Download all products
$SelectProducts = $pdo->prepare("SELECT EmployeeCode,EmployeeName,Username,Password,Designation,RegionName,TerritoryName,RegionTerritoryHQName,PhoneNo,EmailID,
										DateOfJoining,UserRole,TargetPOB,TargetConversion,''
										FROM employee e 
										LEFT JOIN designation d ON d.recID=e.DesignationRecID
										LEFT JOIN region r ON r.RecID=e.RegionRecID
										LEFT JOIN region_territory rt On rt.RecID=e.TerritoryRecID
										LEFT JOIN region_territory_hq rthq ON rthq.RecID=e.RegionTerritoryHQRecID
										LEFT JOIN employee_user_role eur ON eur.EmployeeRecID=e.RecID
										LEFT JOIN user_role ur ON ur.RecID=eur.UserRoleRecID
										ORDER BY EmployeeCode");
$SelectProducts->execute();
$num 			= $SelectProducts->rowCount();	
$Columns_total 	= $SelectProducts->columnCount();

$list = array ();
$output .="\n";

	
for($j=0;$j<$num;$j++)
{
	$row = $SelectProducts->fetch(PDO::FETCH_NUM);
	for($i=0;$i<$Columns_total;$i++)
	{
		if($i!=0)
		{
			$output.=',';
		}
		
		$output.='"'.$row["$i"].'"';
	}

$output.="\r\n";	
}

// Download the file
$filename = "DummyUpload.csv";

header('Content-type: application/csv');
header('Content-Disposition: attachment; filename='.$filename);
echo $output;
?>