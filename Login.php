<?php
include ("navbar.php");
if(getSession()==null){
?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="Css/Login.css">

 <div id="container">
<div></div>

        <div class="reg">
           <!-- <img src="photo.png">-->

        <form  method="POST">
        <div class="container" >
            <h1>ورود</h1>
            
            <hr>

            <label for="name"><b>نام کاربری</b></label>
            <input type="text" placeholder="name" name="name" id="name" value="admin" required>

            <label for="psw"><b>رمز عبور</b></label>
            <input type="password" placeholder="Enter Password" name="psw" id="psw" value="admin" required>
            <hr>

            <button type="submit" class="registerbtn">ورود</button>
            <div class="container signin"  >
            <p>  آیا قبلا حسابی نداشته اید؟ <a href="registeration.php">ثبت نام</a></p>
        </div>
        </div>
            <?php
            //include("Classes/DB.php");
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $uname=$_REQUEST["name"];
            $pass=$_REQUEST["psw"];
            if(login($uname,$pass)!=true){
                errorMessage("ورود ناموفق");
            }
            
            
            }
            ?>
       
        </form>
        </div>
        <div></div>
        </div>
</body>
</html>

<?php
//
}else{
    ?><script>window.location.href = "http://localhost/moeinhemmat_finalproject/home.php";</script><?php

}
