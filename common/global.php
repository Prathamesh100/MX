<?php

session_start();

require 'database.php';

require 'database1.php';
include_once 'user.php';
$user = new USER();

//require 'navigationbar.php';

//date_default_timezone_set("Asia/Kolkata");
//date_default_timezone_set("Asia/Muscat");

//Added By Tejasvi 19/04/2017
define("LOCAL_PATH_ROOT", $_SERVER["DOCUMENT_ROOT"]);
$filelocation=LOCAL_PATH_ROOT.'/RS/';

if(isset($_SESSION['session_userid_MXRS']))
{
	$LoggedInUser=$_SESSION['session_userid_MXRS'];
	$LoggedInUserName=$_SESSION['session_user_displayName_MXRS'];
}

require 'functions.php';

?>