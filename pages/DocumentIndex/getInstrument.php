<?php
/**************************************************************************************************************************************************
SrNo.	Date		Name		Description

**************************************************************************************************************************************************/
include '../../common/global.php';

$PORecID	= $_GET['PO'];
$Edit		=$_GET['Edit'];
$InstallationDocRecID		=$_GET['InstallationDocRecID'];

$pdo 	= Database::connect();
$data1	= array();
$arrCus = array();


$data1['RecID']		= '';
$data1['InstrumentName'] 	= 'SELECT';
$arrCus[] = $data1;
if($Edit=='')
{
$SelectRTTxt = "SELECT p.ProductName,DIch.RecID ,dih.DocNo,dih.RecID AS HeaderRecID,PackSize,UnitOfMeasure,Abbrevation,UnitSize
				FROM document_index_ch2 DIch
				LEFT JOIN product_packsize_ch ch ON ch.RecID=DIch.ProductRecID 
			  	LEFT JOIN product p ON p.RecID=ch.ProductRecID 
				LEFT JOIN pack_size ps ON ps.RecID=ch.PackSizeRecID
				LEFT JOIN uom U ON U.RecID=ps.UOMRecID
			  	LEFT JOIN document_index_header dih ON DIch.DocIndexRecID=dih.RecID
			  	WHERE DIch.DocIndexRecID=:PORecID AND DIch.InsSrNo='' AND DIch.InstallationDate='0000-00-00'";
}
else 
{
	$SelectRTTxt = "SELECT p.ProductName,DIch.RecID ,dih.DocNo , dih.RecID AS HeaderRecID,PackSize,UnitOfMeasure,Abbrevation,UnitSize
					FROM document_index_ch2 DIch
                    LEFT JOIN product_packsize_ch ch ON ch.RecID=DIch.ProductRecID
				    LEFT JOIN product p ON p.RecID=ch.ProductRecID
				    LEFT JOIN pack_size ps ON ps.RecID=ch.PackSizeRecID
				    LEFT JOIN uom U ON U.RecID=ps.UOMRecID
				    LEFT JOIN document_index_header dih ON DIch.DocIndexRecID=dih.RecID
				    WHERE DIch.InstallationDocRecID=:InstallationDocRecID ";
}
$SelectRTTxt.=" ORDER BY p.ProductName";

$SelectRT = $pdo->prepare($SelectRTTxt);
if($Edit=='')
{
$SelectRT->bindValue('PORecID',$PORecID);
}
else
{
$SelectRT->bindValue('InstallationDocRecID',$InstallationDocRecID);

}

$SelectRT->execute();
$SelectRTArr	= $SelectRT->fetchAll(PDO::FETCH_ASSOC);
foreach($SelectRTArr as $sst)
{
	$data=array();
	$data['RecID']				= $sst['RecID'];
	
	$PackSize                   = $sst['PackSize'];
	$UnitSize					= $sst['UnitSize'];
	
	if($PackSize>1 && $UnitSize>1)
	{ 
	$x =  htmlspecialchars($sst['ProductName']).' '.htmlspecialchars($sst['UnitSize']).' X '.htmlspecialchars($sst['PackSize']).' '.htmlspecialchars($sst['Abbrevation']);
	 
	}
	if($PackSize==1 && $UnitSize>1)
	{
		$x =  htmlspecialchars($sst['ProductName']).' '.htmlspecialchars($sst['UnitSize']).' '.htmlspecialchars($sst['Abbrevation']);
	}
	if($PackSize>1 && $UnitSize==1)
	{
	$x =  htmlspecialchars($sst['ProductName']).htmlspecialchars($sst['PackSize']).' '.htmlspecialchars($sst['Abbrevation']);
	}
	if($PackSize==1 && $UnitSize==1)
	{
	$x= '1 '.htmlspecialchars($sst['Abbrevation']);
	}
	
	//$x 	= htmlspecialchars($sst['ProductName']).' '.htmlspecialchars($sst['PackSize']).' '.htmlspecialchars($sst['Abbrevation']);
	$data['InstrumentName']		= $x;
	$data['PONumber'] 			= htmlspecialchars($sst['DocNo']);
	$data['HeaderRecID'] 		= htmlspecialchars($sst['HeaderRecID']);
	
	$arrCus[] = $data;
}				


echo (json_encode($arrCus));
?>