<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description
**************************************************************************************************************************************************/
include '../../common/global.php';

$Region     = $_GET['Region'];
$Territory  = $_GET['Territory'];
$HQ         = $_GET['HQ'];


$data 	= array();
$arrCus = array();




$pdo 	= Database::connect();

$SelectLoggedInUserDetails	= $pdo->prepare("SELECT e.RecID AS EmpRecID,e.DesignationRecID,e.TerritoryRecID, e.RegionTerritoryHQRecID
                                                FROM employee e 
                                                LEFT JOIN user u ON u.EmployeeRecID=e.RecID
                                                WHERE u.RecID=$LoggedInUser");
$SelectLoggedInUserDetails->execute();
$SelectLoggedInUserDetailsDS	= $SelectLoggedInUserDetails->fetch();
$vEmpRecID		        = $SelectLoggedInUserDetailsDS['EmpRecID'];
$vDesignationRecID		= $SelectLoggedInUserDetailsDS['DesignationRecID'];
$vTerritoryRecID		= $SelectLoggedInUserDetailsDS['TerritoryRecID'];
$vHeadquarterRecID		= $SelectLoggedInUserDetailsDS['RegionTerritoryHQRecID'];


$sql = "SELECT DISTINCT d.RecID,d.EmployeeName FROM employee d
		WHERE d.RecID !=''  ";

if($Region!='-1')
{
    $sql.="  AND d.RegionRecID=:Region ";
}

if($Territory>0)
{
    $sql.="  AND d.TerritoryRecID=:TerritoryRecID ";
}

if($HQ>0)
{
    $sql.="  AND d.RegionTerritoryHQRecID=:RegionTerritoryHQRecID ";
}


if($vDesignationRecID==3 || $vDesignationRecID==7 || $vDesignationRecID==8 || $vDesignationRecID==9)
{
    $sql.="  AND d.RecID=:RecID ";
}



$sql.=" ORDER BY d.EmployeeName";
$sql=$pdo->prepare($sql);
if($Region!='-1')
{
    $sql->bindValue('Region',$Region); 
}
if($Territory>0)
{
    $sql->bindValue('TerritoryRecID',$Territory); 
}
if($HQ>0)
{
    $sql->bindValue('RegionTerritoryHQRecID',$HQ); 
}
if($vDesignationRecID==3 || $vDesignationRecID==7 || $vDesignationRecID==8 || $vDesignationRecID==9)
{
    $sql->bindValue('RecID',$vEmpRecID); 
}
$sql->execute();

if($vDesignationRecID!=3 && $vDesignationRecID!=7 && $vDesignationRecID!=8 && $vDesignationRecID!=9)
{
    $data['CRecID']	= '';
    $data['CName'] 	= 'SELECT';
    $arrCus[] 		= $data;
}
   
$Result=$sql->fetchAll(PDO::FETCH_ASSOC);
foreach($Result as $row)
{
	$data['CRecID']	= $row['RecID'];
	$data['CName'] 	= htmlspecialchars($row['EmployeeName']);
	
	$arrCus[] 			= $data;
}				

echo (json_encode($arrCus));
?>