<?php

//require 'database.php';
function calculateFiscalYearForDate($inputDate, $fyStart, $fyEnd)

    {

        $date = strtotime($inputDate);

        $inputyear = strftime('%Y',$date);

        $fystartdate = strtotime($fyStart."/".$inputyear);

        $fyenddate = strtotime($fyEnd."/".$inputyear);
       		if($date < $fyenddate){
           $fy = intval($inputyear);
	 		$fy1=$fy-1;
			$fy1=substr($fy1,2,2);
			$fy=substr($fy,2,2);
			$fnYr=$fy1.$fy;
  }



		   else{

            $fy = intval(intval($inputyear) + 1);

			$fy1=$fy-1;
			
			$fy1=substr($fy1,2,2);
			$fy=substr($fy,2,2);
			$fnYr=$fy1.$fy;

        }

        return $fnYr;

    }

function convertdate($date)

{

$date_array = explode("-",$date); // split the array

$var_day = $date_array[0]; //day seqment

$var_month = $date_array[1]; //month segment

$var_year = $date_array[2]; //year segment

$new_date_format = "$var_year-$var_month-$var_day"; // join them together

return $new_date_format;

}


function convertdateto($date)
{	
$date_array = explode("-",$date); // split the array

$var_year = $date_array[0]; //day seqment

$var_month = $date_array[1]; //month segment

$var_day = $date_array[2]; //year segment

$new_date_format = "$var_day-$var_month-$var_year"; // join them together

return $new_date_format;

}



function convertinwarddate($date)
{	
$date_array = explode("-",$date); // split the array

$var_year = $date_array[0]; //day seqment

$var_day = $date_array[1]; //month segment

$var_month = $date_array[2]; //year segment

$new_date_format = "$var_year-$var_month-$var_day"; // join them together

return $new_date_format;

}
function FetchRecID($VarName,$VarCode,$ColumnName,$ColumnName1,$TableName)
{


   $FetchedRecID = 0;
 $VarName      = ucwords($VarName);

   $pdo = Database::connect();



   $QryTxt ="SELECT RecID, $ColumnName 

   			FROM $TableName 

   			WHERE $ColumnName = :VarName";

   

  

   $q = $pdo->prepare($QryTxt);

   $q->bindValue('VarName',$VarName);

   $q->execute();



  // $QryTxtResultRows = mysql_num_rows($QryTxtResult);

   

   $QryTxtResultRows = $q->rowCount();



 



   if($QryTxtResultRows > 0)



   		{

		 foreach($q->fetchAll(PDO::FETCH_ASSOC) as $row)

		

    	$FetchedRecID= $row['RecID'];



		}



		 



   else {



          $InsertNewQryTxt = "INSERT INTO $TableName($ColumnName,$ColumnName1) VALUES (:VarName,:VarCode)";	



		   $seq = $pdo->prepare($InsertNewQryTxt);

		    $seq->bindValue('VarName',$VarName);

			$seq->bindValue('VarCode',$VarCode);

			$seq->execute();



		  $FetchedRecID=$pdo->lastInsertId();	



		}		



   return $FetchedRecID;	



}   

function CreateDirectory($dir)
{
	if(!file_exists($dir))
	{
		mkdir($dir,0755,true);
	}
}

/*file Upload functions*/
function UploadFile($target_dir,$fileToUpload,$maxFileSize,$filePrefix1)

{
	
	
		$filePrefix = $filePrefix1.'_';
		//$filePrefix = $filePrefix.'_';
		
	$target_file = $target_dir.basename($fileToUpload["name"]);
	$ErrorMessage = '';
	$uploadOk = 1;
	$FileType = pathinfo($target_file,PATHINFO_EXTENSION);
	
	// Check if file already exists
	if (file_exists($target_file)) {
	    $ErrorMessage = "Sorry, file already exists.";
	    $uploadOk = 0;
	}
	// Check file size
	if ($maxFileSize!='' && $fileToUpload["size"] > $maxFileSize) {
	    $ErrorMessage =  "Sorry, your file is too large.";
	    $uploadOk = 0;
	}
	// Allow certain file formats
	if(($FileType!='png') && ($FileType!='PNG') && ($FileType!='jpg') && ($FileType!='JPG') && ($FileType!='jpeg') && ($FileType!='JPEG') ) {
	    $ErrorMessage =  "Sorry, only png and jpg files  allowed";
	    $uploadOk = 0;
	}
	// Check if $uploadOk is set to 0 by an error
	if ($uploadOk == 1) {
		CreateDirectory($target_dir);
	    if (move_uploaded_file($fileToUpload["tmp_name"], $target_file)) {

	    } else {
	        $ErrorMessage = "Sorry, there was an error uploading your file.";

	    }
	}
	return $ErrorMessage;
}

function DeleteFile($target_file){
	$ErrorMessage = '';
	$delOk = 1;
	// Check if file exists
	if (!file_exists($target_file)) {
	    $ErrorMessage = "Sorry, file does not exists.";
	    $delOk = 0;
	}
	if($delOk == 1)
	{
		if(!unlink($target_file))
			$ErrorMessage = "Sorry, there was an error deleting your file.";
	}
	return $ErrorMessage;
}


function GetFileNameFromFilePath($FilePath)
{
	$ArrFilePath = split('/',$FilePath);
	
	$FileName = $ArrFilePath[count($ArrFilePath)-1];
	$ArrFileName = split('_',$FileName);
	$FileName = $ArrFileName[1];
	
	return $FileName;
}


function checkDuplicate($table, $column, $value, $excludeCol, $excludeColVal)
{

	$pdo = Database::connect();
    //echo "SELECT * FROM ".$table." where ".$column." = :value and ".$excludeCol." != :excludeColVal"; exit;
	

	$q = $pdo->prepare("SELECT COUNT(*) AS CountRow FROM ".$table." where ".$column." = :value and ".$excludeCol." != :excludeColVal");

	$q->execute(array(':value' => $value, ':excludeColVal'=>$excludeColVal));

	$qDS		= $q->fetch();
	$CountRow	= $qDS['CountRow'];

	if ($CountRow > 0)

		return TRUE;

	else

		return FALSE;

	

}

function checkDouubleDuplicate($table, $column1, $column2, $value1,$value2, $excludeCol, $excludeColVal){

	$pdo = Database::connect();

	

	$q = $pdo->prepare("SELECT * FROM ".$table." where ".$column1." = :value1 and ".$column2." = :value2 and ".$excludeCol." != :excludeColVal");

	$q->execute(array(':value1' => $value1,':value2' => $value2, ':excludeColVal'=>$excludeColVal));



	$record = $q->fetchAll();

		if (count($record) > 0) 

		

		return TRUE;

		

	else

		return FALSE;

			

}


function checkTDuplicate($table, $column1, $column2,$column3, $value1,$value2,$value3, $excludeCol, $excludeColVal){

	$pdo = Database::connect();

	

	$q = $pdo->prepare("SELECT * FROM ".$table." where ".$column1." = :value1 and ".$column2." = :value2  and ".$column3." = :value3 and ".$excludeCol." != :excludeColVal");

	$q->execute(array(':value1' => $value1,':value2' => $value2, ':value3' => $value3, ':excludeColVal'=>$excludeColVal));



	$record = $q->fetchAll();

		if (count($record) > 0) 

		

		return TRUE;

		

	else

		return FALSE;

			

}

function CheckRefIntegrity($table, $column, $value)
{

	$pdo = Database::connect();
	$q = $pdo->prepare("SELECT COUNT(*) AS CountRow FROM ".$table." where ".$column." = :value ");
	$q->execute(array(':value' => $value));
	
	$qDS		= $q->fetch();
	$CountRow	= $qDS['CountRow'];
	
	if ($CountRow > 0)
		return TRUE;
	else
		return FALSE;

}



//Assign 3places after deciaml
function SetDecimalPlaces($AmountValue)
{
	$AmountValueArr		= explode('.',$AmountValue);
	if(isset($AmountValueArr[1]))
	{
		$AmountValueArr[1]	= '.'.str_pad($AmountValueArr[1],3,'0',STR_PAD_RIGHT);
	}
	else
	{
		$AmountValueArr[1]	= '.000';
	}
	$ReturnValue	= $AmountValueArr[0].$AmountValueArr[1];
	return $ReturnValue;
}

function SetZeroIfBlank($number)
{
	if($number=='')
	{
		$number=0;
	}
	return $number;
}

function SetBlankIfZero($number)
{
	if($number==0)
	{
		$number='';
	}
	return $number;
}




function SetIntegerZero($AmountValue)
{
	if($AmountValue!=NULL)
	{
		
			$AmountValueArr	= explode('.',$AmountValue);
			
			if($AmountValueArr[0]=='')
			{
				$AmountValueArr[0]	= '0.';
			}
			else if($AmountValueArr[0]=='-')
			{
				$AmountValueArr[0]	= $AmountValueArr[0].'0.';
			}
			else
			{
				$AmountValueArr[0]	= $AmountValueArr[0].'.';
			}	
		
			$ReturnValue	= $AmountValueArr[0].$AmountValueArr[1];
		
	}
	else
	{
		$ReturnValue = $AmountValue;
	}
	
	return $ReturnValue;
}





?>