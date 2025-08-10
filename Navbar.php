<html lang="en" >
<style>
   body{background: url('Media/background.jpg') no-repeat center center fixed; 
  -webkit-background-size: cover;
  -moz-background-size: cover;
  -o-background-size: cover;
  background-size: cover;
  direction: rtl;
}
div{
  border-radius: 25px;

}
</style>
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InToTheWild</title>
</head>


  
<?php 
include("Classes/Admin.php");
?>
<nav class="navbar navbar-expand-lg navbar navbar-dark bg-dark" >
  <div class="container-fluid"style="direction: ltr;">
    <a class="navbar-brand active" href="Home.php" >خانه</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 bg-dark">
        <?php if(getAdmin()==1){?>

  <div class="btn-group">
  <li class="nav-item">
          <a class="nav-link " aria-current="page" href="Admin.php">ادمین</a>
        </li>
        <li class="nav-item">
          <a class="nav-link " aria-current="page" href="Animal.php"> حیوان</a>
        </li>
        <li class="nav-item">
          <a class="nav-link " aria-current="page" href="Article.php"> مقاله</a>
        </li>
  <!-- <a href="admin.php" class="btn btn-primary " aria-current="page">ادمین</a>
  <a href="Animal.php" class="btn btn-primary">اضافه کردن حیوان</a>
  <a href="Article.php" class="btn btn-primary">اضافه کردن مقاله</a> -->
</div>
<?php }else if (getAdmin()==0 and getSession()!=null){
 
 echo ' <li class="nav-item">
 <a class="nav-link " aria-current="page" href="Article.php"> مقاله</a>
</li>';

}
else{
  echo "";
}?>
         <!--<li class="nav-item">
          <a class="nav-link"  aria-current="page" href="Articles.php"> مقالات</a>
        </li>-->
        <li class="nav-item">
          <?php
             
               if(getSession()!=Null){
                echo '<a class="nav-link"  aria-current="page" href="logout.php">خروج</a>';
              }
              else{
                echo '<a class="nav-link"  aria-current="page" href="Login.php">ورود</a>';                  
                } 
          ?>
          
        </li>
       
      </ul>


      <form class="row g-3" action="/moeinHemmat_Finalproject/Result" method="GET">
<div class=" navbar navbar-expand-lg">
      <div class="nav-item dropdown">
        
     <!--     <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Dropdown
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="#">Action</a></li>
            
            <li><a class="dropdown-item" href="#">Another action</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
          </ul>
        -->
        <select class=" nav form-select sm" id="navbar" name="select" aria-label="Default select example">
          <option selected value="Article">مقالات</option>
          <option value="Animal">حیوانات</option>
          <option value="Location">مکان ها</option>
          <?php
        if(getAdmin()==1){
        echo '<option value="users">کاربر ها</option>';
      }
        ?>
        </select>
      </div>


        <div class="d-flex">
        <input class="form-control me-2" type="search" placeholder="جست وجو" name="search" aria-label="Search">
        <button class="btn btn-outline-success" type="submit">جستوجو</button>
        </div>
        </div>

      </form>

    </div>
  </div>
</nav>
<?php
     
// if(getAdmin()==1){
//   echo '<div class="btn-group">
//   <a href="admin.php" class="btn btn-primary " aria-current="page">ادمین</a>
//   <a href="Animal.php" class="btn btn-primary">اضافه کردن حیوان</a>
//   <a href="Article.php" class="btn btn-primary">اضافه کردن مقاله</a>
// </div>
// ';
// }else if (getAdmin()!=null and getAdmin()!=1 and getSession()!=null){
 
//  echo' <div class="btn-group"> <a href="article.php" class="btn btn-primary " 
//  aria-current="page">اضافه کردن مقاله</a></div>
//  ';

// }
// else{
//   echo "";
// }

?>
<body>
</body>
</html>