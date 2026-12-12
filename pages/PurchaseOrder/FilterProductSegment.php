<?php

include 'common/database.php';

if (isset($_GET['term']))

{

$term=$_GET['term'];

 $return_arr = array();

$SelectContactNameQry = mysql_query("SELECT DISTINCT ProductSegment FROM productsegment 
									WHERE ProductSegment LIKE '$term%' ORDER BY ProductSegment")or die(mysql_error());



		while($row = mysql_fetch_array($SelectContactNameQry))

		{

	//	$ContactRecID =  $row['RecID'];

		$ProductSegment =  $row['ProductSegment'];
		
		

		 array_push($return_arr, array('value' => $ProductSegment));

    

		}



    





    /* Toss back results as json encoded array. */

    echo json_encode($return_arr);

}



?>