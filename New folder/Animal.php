<link rel="stylesheet" href="Css/Animal.css">

<?php
include("Navbar.php");
//<link rel="stylesheet" href="Css/Animal.css">
if(getAdmin()==1){


?>


<div id="container">
    <div class="1"></div> 
    <div class="2">
   
                <nav>
                    <div class="nav nav-tabs" id="nav-tab" role="tablist">
                        <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home" aria-selected="true">Animal name</button>
                        <button class="nav-link" id="nav-cure-tab" data-bs-toggle="tab" data-bs-target="#nav-cure" type="button" role="tab" aria-controls="nav-cure" aria-selected="false">Cure</button>
                        <button class="nav-link" id="nav-loc-tab" data-bs-toggle="tab" data-bs-target="#nav-loc" type="button" role="tab" aria-controls="nav-loc" aria-selected="false">Location</button>
                    </div>
                </nav>
    
        <div class="tab-content" id="nav-tabContent">    
                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label"  >name</label>
                            <input type="email" class="form-control" id="exampleFormControlInput1"  required name="name" placeholder="Header...">
                        </div>
                        <br>
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label"  >Latin Name</label>
                            <input type="email" class="form-control" id="exampleFormControlInput1"  required name="lname" placeholder="Header...">
                        </div>

                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label"  >Header</label>
                            <input type="email" class="form-control" id="exampleFormControlInput1"   name="header" placeholder="Header...">
                        </div>
                        <br>
                        <div class="mb-3">
                            <label for="exampleFormControlTextarea1" class="form-label">Detail</label>
                            <textarea class="form-control" id="exampleFormControlTextarea1" rows="5"   name="detail"  placeholder="Detail..."></textarea>
                        </div>
                        <br>
                        <hr>
                        
                        <div class="mb-3">
                            <label for="formFileMultiple" class="form-label">Add Image(s)</label>
                            <input class="form-control" type="file" id="formFileMultiple" name="images" multiple>
                        </div>
                        
                        <div class="mb-3">
                            <label for="formFileMultiple" class="form-label">Add Video(s)</label>
                            <input class="form-control" type="file" id="formFileMultiple" name="videos" multiple>
                        </div>
                </div>
 

            <div class="tab-pane fade" id="nav-cure" role="tabpanel" aria-labelledby="nav-cure-tab">

                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Header</label>
                            <input type="email" class="form-control" id="exampleFormControlInput1" name="cureheader" placeholder="Header...">
                        </div>
                        <br>
                        <div class="mb-3">
                            <label for="exampleFormControlTextarea1" class="form-label">Detail</label>
                            <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="curetext" placeholder="Detail..."></textarea>
                        </div>
                        <br>
                        <hr>
                        
                        <div class="mb-3">
                            <label for="formFileMultiple" class="form-label">Add Image(s)</label>
                            <input class="form-control" type="file" id="formFileMultiple" name="cureimages" multiple>
                        </div>
                        
                        <div class="mb-3">
                            <label for="formFileMultiple" class="form-label">Add Video(s)</label>
                            <input class="form-control" type="file" id="formFileMultiple" name="curevideos" multiple>
                        </div>

            </div>
  

             <div class="tab-pane fade" id="nav-loc" role="tabpanel" aria-labelledby="nav-loc-tab">
                <!--<div class="dropdown">
                    <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton2" data-bs-toggle="dropdown" aria-expanded="false">
                       
                    </button>
                    <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="dropdownMenuButton2">
                        <li><a class="dropdown-item active" href="#"></a></li>
                        <li><a class="dropdown-item" href="#">Another action</a></li>
                        <li><a class="dropdown-item" href="#">Something else here</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#">Separated link</a></li>
                    </ul>
                </div>-->
                <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Location</label>
                            <input type="email" class="form-control" id="exampleFormControlInput1" name= "loc" placeholder="location...">
                        </div>
             </div>   

         <div id="container">
             <div></div>
            <div class="btn">      
                    <button type="submit" class="btn btn-secondary btn-sm" name="cancel">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm" name="save">Save</button>     
             </div>
            
             <div></div>
        </div>

    </form>
    </div>

    <div class="3"></div>       
</div>

<?php
   // include("Classes/Admin.php");

 if ($_SERVER["REQUEST_METHOD"] == "POST" and isset($_POST['save'])) {
     echo ".............";
    $name=$_REQUEST["name"];
    $lname=$_REQUEST["lname"];
//
    $header=$_REQUEST["header"];
    $text=$_REQUEST["text"];
    $images=$_REQUEST["images"];
    $videos=$_REQUEST["videos"];
//
    $cureheader=$_REQUEST["cureheader"];
    $curetext=$_REQUEST["curetext"];
    $cureimages=$_REQUEST["cureimages"];
    $curevideos=$_REQUEST["curevideos"];
//
    $location=$_REQUEST["location"];

    
  
        addAnimal($name,$lname);

        if(!empty($header) or !empty($text)){
            addDetail(getLastReccord(),$header,$text);
        }
        if(!empty($cureheader) or !empty($curetext)){
            addCure(getLastReccord(),$cureheader,$curetext);
        }
    }
    
}else{
    echo "You are not allow to add animal";
}
    // addCure($cureheader,$curetext,$cureimages,$curevideos);
    // addlocation($location);

