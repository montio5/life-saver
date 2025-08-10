<link rel="stylesheet" href="Css/Animal.css">

<?php
include("Navbar.php");
//<link rel="stylesheet" href="Css/Animal.css">
if(getAdmin()==1){


?>




<div id="container">
<div></div>
<form action="Animal.php" method="POST"enctype="multipart/form-data">

<div>

<ul class="nav nav-tabs" id="myTab" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button" role="tab" aria-controls="home" aria-selected="true">حیوان</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false">درمان</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="loc-tab" data-bs-toggle="tab" data-bs-target="#loc" type="button" role="tab" aria-controls="loc" aria-selected="false">مکان</button>
      </li>
</ul>
<div class="tab-content" id="myTabContent" style="background-color: white;">
            <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
            <br>
            <br>
                            <div class="mb-3">
                                <label for="exampleFormControlInput1" class="form-label">نام </label>
                                <input  class="form-control" id="exampleFormControlInput1" name='name' requiered placeholder="name...">
                            </div>
                            <div class="mb-3">
                                <label for="exampleFormControlInput1" class="form-label">نام لاتین(انگلیسی)</label>
                                <input  class="form-control" id="exampleFormControlInput1" name='lname' requiered placeholder="latin name...">
                            </div>
                            <hr>
                            <div class="mb-3">
                                <label for="exampleFormControlInput1" class="form-label">سر تیتر</label>
                                <input  class="form-control" id="exampleFormControlInput1" name='header' placeholder="Header...">
                            </div>
                            <div class="mb-3">
                                <label for="exampleFormControlTextarea1" class="form-label">بدنه مقاله</label>
                                <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name='text' placeholder="Detail..."></textarea>
                            </div>
                            <div class="mb-3">
                                <form action="Animal.php" method="POST" enctype="/Media/">
                                <label for="formFile" class="form-label">عکس</label>
                                <input class="form-control" type="file" id="formFile" name="animalImage" >
                                </form>
                            </div>
                            
                            <br>
                            <br>
                            <!--<div class="mb-3">
                                <label for="formFile" class="form-label">Add Video</label>
                                <input class="form-control" type="file" id="formFile" >
                            </div>-->
            </div>                 
   
       
            <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                <br>
                <br>
                            <div class="mb-3">
                                <label for="exampleFormControlInput1" class="form-label">سرتیتر درمان</label>
                                <input  class="form-control" id="exampleFormControlInput1" name='cureheader' placeholder="Header...">
                            </div>
                            <div class="mb-3">
                                <label for="exampleFormControlTextarea1" class="form-label">جزییات درمان</label>
                                <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name='curetext' placeholder="Detail..."></textarea>
                            </div>
                          <br>
                            <br>
                            <div class="mb-3">
                                <label for="formFile" class="form-label">عکس</label>
                                <input class="form-control" type="file" id="formFile" name="cureImage">
                            </div>
                            <br>
                            <br>
                            <!--<div class="mb-3">
                                <label for="formFileMultiple" class="form-label">Add Video(s)</label>
                                <input class="form-control" type="file" id="formFileMultiple" multiple>
                            </div>-->

            </div>    
            <div class="tab-pane fade" id="loc" role="tabpanel" aria-labelledby="loc-tab">
                <br>
                <br>
                            <div class="mb-3">
                                <label for="exampleFormControlInput1" class="form-label">مکان</label>
                                <input  class="form-control" id="exampleFormControlInput1" name='location' placeholder="location...">
                            </div> 
                            <br>
                            <br> 
            </div>             
    </div>      
                  
                <div id="container">
                <div></div>
                  <div class="btn">      
                       <!-- <button type="submit" class="btn btn-secondary btn-sm">Cancel</button>-->
                        <button type="submit" class="btn btn-primary " name="save">Save</button>     
                  </div>

                <div></div>
        </div>
</div>
</form>

<div></div>
</div>





<?php
 if ($_SERVER["REQUEST_METHOD"] == "POST" and isset($_POST['save'])) {

    $name=$_REQUEST["name"];
    $lname=$_REQUEST["lname"];
//
   $header=$_REQUEST["header"];
   $text=$_REQUEST["text"];
//    $images=$_REQUEST["images"];
//    $videos=$_REQUEST["videos"];
//
   $cureheader=$_REQUEST["cureheader"];
   $curetext=$_REQUEST["curetext"];
//    $cureimages=$_REQUEST["cureimages"];
//    $curevideos=$_REQUEST["curevideos"];
//
   $location=$_REQUEST["location"];

   

       
    if(!empty($name)and !empty($lname)){
            addAnimal($name,$lname);
       if(!empty($_FILES["animalImage"]["name"])) {
                $targetDir = "D:/App/wamp64/www/Moeinhemmat_FinalProject/Media/";
                $fileName = $_FILES["animalImage"]["name"];
                $targetFilePath = $targetDir . $fileName;
                $tempName = $_FILES["animalImage"]["tmp_name"];
                $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);
                                
                $allowTypes = array('jpg', 'png', 'jpeg', 'gif');
                if (in_array($fileType, $allowTypes)) {
                if (move_uploaded_file($tempName, $targetFilePath)) {
                addImage($fileName,2,getLastReccord());
                //echo "image added ";
                }
            }else{
                errorMessage("فرمت عکس مجاز نمی باشد");
              }
       }
       if(!empty($_FILES["cureImage"]["name"])) {
        $targetDir = "D:/App/wamp64/www/Moeinhemmat_FinalProject/Media/";
        $fileName = $_FILES["cureImage"]["name"];
        $targetFilePath = $targetDir . $fileName;
        $tempName = $_FILES["cureImage"]["tmp_name"];
        $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);
                        
        $allowTypes = array('jpg', 'png', 'jpeg', 'gif');
        if (in_array($fileType, $allowTypes)) {
        if (move_uploaded_file($tempName, $targetFilePath)) {
        addImage($fileName,1,getLastReccord());
        // echo "image added ";
        }
    }else{
        errorMessage("فرمت عکس مجاز نمی باشد");
      }
       }
       if(!empty($header) or !empty($text)){
        addDetail(getLastReccord(),$header,$text);
       }
       if(!empty($cureheader) or !empty($curetext)){
           addCure(getLastReccord(),$cureheader,$curetext);
       }
       if(!empty($location) ){
        addlocation(getLastReccord(),NUll,NULL,$location);
    }
}else{
    errorMessage("حیوان نمیتواند اسم نداشته باشد");
}
   }


}else{
    ?><script>window.location.href = "http://localhost/moeinhemmat_finalproject/404.php";</script><?php

    
    
}