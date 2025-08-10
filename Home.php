<?php
include ("navbar.php");
?>
    <link rel="stylesheet" href="Css/Home.Css">

<div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel" >
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active" style="color:black;">
    <img src="Media/sq.jpg" class="d-block w-100 " alt="...">
            <div class="carousel-caption d-none d-md-block">
                <h5 style="color:black;">عقرب قهوه ای</h5>
                <p style="color:black;">عقربی که از هیچ چیز حراسی ندارد</p>
      </div>
    </div>
    <div class="carousel-item">
    <img src="Media/sn3.jpg" class="d-block w-100 " alt="...">
            <div class="carousel-caption d-none d-md-block">
                <h5>کبرای سیاه</h5>
                <p> ملکه سیاه مار ها ایران</p>
      </div>
    </div>
    <div class="carousel-item">  
        <img src="Media/sn2.jpg" class="d-block w-100 " alt="...">
            <div class="carousel-caption d-none d-md-block">
                <h5>افعی جنگلی</h5>
                <p>ماری گوشه گیر ولی خطرناک</p>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
<div class="card text-center">
  <div class="card-header">
      <br>
      <br>
      <br>
    <p class="lead">مشارکت شما در این وبسایت خدمت به  جامعه انسانی است
</p>  
</div>
<br>
<br>
<br>
<div class="card-body">
<figure class="text-center">
  <blockquote class="blockquote">
    <p>امروز انسان کسی است که به خدمت من علی الارض قیام نماید</p>
  </blockquote>
  <figcaption class="blockquote-footer">
  حضرت بهاالله <cite title="Source Title"></cite>
  </figcaption>
</figure>
</div>

<?php

$sql = "SELECT * FROM `article` where isPublished=1  order by viewed desc
limit 3;";
            $insql= $GLOBALS['con']->prepare($sql) or die("");
            $insql->execute();
            $result = $insql->get_result();
                echo '<br><br><br><div class="row row-cols-1 row-cols-md-3 g-4">';
              while($row = $result->fetch_assoc()) {
               echo '<form action="content.php" method="GET">';
                echo' <div class="col">
                   <div class="card h-100"><?php//for photo  ?>';

                   if(!empty(getArticleImage($row["ArticleID"]))){
                     echo '<img src="media/'.getArticleImage($row["ArticleID"]).'" class="card-img-top" alt="...">';
                    }else{
                        echo '<img src="media/m.png" class="card-img-top" alt="...">';

                       } 
                     
                    echo' <div class="card-body">
                       <h5 class="card-title">'.$row["header"].'...</h5>
                       <p class="card-text">'.substr($row["text"],0,50).'</p>';
                       
                       echo '<input type="hidden" name="ID" value="'.$row["ArticleID"].'">
                       <input style="visibility: hidden;" type="submit">';
                       
                       echo '<input type="hidden" name="type" value="Article">
                       <input style="visibility: hidden;" type="submit">';
       
                      //  echo '<input type="hidden" name="view" value=Article>
                      //  <input style="visibility: hidden;" type="submit">'; 
                   echo '  </div>
                   <footer>
                   <div class="position-absolute bottom-0 end-50">
                   <button type="submit" class="btn btn-primary " name="view">View</button>
                   </div>
                   </footer>
                   </div>
                   
                 </div></form>';
              }
              echo '</div> ';
             