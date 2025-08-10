<link rel="stylesheet" href="Css/Animal.css">
<?php
include("Navbar.php");
if(getSession()!=null){
?>




<div id="container">
<div></div>
<form action="Article.php" method="POST" enctype="multipart/form-data">

<div >

<ul class="nav nav-tabs" id="myTab" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button" role="tab" aria-controls="home" aria-selected="true">مقاله</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false">جزئیات</button>
      </li>
</ul>
<div class="tab-content" id="myTabContent" style="background-color: white;">
            <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
            <br>
                            <div class="mb-3">
                                <label for="exampleFormControlInput1" class="form-label">عنوان مقاله</label>
                                <input  class="form-control" id="exampleFormControlInput1" name='header' placeholder="Header...">
                            </div>
                            <div class="mb-3">
                                <label for="exampleFormControlTextarea1" class="form-label">بدنه مقاله</label>
                                <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name='text' placeholder="Detail..."></textarea>
                            </div>
            </div>                 
   
       
            <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                          <br>
                            <br>
                            <div class="mb-3">
                                <label for="formFile" class="form-label">عکس</label>
                                <input class="form-control" type="file" id="formFile"name="fileToUpload" >
                            </div>
                       <br>
                            <br>
                         <!--   <div class="mb-3">
                                <label for="formFileMultiple" class="form-label">Add Video(s)</label>
                                <input class="form-control" type="file" id="formFileMultiple" multiple>
                            </div>-->

            </div>  
            <div id="container">
                <div></div>
                  <div class="btn">      
                       <!-- <button type="submit" class="btn btn-secondary btn-sm">Cancel</button>-->
                        <button type="submit" class="btn btn-primary " name="save">ذخیره</button>     
                  </div>               
    </div>      
                  
              
                  <?php


if(isset($_POST["save"])){
  $header=$_REQUEST["header"];
    $text=$_REQUEST["text"];

  addArticle($header,$text);


  if(!empty($_FILES["fileToUpload"]["name"])) {
    $targetDir = "D:/App/wamp64/www/Moeinhemmat_FinalProject/Media/";
    $fileName = $_FILES["fileToUpload"]["name"];
    $targetFilePath = $targetDir . $fileName;
    $tempName = $_FILES["fileToUpload"]["tmp_name"];
    $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);
                    
    $allowTypes = array('jpg', 'png', 'jpeg', 'gif');
    if (in_array($fileType, $allowTypes)) {
    if (move_uploaded_file($tempName, $targetFilePath)) {
      addImageArticle($fileName,getLastReccordArticle());
    }
}else{
  errorMessage("فرمت عکس مجاز نمی باشد");
}
}
}


     ?>
                <div></div>
        </div>
</div>
</form>

<div></div>
</div>
<?php
}else{
  ?><script>window.location.href = "http://localhost/moeinhemmat_finalproject/404.php";</script><?php

}