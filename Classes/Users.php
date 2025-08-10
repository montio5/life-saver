<?php
include ("DB.php");

function getTodayDate(){
    date_default_timezone_set("Asia/Tehran");
    return  date("Y-m-d");//" ".date("h:i:sa");
}
 function addArticle($header,$text){
    if(!empty($header)and !empty($text)){

    $sql="";
    if (getAdmin()==1) {
        $sql="INSERT INTO `article` (`header`, `text`, `isPublished`, `UserID`, `viewed`, `Date`) 
        VALUES ( ?, ?, '1', ?, '0', ?);";

    }else{
    $sql="INSERT INTO `article` (`header`, `text`, `isPublished`, `UserID`, `viewed`, `Date`) 
    VALUES ( ?, ?, '0', ?, '0', ?);";
        }
            $insql= $GLOBALS['con']->prepare($sql) or die("");
            $userID=getSession();
            $getDate=getTodayDate();

            $insql-> bind_param("ssis",$header,$text,$userID,$getDate);   
            if ( $insql->execute()=== TRUE) {
        
                    successMessage("ثبت مقاله موفقیت آمیز بود");
                    }else{
                    errorMessage("ثبت مقاله موفقیت آمیز نبود"); 
                                       }  
                                    } else{
                                        errorMessage("مقاله موفقیت آمیز نبود . مقاله نمیتواند متن نداشته باشد"); 
    
                                    }                                                                     
}

function addVideoArtivle($address,$ID){
    $insql="INSERT INTO `video`(`VideoID`, `address`, `CatID`, `AnimalID`, `ArticleID`)
     VALUES (NULL,'".$address."','3',NULL,'".$ID."')";
      if ($GLOBALS['con']->query($insql) === TRUE) {
        //echo "New record created successfully";
        } else {
            echo "Error: " . $insql . "<br>" . $GLOBALS['con']->error."";}                                                                      
    

}
function addImageArticle($address,$ID){
    $sql="INSERT INTO `image`( `address`, `CatID`, `AnimalID`, `ArticleID`) 
    VALUES (?,'3',NULL,?)";
       $insql= $GLOBALS['con']->prepare($sql) or die("");
       $insql-> bind_param("si",$address,$ID);   
       if ( $insql->execute()=== TRUE) {

               successMessage("ثبت عکس مقاله موفقیت آمیز بود");
               }else{
               errorMessage("ثبت عکس مقاله موفقیت آمیز نبود"); 
            }  

}
function getLastReccordArticle(){
    $sql="SELECT    * FROM   `article` ORDER BY ArticleID DESC LIMIT 1 " ;
    $result = $GLOBALS['con']->query($sql);
    if ($result->num_rows > 0) {
         while($row = $result->fetch_assoc()) {                    
                 return $row['ArticleID'];
                }
             }
}

function removeArticleText($ID){
    $sql="DELETE FROM `article` WHERE ArticleID=?";
    $insql= $GLOBALS['con']->prepare($sql) or die("");
       $insql-> bind_param("i",$ID);   
       if ( $insql->execute()=== TRUE) {
    //echo "<br>".$insql;
       // echo "here";
            if ($GLOBALS['con']->query($insql) === TRUE) {
                //successMessage("حذف متن مقاله موفقیت آمیز بود");

            } else {
                //errorMessage("حذف متن مقاله موفقیت آمیز نبود"); 

}
}
}
function removeArticleVideo($ID){
     $insql=  "DELETE FROM `video` WHERE `ArticleID`='".$ID."';";
    if ($GLOBALS['con']->query($insql) === TRUE) {
        } else {
            } 
}
function removeArticleImage($ID){
    try{
    $sql=  "DELETE FROM `image` WHERE `ArticleID`=?";
    $insql= $GLOBALS['con']->prepare($sql) or die("");
    $insql-> bind_param("i",$ID)or die("");   
    if ( $insql->execute()=== TRUE) {
        successMessage("حذف عکس مقاله موفقیت آمیز بود");

       } else {
        errorMessage("عکس مقاله حذف نشد");
    }
}catch(Exception $e) {
    }
}
function doesImageExists($ID){
    $sql="SELECT * FROM `image` WHERE ArticleID=?";
    $insql= $GLOBALS['con']->prepare($sql) or die("");
    $insql-> bind_param("i",$ID);
    $insql->execute();
    $result = $insql->get_result();
    if ($result->fetch_assoc()>0) {
         return true;               
         }else{
        return false;
        }
}

function removeArticle($ID){
    if(doesImageExists($ID)){
        removeArticleImage($ID);
    }
    removeArticleText($ID);
    errorMessage("حذف مقاله موفقیت آمیز بود");     

    if(getAdmin()==1){
        ?><script>window.location.href = "http://localhost/moeinhemmat_finalproject/Admin.php";</script><?php
    }else{
        ?><script>window.location.href = "http://localhost/moeinhemmat_finalproject/home.php";</script><?php

    }
}
function showWriter($ID){
    $sql="select users.name from article inner join users on article.UserID=users.UserID where
     article.ArticleID=?";
     $insql= $GLOBALS['con']->prepare($sql) or die("");
     $insql-> bind_param("i",$ID);
     $insql->execute();
     $result = $insql->get_result();
     while ($row = $result->fetch_assoc()) {
        return $row['name'];
     }
}
function showWriterID($ID){
    $sql="select users.name from article inner join users on article.UserID=users.UserID where
     article.ArticleID=?";
     $insql= $GLOBALS['con']->prepare($sql) or die("");
     $insql-> bind_param("i",$ID);
     $insql->execute();
     $result = $insql->get_result();
     while ($row = $result->fetch_assoc()) {
        return $row['UserID'];
     }
}
function getArticleUserID($ID){
    $sql="SELECT UserID FROM `article` WHERE ArticleID=".$ID;
    $result = $GLOBALS['con']->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['UserID'];
        }else{
            return 0;
        }
}
function ShowArticleHeader($ID){
    $sql="SELECT  `header` FROM `article` WHERE ArticleID=?";
    $insql= $GLOBALS['con']->prepare($sql) or die("");
    $insql-> bind_param("i",$ID);
    $insql->execute();
    $result = $insql->get_result();
    while ($row = $result->fetch_assoc()) {
            return $row['header'];
            }
                    }
function ShowArticleText($ID){
    $sql="SELECT  `text` FROM `article` WHERE ArticleID=?";
    $insql= $GLOBALS['con']->prepare($sql) or die("");
    $insql-> bind_param("i",$ID);
    $insql->execute();
    $result = $insql->get_result();
    while ($row = $result->fetch_assoc()) {
            return $row['text'];
            }
}

//==================================================
 function editArticle($ID,$header,$text){
     
    $sql="UPDATE `article` SET `header`=?,`text`=?,`Date`=?,`isPublished`='0' WHERE `ArticleID`=? ";

    $insql= $GLOBALS['con']->prepare($sql) or die("");
    $today=getTodayDate();
    $insql-> bind_param("sssi",$header,$text,$today,$ID);   
    if ( $insql->execute()=== TRUE) {
        successMessage("تغییر متن مقاله موفقیت آمیز بود");
            }else{
            errorMessage("تغییر متن مقاله موفقیت آمیز نبود"); 
         }  

    }                    




function getArticleImage($ID){
    $sql="SELECT * FROM `image` WHERE ArticleID=?" ;
    $insql= $GLOBALS['con']->prepare($sql) or die("");
     $insql-> bind_param("i",$ID);
     $insql->execute();
     $result = $insql->get_result();
     while ($row = $result->fetch_assoc()) {                    
                 return $row['address'];
                }
             }

function getAnimalImage($ID){
    $sql="SELECT * FROM `image` WHERE AnimalID=?" ;
    $insql= $GLOBALS['con']->prepare($sql) or die("");
     $insql-> bind_param("i",$ID);
     $insql->execute();
     $result = $insql->get_result();
     while ($row = $result->fetch_assoc()) {                 
                 return $row['address'];
                }
             }
