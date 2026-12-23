<?php
session_start();

if(isset($_SESSION['user_id'])){
    if($_SESSION['role'] == "admin"){
        header("Location: /charity/admin/alldata.php");
    }else{
        header("Location: /charity/index.php");
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Sign In</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<style>
*{
    box-sizing:border-box;
}

body{
    font-family:Arial,sans-serif;
    margin:0;
}

form{
    width:60%;
    border:1px solid #000;
    border-radius:15px;
    margin:60px auto;
    padding:30px;
    display:flex;
    gap:20px;
}

.form-fields{
    flex:1;
}

.line{
    width:1px;
    background:#000;
}

.input-icon-group{
    position:relative;
    margin-bottom:15px;
}

.input-icon-group label{
    display:block;
    margin-bottom:6px;
    font-weight:600;
    font-size:14px;
}

.input-icon-group i{
    position:absolute;
    left:10px;
    top:34px;
    color:#c0392b;
    font-size:15px;
}

.input-icon-group input{
    padding:8px 8px 8px 32px;
    width:90%;
    border:1px solid #ccc;
    border-radius:6px;
}

button{
    margin-top:10px;
    padding:10px 15px;
    border-radius:10px;
    width:30%;
    cursor:pointer;
    background:#c0392b;
    color:white;
    border:0;
}

button:hover{
    background:#a93226;
}

.signup-link{
    margin-top:15px;
    font-size:13px;
    color:#555;
}

.signup-link a{
    color:#c0392b;
    text-decoration:none;
    font-weight:600;
}

.brand-side{
    flex:1;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    text-align:center;
    gap:12px;
    padding:0 10px;
}

.brand-side>i{
    font-size:48px;
    color:#c0392b;
}

.brand-side>span{
    font-size:22px;
    font-weight:bold;
}

.brand-side>p{
    color:#555;
    font-size:14px;
    line-height:1.5;
}

.error{
    color:red;
    font-size:13px;
    display:block;
    margin-top:5px;
}
</style>
</head>

<body>

<div class="form-wrapper">

<form id="signin" method="POST" action="/charity/config/login.php">

<div class="form-fields">

<h2>Sign In</h2>

<?php
if(isset($_GET['error'])){
    echo '<div class="error">'.htmlspecialchars($_GET['error']).'</div>';
}
?>

<div class="input-icon-group">

<label for="email">Email</label>

<i class="fa-solid fa-envelope"></i>

<input type="email" id="email" name="email">

<span class="error" id="emailErr"></span>

</div>


<div class="input-icon-group">

<label for="password">Password</label>

<i class="fa-solid fa-lock"></i>

<input type="password" id="password" name="password">

<span class="error" id="passwordErr"></span>

</div>


<button type="submit">
Sign In
</button>


<p class="signup-link">

Don't have an account?

<a href="/charity/user.php">
Sign Up
</a>

</p>

</div>


<div class="line"></div>


<div class="brand-side">

<i class="fa-solid fa-hands-holding"></i>

<span>Hope Rise</span>

<p>
Welcome back — continue making a difference
</p>

</div>

</form>

</div>


<script>

$(document).ready(function(){

function validateEmail(){

let email=$("#email").val().trim();

let pattern=/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

if(email===""){

$("#emailErr").text("Email is required");

return false;

}

if(!pattern.test(email)){

$("#emailErr").text("Enter a valid email");

return false;

}

$("#emailErr").text("");

return true;

}


function validatePassword(){

let password=$("#password").val();

if(password===""){

$("#passwordErr").text("Password is required");

return false;

}

if(password.length<9){

$("#passwordErr").text("Password must contain at least 9 characters");

return false;

}

$("#passwordErr").text("");

return true;

}


$("#email").on("input",function(){

validateEmail();

});


$("#password").on("input",function(){

validatePassword();

});


$("#signin").on("submit",function(e){

let email=validateEmail();

let password=validatePassword();

if(!email || !password){

e.preventDefault();

}

});

});

</script>

</body>
</html>