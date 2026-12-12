<?php
class Database
{
    public static $dbName = 'Mx_Retail_Sale_2024' ;////Mx_Retail_Sale_New MX_retail_sale
    public static $dbHost = 'localhost' ;
    public static $dbUsername = 'ytsadmin';
    public static $dbUserPassword = 'ytsadmin';
	
     
    private static $cont  = null;
     
    public function __construct() {
        die('Init function is not allowed');
    }
     
    public static function connect()
    {
       // One connection through whole application
       if ( null == self::$cont )
       {     
        try
        {
			//date_default_timezone_set("Asia/Muscat");
			//$timezone = date_default_timezone_get();
			//$initArr = array(\PDO::MYSQL_ATTR_INIT_COMMAND => "SET time_zone = '+00:00'");
			
          self::$cont =  new PDO( "mysql:host=".self::$dbHost.";"."dbname=".self::$dbName, self::$dbUsername, self::$dbUserPassword,array(PDO::MYSQL_ATTR_LOCAL_INFILE=>1)); //mysql
		  
		  //self::$cont = new PDO("sqlsrv:Server=".self::$dbServer.";Database=".self::$dbName , self::$dbUsername, self::$dbUserPassword);
		  
          self::$cont->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		  
		  
		  //self::$cont->exec("SET CHARACTER SET utf8"); //mysql
		 //date_default_timezone_set("Asia/Kolkata");
		 //self::$cont->exec("SET time_zone='Asia/Muscat'"); //sql
			
			
		  self::$cont->exec("SET `time_zone` = '".date('P')."'"); //mysql
		  
        }
        catch(PDOException $e)
        {
          die($e->getMessage()); 
        }
       }
       return self::$cont;
    }
     
    public static function disconnect()
    {
        self::$cont = null;
    }
}
?>