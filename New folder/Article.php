<link rel="stylesheet" href="Css/Animal.css">
<?php
include("Navbar.php");
?>




<form action="">
<div id="container">
  <form action="Home.php" method="POST">
<div></div>

<div>
      <ul class="nav nav-tabs" id="myTab" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button" role="tab" aria-controls="home" aria-selected="true">Home</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false">Profile</button>
      </li>
      </ul>
    <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
            <br>
                            <div class="mb-3">
                                <label for="exampleFormControlInput1" class="form-label">Header</label>
                                <input  class="form-control" id="exampleFormControlInput1" placeholder="Header...">
                            </div>
                            <div class="mb-3">
                                <label for="exampleFormControlTextarea1" class="form-label">Detail</label>
                                <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"  placeholder="Detail..."></textarea>
                            </div>

                        

            
            </div>
            <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                          <br>
                            <div class="mb-3">
                                <label for="formFileMultiple" class="form-label">Add Image(s)</label>
                                <input class="form-control" type="file" id="formFileMultiple" multiple>
                            </div>
                            <br>
                            <br>
                            <div class="mb-3">
                                <label for="formFileMultiple" class="form-label">Add Video(s)</label>
                                <input class="form-control" type="file" id="formFileMultiple" multiple>
                            </div>
            </div>
        </div>
        <div id="container">
                <div></div>
                  <div class="btn">      
                        <button type="submit" class="btn btn-secondary btn-sm">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm" name="save">Save</button>     
                  </div>
                  <?php
                  if ($_SERVER["REQUEST_METHOD"] == "POST" and isset($_POST['save'])) {
                    echo "here";
                      //
                      $header=$_REQUEST["header"];
                      $text=$_REQUEST["text"];

                      addArticle($header,$text);

                  }
                  ?>
                <div></div>
        </div>
</div>
<div></div>
</form>
</div>
</form>
<?php

