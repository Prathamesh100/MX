<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$UserRecID	= $_GET['UserRecID'];
$Edit	= $_GET['Edit'];


$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();


$data['DTRecID']		= '';
$data['DTName'] 	= 'SELECT';
$arrCus[] = $data;

if($Edit=='')
{
$SelectRT = $pdo->prepare("SELECT dtd.DocumentTypeRecID,dt.DocumentType 
								FROM employee e 
								LEFT JOIN designation d ON d.RecID=e.DesignationRecID
								LEFT JOIN document_type_designation dtd ON dtd.DesignationRecID=d.RecID
								LEFT JOIN document_type dt ON dt.RecID=dtd.DocumentTypeRecID
								LEFT JOIN user u ON u.EmployeeRecID=e.RecID
								WHERE u.RecID=:UserRecID
								ORDER BY dt.DocumentType");

$SelectRT->bindValue('UserRecID',$UserRecID);
}
else
{
$SelectRT = $pdo->prepare("SELECT dtd.DocumentTypeRecID,dt.DocumentType FROM employee e 
								LEFT JOIN designation d ON d.RecID=e.DesignationRecID
								LEFT JOIN document_type_designation dtd ON dtd.DesignationRecID=d.RecID
								LEFT JOIN document_type dt ON dt.RecID=dtd.DocumentTypeRecID
								LEFT JOIN user u ON u.EmployeeRecID=e.RecID
								
								ORDER BY dt.DocumentType");
}
$SelectRT->execute();
$SelectRTArr	= $SelectRT->fetchAll(PDO::FETCH_ASSOC);
foreach($SelectRTArr as $sst)
{
	$data['DTRecID']			= $sst['DocumentTypeRecID'];
	$data['DTName'] 			= htmlspecialchars($sst['DocumentType']);
	
	$arrCus[] = $data;
}				


echo (json_encode($arrCus));
?>