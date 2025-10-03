<?php
include_once "session.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
<div class="wrapper">
     <!-- php session message show code -->

    <?php
    if(isset($_SESSION['message'])){
        ?>
        <div class="alert alert-success" role="alert">
            <?php 
            echo $_SESSION['message'];
            ?>
            </div>
        <?php
    }
    unset($_SESSION['message']);
    ?>
        <div class="logo">
            <img src="image/logo1.jpg" alt="">
        </div>
        <div class="text-center mt-4 name">
            REGISTER FORM
        </div>
        <!-- <form class="p-3 mt-3" action="code.php" method="post">
        <div class="form-field d-flex align-items-center">
                <span class="far fa-user"></span>
                <input type="text" name="user_name" id="userName" placeholder="Name">
                      <span class="error"></span>
            </div>
            <div class="form-field d-flex align-items-center">
                <span class="far fa-user"></span>
                <input type="text" name="user_email" id="userEmail" placeholder="Email">
                <span class="error"></span>
            </div>
            <div class="form-field d-flex align-items-center">
                <span class="fas fa-key"></span>
                <input type="text" name="user_password" id="userPassword" placeholder="Password">
                <span class="error"></span>
            </div>
           
            <button type="submit" name="register" class="btn mt-3">Register</button>
        </form> -->


        
        <!-- <div class="text-center fs-6">
            Already have an account      <a href="login.php">Sign in</a>
        </div>
    </div> -->
<!-- 
// ...existing code... -->

            <form action="code.php" method="post" id="registerForm" novalidate>
                <div class="mb-3">
                    <label for="userName" class="form-label">Name</label>
                    <input type="text" name="user_name" id="userName" class="form-control" placeholder="Name">
                    <span class="text-danger small" id="nameError"></span>
                </div>
                <div class="mb-3">
                    <label for="userEmail" class="form-label">Email</label>
                    <input type="email" name="user_email" id="userEmail" class="form-control" placeholder="Email">
                    <span class="text-danger small" id="emailError"></span>
                </div>
                <div class="mb-3">
                    <label for="userPassword" class="form-label">Password</label>
                    <input type="password" name="user_password" id="userPassword" class="form-control" placeholder="Password">
                    <span class="text-danger small" id="passwordError"></span>
                </div>
                <button type="submit" name="register" class="btn btn-primary w-100" id="registerBtn" disabled>Register</button>
            </form>
            <div class="text-center fs-6 mt-3">
                Already have an account? <a href="login.php">Sign in</a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('userName');
    const emailInput = document.getElementById('userEmail');
    const passwordInput = document.getElementById('userPassword');
    const registerBtn = document.getElementById('registerBtn');

    function validateName() {
        const name = nameInput.value.trim();
        if (name.length < 3) {
            document.getElementById('nameError').textContent = "Name must be at least 3 characters.";
            return false;
        } else {
            document.getElementById('nameError').textContent = "";
            return true;
        }
    }

    function validateEmail() {
        const email = emailInput.value.trim();
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(email)) {
            document.getElementById('emailError').textContent = "Enter a valid email.";
            return false;
        } else {
            document.getElementById('emailError').textContent = "";
            return true;
        }
    }

    function validatePassword() {
        const password = passwordInput.value;
        if (password.length < 6) {
            document.getElementById('passwordError').textContent = "Password must be at least 6 characters.";
            return false;
        } else {
            document.getElementById('passwordError').textContent = "";
            return true;
        }
    }

    function validateForm() {
        if (validateName() && validateEmail() && validatePassword()) {
            registerBtn.disabled = false;
        } else {
            registerBtn.disabled = true;
        }
    }

    nameInput.addEventListener('input', validateForm);
    emailInput.addEventListener('input', validateForm);
    passwordInput.addEventListener('input', validateForm);
});
</script>
// ...existing code...





  

     <!-- js links -->

  <script src="formvalidation.js"></script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>