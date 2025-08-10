<?php
include ("navbar.php")
?>
<!--
<div class="card mb-3" style="max-width: 540px;">
  <div class="row g-0">
    <div class="col-md-4">
      <img src="..." class="img-fluid rounded-start" alt="...">
    </div>
    <div class="col-md-8">
      <div class="card-body">
        <h5 class="card-title">Card title</h5>
        <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
        <p class="card-text"><small class="text-muted">Last updated 3 mins ago</small></p>
      </div>
    </div>
  </div>
</div>
<div class="btn-group">
  <a href="admin.php" class="btn btn-primary active" aria-current="page">Admin</a>
  <a href="Animal.php" class="btn btn-primary">Add Animal</a>
  <a href="Article.php" class="btn btn-primary">Add Article</a>
</div>-->

<?php

if(getAdmin()==1){
 if (isset($_GET['removeUser'])) {
  removeUser($_GET['removeUser']);
  ?><script>window.location.href = "http://localhost/moeinhemmat_finalproject/Admin.php";</script><?php

}
  if(isset($_GET['removeAnimal'])){
    removeAnimal($_GET['removeAnimal']);
    ?><script>window.location.href = "http://localhost/moeinhemmat_finalproject/Admin.php";</script><?php

  }
    function showArticles(){

      $con = mysqli_connect("localhost","root","1234","lifesaver");
            if (mysqli_connect_errno()) {
            echo "Failed to connect to MySQL: " . mysqli_connect_error();
            exit();}
    $sql =    "SELECT * FROM `article` WHERE `isPublished`=0 ORDER BY Date DESC";
            $result = $con->query($sql);
            if ($result->num_rows > 0) {

                 while($row = $result->fetch_assoc()) {
                  //echo '<form action="/MoeinHemmat_finalproject/content.php/?ID='.$row["ArticleID"].'&type=Article" method="Post"> '  ;
                  echo '<form method="GET" action="content.php">'  ;
                  echo '<input type="hidden" name="ID" value='.$row["ArticleID"].'>
                    <input style="visibility: hidden;" type="submit">';
                    echo '<input type="hidden" name="type" value=Article>
                    <input style="visibility: hidden;" type="submit">';

                    echo '<input type="hidden" name="review" value=Article>
                    <input style="visibility: hidden;" type="submit">';
//------------------------------
//  echo '<input type="hidden" name="ID" value=29>
//                     <input style="visibility: hidden;" type="submit">';
//                     echo '<input type="hidden" name="type" value=Animal>
//                     <input style="visibility: hidden;" type="submit">';
// //===============================
                  

                  echo '<a ><div class="card">
                    <h5 class="card-header">'.$row["header"].'</h5>
                    <div class="card-body">
                      <h5 class="card-title"></h5>
                      <p class="card-text">'.substr($row["text"],0,50).'...</p>
                      <p class="card-text"><small class="text-muted">'.$row["Date"].'</small></p>';
                      if(!empty(showWriter($row["ArticleID"]))){
                      echo '<p class="card-text"><small class="text-muted">نویسنده : '.showWriter($row["ArticleID"]).'  </small></p>';
                    }
                      

                     echo' <button type="submit" class="btn btn-primary" name="view">View</button>
 
                    </div>
                  </div></a>';
                  echo "</form>"; }
        
           if ($_SERVER["REQUEST_METHOD"] == "GET" and isset($_POST['view'])) {

          }
       
            } else {
            return false;
            } 
        }
showArticles();
}else{
  ?><script>window.location.href = "http://localhost/moeinhemmat_finalproject/404.php";</script><?php
}

        
