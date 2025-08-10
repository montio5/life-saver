<?php
        session_start();
        //$_SESSION["ID"]=4;

         $con = mysqli_connect("localhost","root","1234","lifesaver");
            if (mysqli_connect_errno()) {
            echo "Failed to connect to MySQL: " . mysqli_connect_error();
            exit();}
        
        function register($name,$username,$password,$password2,$email){
           
            if($name and $username and $password and $email!=null){ 
                if($password==$password2){
                if(findSameUsername($username)==false){ 
                    if(findSameEmail($email)==false){
                $str="INSERT INTO `users` ( `IsAdmin`, `name`, `username`, `password`, `email`) VALUES ( 0, ?,?,?,?);";
                $insql= $GLOBALS['con']->prepare($str) or die("");
                $insql-> bind_param("ssss",$name,$username,$password,$email);
                    
                    if ( $insql->execute()=== TRUE) {
                        ?><script>window.location.href = "http://localhost/moeinhemmat_finalproject/Home.php";</script><?php
                        successMessage("ثبت نام موفقیت آمیز بود");
                        return null;
                    } else {
                        return "ثبت نام نا موفق";
                    }
                    }else{
                        return "ایمیل  تکراری است";

                    }
                } else{
                    return "نام کاربری تکراری است";
                }
            }else{
                 return "پسورد ها با هم تطابق ندارند";
            } 
            }else{
                return "فیلد خالی وجود دارد";
            }                            
        
    }                    
        function findSameUsername($username){
            $sql = "SELECT * FROM `users` WHERE username=?";
            $insql= $GLOBALS['con']->prepare($sql) or die("");
            $insql-> bind_param("s",$username);
            $insql->execute();
            $result = $insql->get_result();
            if ($result->fetch_assoc()>0) {
                return true;               
                 }else{
                return false;
                }
}
        function findSameEmail($email){
            $sql = "SELECT * FROM `users` WHERE email=?";
            $insql= $GLOBALS['con']->prepare($sql) or die("");
            $insql-> bind_param("s",$email);
            $insql->execute();
            $result = $insql->get_result();
            if ($result->fetch_assoc()>0) {
                 return true;               
                 }else{
                return false;
                }
        }
        function login($uname,$pass){
            $sql = "SELECT * FROM `users` WHERE `username`=? and `password`=?";
            $insql= $GLOBALS['con']->prepare($sql) or die("");
            $insql-> bind_param("ss",$uname,$pass);
            $insql->execute();
            $result = $insql->get_result();
            while ($row = $result->fetch_assoc()) {
                successMessage("خوش آمدید");
        
              setSession($row["UserID"]);
              isAdmin($row["UserID"]);
            if(getAdmin()==1){
                //header("Location:admin.php");
                //exit(header("Location:admin.php"));
                
                ?><script>window.location.href = "http://localhost/moeinhemmat_finalproject/admin.php";</script><?php
              }else{
                ?><script>window.location.href = "http://localhost/moeinhemmat_finalproject/Home.php";</script><?php
              }
                          return true;
                              }

        }   
        function addViewToArticle($ID){
            $sql = "SELECT viewed FROM `article` WHERE ArticleID=?";
            $insql= $GLOBALS['con']->prepare($sql) or die("");
            $insql-> bind_param("i",$ID);
            $insql->execute();
            $result = $insql->get_result();
            while ($row = $result->fetch_assoc()) {
                $view=$row["viewed"];
                $view=$view+1;
               $sql= "UPDATE `article` SET `viewed`=? WHERE ArticleID=?"; 
               $insql= $GLOBALS['con']->prepare($sql) or die("");
               $insql-> bind_param("ii",$view,$ID);
               $insql->execute();
            
            }
        }
        
        function isAdmin($ID){
            $sql = "select isAdmin from users where userID=?";
            $insql= $GLOBALS['con']->prepare($sql) or die("");
            $insql-> bind_param("i",$ID);
            $insql->execute();
            $result = $insql->get_result();
            while ($row = $result->fetch_assoc()) {
                $_SESSION["admin"]=$row["isAdmin"];
                            }
            
        }

        function setSession($ID){
            $_SESSION["ID"] = $ID;
        }
        function getSession(){
            try {
                return $_SESSION["ID"]?? null;
            } catch (Exception $e) {
                return NULL;            }
        }
        function getAdmin(){
                return  $_SESSION["admin"]?? null;
        }
        function logout(){
            setSession(Null);
            $_SESSION["admin"]=NULL;
            return "Home.php";

        }

        //==================================================================
        function findAnimalLocation($ID){
            $sql="select location.state from location inner join animal on location.AnimalID=animal.AnimalID where
            animal.AnimalID=?";
            $insql= $GLOBALS['con']->prepare($sql) or die("");
            $insql-> bind_param("i",$ID);
            $insql->execute();
            $result = $insql->get_result();
            while ($row = $result->fetch_assoc()) {
                return $row["state"];
            }
        }
    
        function successMessage($str){  
            echo '<svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
            <symbol id="check-circle-fill" fill="currentColor" viewBox="0 0 16 16">
            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
            </symbol>
            <symbol id="info-fill" fill="currentColor" viewBox="0 0 16 16">
            <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"/>
            </symbol>
            <symbol id="exclamation-triangle-fill" fill="currentColor" viewBox="0 0 16 16">
            <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
            </symbol>
                </svg>
       
       
       
            <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
            <symbol id="info-fill" fill="currentColor" viewBox="0 0 16 16">
                <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"/>
            </symbol>
            </svg>
            <div class="alert alert-success d-flex align-items-center" style="direction: ltr;" role="alert">
                <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:"><use xlink:href="#check-circle-fill"/></svg>
                <div>
                '.$str.'
                </div>
            </div>';
            }
     function errorMessage($str){
        echo '<svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
        <symbol id="check-circle-fill" fill="currentColor" viewBox="0 0 16 16">
          <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
        </symbol>
        <symbol id="info-fill" fill="currentColor" viewBox="0 0 16 16">
          <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"/>
        </symbol>
        <symbol id="exclamation-triangle-fill" fill="currentColor" viewBox="0 0 16 16">
          <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
        </symbol>
      </svg>
      <div class="alert alert-warning d-flex align-items-center" style="direction: ltr;" role="alert">
        <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Warning:"><use xlink:href="#exclamation-triangle-fill"/></svg>
        <div>
                '.$str.'
                </div>
        </div>';
     }