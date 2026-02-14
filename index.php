<?php
include("config.php");

if(isset($_POST['submit']))
{
    // 1️⃣ Get form data
    $email    = $_POST['email'];
    $password = $_POST['password'];

    // 2️⃣ Insert query
    $sql = "INSERT INTO demo(email,password)
            VALUES(:email,:password)";

    // 3️⃣ Prepare
    $stmt = $conn->prepare($sql);

    // 4️⃣ Execute
    if($stmt->execute([
        ':email' => $email,
        ':password' => $password
    ]))
    {
        echo "<div class='alert alert-success text-center'>
              <h3>✅ SUCCESS! Data Saved!</h3>
              </div>";
    }
    else
    {
        echo "<div class='alert alert-danger text-center'>
              <h3>❌ FAILED!</h3>
              </div>";
    }
}
?>



<!DOCTYPE html>
<html>
<head>
    <title>Book Store</title>

    <!-- CSS -->
    <link rel="stylesheet" href="./Assets/css/style.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    

</head>

<body>

<!-- ===== Banner Section ===== -->
<div class="banner">

    <!-- ===== Header ===== -->
<nav class="navbar navbar-expand-lg  navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand " href="#">📚 BookStore</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="home.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="about.html">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="services.html">Services</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="contact.php">Contact</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="login.php">Login</a>
        </li>

      </ul>
    </div>
  </div>
</nav>





    
  <div class="container mt-5"><img src="./Assets/img/banner2.jpg"  width="100%"  class="img-fluied"  alt=""></div>
  
  
    <!-- ===== Banner Text ===== -->
    




    <!-- ===== Login Box ===== -->
    <div class="login-box col-lg-3 col-md-3 col-6">

        <h2>Login</h2>

        <form method="POST">

<input type="email" name="email" required>

<input type="password" name="password" required>

<button name="submit">Login</button>

</form>

    </div>

</div>
  


<!-- ===== Contact Footer ===== -->
<section class="contact-footer">

    <div class="container">
        <div class="row">

            <!-- About -->
            <div class="col-md-3">
                <h4>📚 BookStore</h4>
                <p>
                    Your one-stop destination for academic,
                    novels, and competitive exam books.
                    We provide quality books at affordable prices.
                </p>
            </div>


            <!-- Contact -->
            <div class="col-md-3">
                <h4>Contact Details</h4>

                <p><i class="fa-solid fa-location-dot"></i>
                Puducherry, India</p>

                <p><i class="fa-solid fa-phone"></i>
                +91 98765 43210</p>

                <p><i class="fa-solid fa-envelope"></i>
                support@bookstore.com</p>

                <p><i class="fa-solid fa-clock"></i>
                Mon – Sat : 9 AM – 8 PM</p>
            </div>


            <!-- Links -->
            <div class="col-md-3">
                <h4>Quick Links</h4>

                <ul class="footer-links">
                    <li><a href="home.html">Home</a></li>
                    <li><a href="about.html">About</a></li>
                    <li><a href="services.html">Services</a></li>
                    <li><a href="contact.html">Contact</a></li>
                    <li><a href="login.html">Login</a></li>
                </ul>
            </div>




            <!-- Social -->
<div class="col-md-3">
               <h5> <a href="https://accounts.google.com/signin"> <i class="fa-solid fa-envelope-circle-check"></a></i>E-Mail</h5>
               <h5><a href="tel:+919876543210"><i class="fa-solid fa-mobile"></a></i>Phone Number</h5>
               <h5><a href="https://wa.me/919876543210"><i class="fa-brands fa-square-whatsapp"></a></i>Whatsapp</h5>
               <h5><a href="https://www.instagram.com/"><i class="fa-brands fa-square-instagram"></a></i>Instagram</h5>
               <h5><a href="https://www.facebook.com/"><i class="fa-brands fa-square-facebook"></a></i>Facebook</h5>
               <h5><a href="https://twitter.com/"><i class="fa-brands fa-square-twitter"></a></i>Twiter</h5>

            </div>
        </div>
    </div>

</section>



<!-- ===== Bottom Footer ===== -->
<footer class="bottom-footer">
    © 2026 BookStore | All Rights Reserved | Developed by Salini
</footer>



<!-- ===== Password Toggle JS ===== -->
<script>

let eye = document.getElementById("eye");
let password = document.getElementById("password");

eye.onclick = function(){

    if(password.type === "password"){
        password.type = "text";
        eye.classList.replace("fa-eye","fa-eye-slash");
    }
    else{
        password.type = "password";
        eye.classList.replace("fa-eye-slash","fa-eye");
    }
}

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>
