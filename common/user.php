<?php
class USER
{
    private $db;
 
    function __construct()
    {
      $this->db = Database::connect();
    }
 
    public function login($uname,$upass)
    {
       try
       {
          $stmt = $this->db->prepare("SELECT * FROM user WHERE Username=:uname");
          $stmt->execute(array(':uname'=>$uname));
		  $stmt->execute();
          $userRow = $stmt->fetch(PDO::FETCH_ASSOC);
          //if($stmt->rowCount() > 0)
         // {
             //if(password_verify($upass, $userRow['Password']))
             if($upass == $userRow['Password'])
             {
				$CurrentDateTime= date('Y-m-d H:i:s');
				
                $_SESSION['session_userid_MXRS'] = $userRow['RecID'];
                $_SESSION['session_user_displayName_MXRS'] = $userRow['Username'];
				$_SESSION['session_user_AliasName_MXRS'] = $userRow['UsernameAlias'];
				//$_SESSION['session_user_UserPhoto_ofo'] = $userRow['UserPhoto'];
				
						$update_query="UPDATE user set LastAccessDateTime=:CurrentDateTime
						WHERE RecID=:UserRecID ";
						$uq = $this->db->prepare($update_query);
						$uq->bindValue('CurrentDateTime', $CurrentDateTime);	
						$uq->bindValue('UserRecID',$userRow['RecID']);
						$uq->execute();
                return  true;
             }
             else
             {
                return false;
             }
        //  }
		  
       }
       catch(PDOException $e)
       {
           echo $e->getMessage();
       }
   }
   
   
 
   public function is_loggedin()
   {
      if(isset($_SESSION['session_userid_MXRS']) != "" && isset($_SESSION['session_user_displayName_MXRS']) != "")
      {
         return true;
      }
      else
      {
	  	return false;
	  }
   }
 
   public function redirect($url)
   {
       header("Location: $url");
   }
 
   public function logout()
   {
        session_destroy();
        unset($_SESSION['session_userid_MXRS']);
        unset($_SESSION['session_user_displayName_MXRS']);
		// unset($_SESSION['session_user_UserPhoto_ofo']);
        return true;
   }
}
?>