<?php include("Navbar.php");?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="Css/register.css">


  <div id="container">
<div></div>

        <div class="reg">
            <?php
            $name=$psw=$pswr=$error=$username=$email= "";
            ?>
        <form action= "Registeration.php" method="POST" >
            <div class="container"  >
                <h1>ثبت نام</h1>
                <p>برای داشتن حساب لطفا فیلد های زیر را پر کنید</p>
                <hr>

                <label for="email"><b>نام</b></label>
                <input type="text" placeholder="Enter name" name="name" id="name" required  value="<?php echo $name; ?>">

                <label for="email"><b>نام کاربری</b></label>
                <input type="text" placeholder="Enter username" name="username" id="username" required  value="<?php echo $username; ?>">
                <br>
                <label for="psw"><b>رمز</b></label>
                <input type="password" placeholder="Enter Password" name="psw" id="psw"  required value="<?php echo $psw; ?>">

                <label for="psw-repeat"><b>تکرار رمز</b></label>
                <input type="password" placeholder="Repeat Password" name="pswr" id="pswr"  required value="<?php echo $pswr; ?>">

                <label for="email"><b>ایمیل</b></label>
                <input  type="email" placeholder="Enter Email" name="email" id="email" required  value="<?php echo $email; ?>">

         

                <hr>
              

                <button type="submit" class="registerbtn" name="btn" >ثبت نام</button>
                <?php

                    
                   //include("Classes/DB.php");
                   if ($_SERVER["REQUEST_METHOD"] == "POST" and isset($_POST['btn'])) {
                   $name=$_REQUEST["name"];
                   $username=$_REQUEST["username"];
                   $pass=$_REQUEST["psw"];
                   $passr=$_REQUEST["pswr"];
                   $email=$_REQUEST["email"];
                 
                   
                errorMessage(register($name,$username,$pass,$passr,$email));
                                         
                   }
                
           
            ?>
              <div class="container signin"  >
                <p>آیا قبلا حساب داشته اید <a href="Login.php">ورود</a></p>
            </div>
            </div>

          
        </form>
        </div>

        <div></div>
        </div>

