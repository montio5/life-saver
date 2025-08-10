<?php
include ("navbar.php");
?>


<?php
$select=$_REQUEST['select']??NULL;
$search="%{$_REQUEST['search']}%"??NULL;
if($search==NULL or $select==NULL){
  ?><script>window.location.href = "http://localhost/moeinhemmat_finalproject/404.php";</script><?php

}
            else if ($_SERVER["REQUEST_METHOD"] == "GET") {
              

              
             if($select=="Article"){
                $sql="SELECT * FROM `article` WHERE `isPublished`=1 and ( header like ? or text like ?) ORDER BY Date DESC;";
                $result = $GLOBALS['con']->query($sql);
                $insql= $GLOBALS['con']->prepare($sql) or die("");
                $insql-> bind_param("ss",$search,$search);
                $insql->execute();
                $result = $insql->get_result();
              echo '<div class="row row-cols-1 row-cols-md-3 g-4">';
              while($row = $result->fetch_assoc()) {
               echo '<form action="content.php" method="GET">';
                echo' <div class="col">
                   <div class="card h-100"><?php//for photo  ?>';
                   if(!empty(getArticleImage($row["ArticleID"]))){
                    echo '<img src="media/'.getArticleImage($row["ArticleID"]).'" class="card-img-top" alt="...">';
                   }else{
                    echo '<img src="media/m.png" class="card-img-top" alt="...">';

                   }                      
                     echo '<div class="card-body">
                       <h5 class="card-title">'.$row["header"].'...</h5>
                       <p class="card-text">'.substr($row["text"],0,50).'</p>';
                       if(!empty(showWriter($row["ArticleID"]))){
                        echo' <figcaption class="blockquote-footer">
                        نویسنده : <cite title="Source Title">'.showWriter($row["ArticleID"]).'</cite>
                      </figcaption>';
                      }
                       echo '<input type="hidden" name="ID" value="'.$row["ArticleID"].'">
                       <input style="visibility: hidden;" type="submit">';
                       
                       echo '<input type="hidden" name="type" value="Article">
                       <input style="visibility: hidden;" type="submit">';
       
                      //  echo '<input type="hidden" name="view" value=Article>
                      //  <input style="visibility: hidden;" type="submit">'; 
                   echo '  </div>
                   <footer>
                   <div class="text-center">
                   <button type="submit" class="btn btn-primary " name="view">مشاهده <i class="fa fa-eye"></i></button>
                   </div>
                   </footer>
                   </div>
                   
                 </div></form>';
              }
              echo '</div> ';
             
  
//======================================================================             
              }elseif($select=="Animal"){
                $sql="SELECT * FROM `animal` WHERE name like ? or latinName like ?";
                
                $result = $GLOBALS['con']->query($sql);
                $insql= $GLOBALS['con']->prepare($sql) or die("");
                $insql-> bind_param("ss",$search,$search);
                $insql->execute();
                $result = $insql->get_result();
              echo '<div class="row row-cols-1 row-cols-md-3 g-4">';
              while($row = $result->fetch_assoc()) {
                    echo '<form action="content.php" method="Get">';
                    echo ' <div class="col">
                       <div class="card h-100"><?php//for photo  ?>';
                       if((getAnimalImage($row["AnimalID"]))!=null){
                        echo '<img src="media/'.getAnimalImage($row["AnimalID"]).'" class="card-img-top" alt="...">';
                       }else{
                        echo '<img src="media/m.png" class="card-img-top" alt="...">';

                       } 
                         echo '<div class="card-body">
                           <h5 class="card-title">'.$row["name"].'</h5>
                           <p class="card-text">'.$row["latinName"].'</p>';
                           
                           echo '<input type="hidden" name="ID" value="'.$row["AnimalID"].'">
                           <input style="visibility: hidden;" type="submit">';
                           
                           echo '<input type="hidden" name="type" value="Animal">
                           <input style="visibility: hidden;" type="submit">';
                           
                        echo' </div>
                        <footer>
                   <div class="text-center">
                   <button type="submit" class="btn btn-primary " name="view">مشاهده <i class="fa fa-eye"></i></button>
                   </div>
                   </footer>
                        
                        </div>
                       
                       
                     </div></form>';
                   
                  }
                  echo '</div>';
                 
             
             
             
              }elseif($select=="Location"){
                echo '<br><br>';

                if (!empty($_REQUEST['search'])) {
                  # code...
               
                $sql="SELECT * FROM `location` WHERE state like ?";
                $result = $GLOBALS['con']->query($sql);
                $insql= $GLOBALS['con']->prepare($sql) or die("");
                $insql-> bind_param("s",$search);
                $insql->execute();
                $result = $insql->get_result();
              echo '<div class="row row-cols-1 row-cols-md-3 g-4">';
              while($row = $result->fetch_assoc()) {
                    echo '<form action="content.php" method="GET">';
                    echo' <div class="col">
                       <div class="card h-100"><?php//for photo  ?>';
                       if(!empty(getAnimalImage($row["AnimalID"]))){
                        echo '<img src="media/'.getAnimalImage($row["AnimalID"]).'" class="card-img-top" alt="...">';
                       }else{
                        echo '<img src="media/m.png" class="card-img-top" alt="...">';

                       } 
                       echo ' <div class="card-body">
                           <h5 class="card-title">'.getAnimalName($row["AnimalID"]).'</h5>
                           <br><br>
                           <p class="card-title"> مکان :'.findAnimalLocation($row["AnimalID"]).'</p>';

                           
                           echo '<input type="hidden" name="ID" value='.$row["AnimalID"].'>
                           <input style="visibility: hidden;" type="submit">';
                           
                           echo '<input type="hidden" name="type" value="Animal">
                           <input style="visibility: hidden;" type="submit">';
                        echo' 
                        </div>
                        <footer>
                        <div class="text-center">
                        <button type="submit" class="btn btn-primary" name="view" >مشاهده <i class="fa fa-eye"></i></button>
                        <br>
                        <br>
                        </div>
                        </footer>
                       </div>
                     </div></form>';
                   
                  }
                  echo '</div>';
                 }else{
                  errorMessage("! مکانی انتخاب نکرده بودید");
               }
               
             }elseif ($select=="users") {
               echo '<br><br>';
                $sql="SELECT * FROM `users` WHERE name like ? or username like ?";
                $result = $GLOBALS['con']->query($sql);
                $insql= $GLOBALS['con']->prepare($sql) or die("");
                $insql-> bind_param("ss",$search,$search);
                $insql->execute();
                $result = $insql->get_result();
                  echo '<div class="row row-cols-1 row-cols-md-3 g-4">';

                  while($row = $result->fetch_assoc()) {
                    echo '<form action="content.php" method="GET">';
                    echo' <div class="col">
                       <div class="card h-100"><?php//for photo  ?>
                         <img src="media/m.png" class="card-img-top" alt="...">
                         <div class="card-body">
                           <h4 class="card-title">'.$row["name"].'</h4>
                           <h5 class="card-title">'.$row["username"].'</h5>
                           <p class="card-text">'.$row["email"].'</p>
                           <button type="submit" class="btn btn-primary" name="view">View</button>';
                           
                           echo '<input type="hidden" name="ID" value='.$row["UserID"].'>
                           <input style="visibility: hidden;" type="submit">';
                           
                           echo '<input type="hidden" name="type" value=users>
                           <input style="visibility: hidden;" type="submit">';
           
                          //  echo '<input type="hidden" name="view" value=Article>
                          //  <input style="visibility: hidden;" type="submit">';  
                        echo' </div>
                       </div>
                     </div></form>';
                  }
                  echo '</div>';
                 
             
             
             
              }else{
                
                ?><script>window.location.href = "http://localhost/moeinhemmat_finalproject/404.php";</script><?php
              }
              
           
      
          }else{
        ?><script>window.location.href = "http://localhost/moeinhemmat_finalproject/404.php";</script><?php

      }
      ?>