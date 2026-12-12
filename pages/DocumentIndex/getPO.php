<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$RegionRecID	= $_GET['Region'];
$TerritoryRecID	= $_GET['Territory'];
$HeadquarterRecID	= $_GET['Headquarter'];
$Edit			= $_GET['Edit'];

$pdo 	= Database::connect();
$data 	= array();
$arrCus = array();


$data['DocIndexRecID']		= '';
$data['DocNo'] 	= 'SELECT';
$arrCus[] = $data;


$SelectPOTxt = "SELECT DISTINCT DIch.DocIndexRecID,DocNo 
															FROM document_index_header dih
															 LEFT JOIN document_index_ch2 DIch ON DIch.DocIndexRecID=dih.RecID
															 WHERE dih.DocumentTypeRecID=1";

								if($Edit=='')
								{
									$SelectPOTxt .=" AND dih.Active=1 AND InstallationDocRecID=0 ";
								}
								
								if($RegionRecID!=0 && $RegionRecID!='')
								{
									$SelectPOTxt .=" AND RegionRecID=:RegionRecID ";
								}
								if($TerritoryRecID!=0 && $TerritoryRecID!='')
								{
									$SelectPOTxt .=" AND TerritoryRecID=:TerritoryRecID ";
								}
								if($HeadquarterRecID!=0 && $HeadquarterRecID!='')
								{
									$SelectPOTxt .=" AND HQRecID=:RegionTerritoryHQRecID ";
								}
$SelectRT=$pdo->prepare($SelectPOTxt);
if($RegionRecID!=0 && $RegionRecID!='')
{
	$SelectRT->bindValue('RegionRecID',$RegionRecID);
}
if($TerritoryRecID!=0 && $TerritoryRecID!='')
{
	$SelectRT->bindValue('TerritoryRecID',$TerritoryRecID);
}
if($HeadquarterRecID!=0 && $HeadquarterRecID!='')
{
	$SelectRT->bindValue('RegionTerritoryHQRecID',$HeadquarterRecID);
}

$SelectRT->execute();
$SelectRTArr	= $SelectRT->fetchAll(PDO::FETCH_ASSOC);
foreach($SelectRTArr as $sst)
{
	$data['DocIndexRecID']				= $sst['DocIndexRecID'];
	$data['DocNo'] 			= htmlspecialchars($sst['DocNo']);
	
	$arrCus[] = $data;
}				


echo (json_encode($arrCus));
?>