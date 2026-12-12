<?php
class Database1
{
    private static $dbName = 'tp_tulip_retail_sales_emp' ;
    private static $dbHost = 'localhost' ;
    private static $dbUsername = 'root';
    private static $dbUserPassword = '';
	/*private static $dbName = 'bhaktaniwas_demo' ;
    private static $dbServer = 'USER-PC\SQLEXPRESS' ;
    private static $dbUsername = 'sa';
    private static $dbUserPassword = 'sa@123';*/
     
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
          self::$cont =  new PDO( "mysql:host=".self::$dbHost.";"."dbname=".self::$dbName, self::$dbUsername, self::$dbUserPassword); 
		  
		 // self::$cont = new PDO("sqlsrv:Server=".self::$dbServer.";Database=".self::$dbName , self::$dbUsername, self::$dbUserPassword);
          self::$cont->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//self::$cont->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
		  self::$cont-> exec("SET CHARACTER SET utf8");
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