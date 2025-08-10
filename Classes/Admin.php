<?php
include ("Users.php");

function removeUser($ID){
    $insql="DELETE FROM `users` WHERE UserID=?";
    $insql= $GLOBALS['con']->prepare($insql) or die("");
    $insql-> bind_param("i",$ID);   
    if ( $insql->execute()=== TRUE) {
                    successMessage("حذف کاربر موفقیت آمیز بود");
                    }else{
                    errorMessage("حذف کاربر موفقیت آمیز نبود");
                        }   
}

function addVideo($address,$Cat,$ID){
    $insql="INSERT INTO `video`(`VideoID`, `address`, `CatID`, `AnimalID`, `ArticleID`)
     VALUES (NULL,'".$address."','".$Cat."','".$ID."',NULL)";
      if ($GLOBALS['con']->query($insql) === TRUE) {
        } else {
           // echo "Error: " . $insql . "<br>" . $GLOBALS['con']->error."";}                                                                      

}
}
function addImage($address,$Cat,$ID){
    $insql="INSERT INTO `image`(`ImageID`, `address`, `CatID`, `AnimalID`, `ArticleID`) 
     VALUES (NULL,'".$address."','".$Cat."','".$ID."',NULL)";
     if ($GLOBALS['con']->query($insql) === TRUE) {
       //echo "New record created successfully";
       } else {
          // echo "Error: " . $insql . "<br>" . $GLOBALS['con']->error."";}                                                                      
       }

}
function approveArticle($ID){
    $insql= "UPDATE `article` SET `isPublished`='1' WHERE `ArticleID`=?";
    $insql= $GLOBALS['con']->prepare($insql) or die("");
    $insql-> bind_param("i",$ID);   
    if ( $insql->execute()=== TRUE) {
            successMessage("تایید مقاله موفقیت آمیز بود");
            }else{
            errorMessage("تایید مقاله موفقیت آمیز نبود");
                }
 }
 
function rejectArticle($ID){
    removeArticle($ID);
}
//===============================================


function addAnimal($name,$lname){
    $insql=  "INSERT INTO `animal`( `name`, `latinName`) VALUES (?,?)";
    $insql= $GLOBALS['con']->prepare($insql) or die("");
    $insql-> bind_param("ss",$name,$lname);   
    if ( $insql->execute()=== TRUE) {
        successMessage("حیوان ذخیره شد");      
                }
                  else {
        errorMessage("نام حیوان متاسفانه اضافه نشد");
                } 

}

function getLastReccord(){
    $sql="SELECT    * FROM      Animal ORDER BY  AnimalID DESC LIMIT 1;" ;
    $result = $GLOBALS['con']->query($sql);
    if ($result->num_rows > 0) {
         while($row = $result->fetch_assoc()) {                    
                 return $row['AnimalID'];
                }
             }
}
function addDetail($ID,$header,$text){
    $insql="INSERT INTO `animaldetail`(`DetailID`, `AnimalID`, `header`, `text`) VALUES (NULL,?,?,?)";
    $insql= $GLOBALS['con']->prepare($insql) or die("حیوان");
    $insql-> bind_param("iss",$ID,$header,$text);   
    if ( $insql->execute()=== TRUE) {

        } else {
            errorMessage("جزئیات حیوان  متاسفانه اضافه نشد");}

}
function addCure($ID,$cureheader,$curetext){
    $insql=   "INSERT INTO `cure`( `AnimalID`, `header`, `text`) VALUES (?,?,?)";
    $insql= $GLOBALS['con']->prepare($insql) or die("");
    $insql-> bind_param("iss",$ID,$cureheader,$curetext);   
    if ( $insql->execute()=== TRUE) {
        } else {
           errorMessage("درمان متاسفانه اضافه نشد");
        } 
}
function addlocation($ID,$X,$Y,$state){
    $insql= "INSERT INTO `location`( `X`, `Y`, `AnimalID`, `state`) VALUES (NULL,NULL,?,?)";
    $insql= $GLOBALS['con']->prepare($insql) or die("");
    $insql-> bind_param("is",$ID,$state);   
    if ( $insql->execute()=== TRUE) {
        } else {
            errorMessage("درمان متاسفانه اضافه نشد");
        }
    }
function getAnimalName($ID){
        $sql="SELECT * FROM `animal` WHERE AnimalID =".$ID;
        $result = $GLOBALS['con']->query($sql);
        if ($result->num_rows > 0) {
             while($row = $result->fetch_assoc()) {                    
                     return $row['name'];
                    }
                 }
}

 function editAnimal($ID){
}

 function removeAnimal($ID){
    $sql="DELETE FROM `location` WHERE AnimalID=".$ID;
    if ($GLOBALS['con']->query($sql) === TRUE) {
        //echo "New record deleted successfully";
        } else {
            echo "Error: " . $sql . "<br>" . $GLOBALS['con']->error."";}  

    $sql="DELETE FROM `animaldetail` WHERE AnimalID=".$ID;
    if ($GLOBALS['con']->query($sql) === TRUE) {
        //echo "New record deleted successfully";
        } else {
            echo "Error: " . $sql . "<br>" . $GLOBALS['con']->error."";}  

    $sql="DELETE FROM `image` WHERE AnimalID=".$ID;
    if ($GLOBALS['con']->query($sql) === TRUE) {
        //echo "New record deleted successfully";
        } else {
            echo "Error: " . $sql . "<br>" . $GLOBALS['con']->error."";}  

    $sql="DELETE FROM `animal` WHERE AnimalID=".$ID;
    if ($GLOBALS['con']->query($sql) === TRUE) {
        //echo "New record deleted successfully";
        } else {
            echo "Error: " . $sql . "<br>" . $GLOBALS['con']->error."";}  

}

function showArticlesForReview(){

}
 function doesArticlePublished($ID){
    $sql="SELECT isPublished FROM `article` WHERE ArticleID=".$ID;
    $result = $GLOBALS['con']->query($sql);
    if ($result->num_rows > 0) {
         $row = $result->fetch_assoc() ;                   
                if($row['isPublished']==0){
                    return false;
                }
                   else{return true;} 
             }
}
function getVideoOfAnimal($ID){
    $sql="SELECT * FROM `video` WHERE AnimalID =".$ID;
    $result = $GLOBALS['con']->query($sql);
    if ($result->num_rows > 0) {
         while($row = $result->fetch_assoc()) {                    
                 return $row['address'];
                }
             }
}
//$GLOBALS['con'] -> close();

// }
//removeUser(3);
//rejectArticle(5);
//approveArticle(1);
//addImage("mmm",1,2);
//addVideo("mmm",1,2);

//echo addAnimal("rr","rrrrrr");
//echo getLastReccord();

