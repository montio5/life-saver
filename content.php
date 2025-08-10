<link rel="stylesheet" href="Css/content.css">

<?php
include ("navbar.php");
//=========================================================================
if($_SERVER['REQUEST_METHOD'] == "GET" and isset($_GET['approve'])) {  
  approveArticle($_GET["approve"]);
  ?><script>window.location.href = "http://localhost/moeinhemmat_finalproject/Admin.php";</script><?php

  }
  
  elseif (isset($_GET['edit'])) {
    $_SESSION["article"] = $_GET['edit'];
    ?><script>window.location.href = "http://localhost/moeinhemmat_finalproject/ArticleEdittion.php";</script><?php

  }
  else if (isset($_GET['reject'])) {
    if(getAdmin()==1){    
      rejectArticle($_GET['reject']);
      ?><script>window.location.href = "http://localhost/moeinhemmat_finalproject/Admin.php";</script><?php

    }
    else {
      rejectArticle($_GET['reject']);
      ?><script>window.location.href = "http://localhost/moeinhemmat_finalproject/Home.php";</script><?php

    }
  }
  elseif (isset($_GET['remove'])) {
    if(getAdmin()==1){    
      removeArticle($_GET['remove']);
      ?><script>window.location.href = "http://localhost/moeinhemmat_finalproject/Admin.php";</script><?php

    }
    else{
      removeArticle($_GET['remove']);
      ?><script>window.location.href = "http://localhost/moeinhemmat_finalproject/Home.php";</script><?php

    }

  }

//===========================================================================
try{
  $id = $_REQUEST["ID"] ??NULL;
  $type =$_REQUEST["type"]??NULL ;
  if($id==NULL or $type==NULL){
    ?><script>window.location.href = "http://localhost/moeinhemmat_finalproject/404.php";</script><?php

  }
else if ($_SERVER["REQUEST_METHOD"] == "GET") {


$sql="";
    if ($type=='Article') {
      $sql = "SELECT * FROM `article` WHERE ArticleID=?";
    }else if($type=='Animal'){
      $sql="SELECT * FROM `animal` WHERE `AnimalID`=?"; 
    }else if($type=='users'){
      $sql="SELECT * FROM `users` WHERE `UserID`=?"; 
    }

    $insql= $GLOBALS['con']->prepare($sql) or die("");
    $insql-> bind_param("i",$id);
    $insql->execute();
    $result = $insql->get_result();
    
    if ($result->num_rows > 0) {
      $row = $result->fetch_assoc();
      
?>
<!---------------------------------------------if article-->
<br>
<br>
<?php  if ($type=='Article') {
   if (isset($_GET['view'])) {
    addViewToArticle($id);

   }
            $sql1="SELECT * FROM `image` WHERE `ArticleID` =?";//just for load several image
            $insql1= $GLOBALS['con']->prepare($sql1) or die("");
            $insql1-> bind_param("i",$id);
            $insql1->execute();
            $result1 = $insql1->get_result();
               
   
echo '<div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">';
while($row1 = $result1->fetch_assoc()) {
  
 // echo "h".$row["address"];
echo '
<div class="carousel-indicators" >
  <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
</div>
<div class="carousel-inner">
  <div class="carousel-item active">
    <img src="media/'.$row1["address"].'" class="d-block w-100" alt="media/m.png">
  </div>
</div>';

}
echo '</div>';
 


  
 ?>
 
 <div style="background-color:white;">

 <br>
 <br>
 <p class="fs-1"><?php echo $row["header"]  ; ?></p>
 <?php

if(!empty(showWriter($row["ArticleID"]))){
  echo' <figcaption class="blockquote-footer">
  نویسنده : <cite title="Source Title">'.showWriter($row["ArticleID"]).'</cite>
</figcaption>';
}
?>
<p class="fw-bold"><?php //header ?></p>
<p class="fw-normal"><?php echo $row["text"];?></p>
<p class="fw-light"><?php echo $row["Date"]; ?></p>


<br>
<br>
<hr>
 <form action="content.php" method="Get">
   <?php
      if (doesArticlePublished($id)==false) {
        echo '<div class="text-center">';
        echo'<button type="submit" class="btn btn-success" name="approve" value="'.$row["ArticleID"].'"> انتشار <i class="fa fa-check"></i></button> &ensp;
        <button type="submit" class="btn btn-danger" name ="reject" value="'.$row["ArticleID"].'">رد صلاحیت چاپ <i class="fa fa-trash"></i></button>  &ensp;
        <button type="submit" class="btn btn-primary " name ="edit" value="'.$row["ArticleID"].'">اصلاح <i class="fa fa-edit"></i> </button>';

        echo '</div>';

      }else if( doesArticlePublished($id)==true and getAdmin()==1  or getSession()==getArticleUserID($id)){
        echo '<div class="text-center">';
        echo '<button type="submit" class="btn btn-danger" name ="remove" value="'.$row["ArticleID"].'">حذف <i class="fa fa-trash"></i> </button> &ensp;';
        echo '<button type="submit" class="btn btn-primary " name ="edit" value="'.$row["ArticleID"].'">اصلاح <i class="fa fa-edit"></i> </button>';
        echo '</div>';

  
      }
   ?>
  
</form>
</div>
 
<?php 
//=======================================================================================
    }elseif($type=='users'){
      ?>
 <div style="background-color:white;">
 <br>
 <br>
 <p class="fs-1"><?php echo $row["name"]  ; ?></p>
<p class="fw-bold"><?php //header ?></p>
<p class="fw-normal"><?php echo $row["username"];?></p>
<p class="fw-light"><?php echo $row["email"]; ?></p>

<br>
<br>
<hr>
 <form action="Admin.php" method="Get">
   <?php
       if(getAdmin()==1 ){
        echo '
        <div class="text-center"><button type="submit" class="btn btn-danger" name ="removeUser" value="'.$row["UserID"].'">حذف کاربر <i class="fa fa-trash"></i></button>
        </div>';
     
      }
   ?>
  
</form>
</div>
<?php
//=======================================================================================
}elseif($type=='Animal'){ 
  $sql1="SELECT * FROM `image` WHERE  `CatID`=2 and `AnimalID`  =?";
  
  $insql1= $GLOBALS['con']->prepare($sql1) or die("");
  $insql1-> bind_param("i",$id);
  $insql1->execute();
  $result1 = $insql1->get_result();
if ($result1->num_rows > 0) {
 
  echo '<div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">';
  while($row1 = $result1->fetch_assoc()) {
    
  echo '
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="media/'.$row1["address"].'" class="d-block w-100" alt="media/'.$row1["address"].'">
    </div>
  </div>
  ';
  
  }
  echo '</div>  ';
}
echo '
<div style="background-color:white">
<br><br>
<h1 class="fs-1">'. $row["name"].'</h1>
<h2 class="fw-bold">'.$row["latinName"].'</h2>';

 $sql2= 'SELECT * FROM `animaldetail` WHERE AnimalID=?';
 $insql2= $GLOBALS['con']->prepare($sql2) or die("");
 $insql2-> bind_param("i",$id);
 $insql2->execute();
 $result2 = $insql2->get_result();  
  if ($result2->num_rows > 0) {
    $row2= $result2->fetch_assoc();
    
  ?>
<br>
<br>

<p class="fw-bold"><?php echo $row2["header"] ; ?></p>
<p class="fw-normal"><?php echo $row2["text"] ; ?></p>
<br>
<br>

<br>
<br>
<?php  }
if(!empty(findAnimalLocation($id))){
 echo "محل زندگی : ".findAnimalLocation($id);
}
 //=====================
 $sql5="SELECT * FROM `image` WHERE  `CatID`=1 and `AnimalID`  =?";
 $insql5= $GLOBALS['con']->prepare($sql5) or die("");
 $insql5-> bind_param("i",$id);
 $insql5->execute();
 $result5 = $insql5->get_result();
 if ($result5->num_rows > 0) {

 echo '<div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">';
 while($row5 = $result5->fetch_assoc()) {
   
  // echo "h".$row["address"];
 echo '
 <div class="carousel-indicators">
   <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
 </div>
 <div class="carousel-inner">
   <div class="carousel-item active">
     <img src="media/'.$row5["address"].'" class="d-block w-100" alt="media/m.png">
   </div>
 </div>';
 
 }
 echo '</div>';
}

 //====================
$sql3='SELECT * FROM `cure` WHERE AnimalID=?';
$insql3= $GLOBALS['con']->prepare($sql3) or die("");
$insql3-> bind_param("i",$id);
$insql3->execute();
$result3 = $insql3->get_result();

if ($result3->num_rows > 0) {
  $row3= $result3->fetch_assoc()
?>
<hr>
<p class="fs-2">نحوه درمان</p>
<p class="fw-bold"><?php echo $row3["header"] ;?></p>
<p class="fw-normal"><?php echo $row3["text"] ;?></p>
<br>
<br>


<?php 

         
}?>


<?php
echo '<form action="Admin.php" method="GET">';
 if(getAdmin()==1){
  echo '
  <div class="text-center"><button type="submit" class="btn btn-danger " name ="removeAnimal" value ="'.$id.'">حذف <i class="fa fa-trash"></i></button>
  </div>';

}  
echo '</form></div>';

}//row=0

    }
}//type and id exists
else{  
  ?><script>window.location.href = "http://localhost/moeinhemmat_finalproject/404.php";</script><?php
}
}catch(Exception $e){
  $error = array("error" => $e->getMessage());

  ?><script>window.location.href = "http://localhost/moeinhemmat_finalproject/404.php";</script><?php

}
