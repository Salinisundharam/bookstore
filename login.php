

<?php
include("config.php");

if(isset($_POST['submit']))
{
    // Get form data
    $email    = $_POST['email'];
    $password = $_POST['password'];

    // Insert query
    $sql = "INSERT INTO demo(email,password)
            VALUES(:email,:password)";

    $stmt = $conn->prepare($sql);

    if($stmt->execute([
        ':email'    => $email,
        ':password' => $password
    ]))
    {
        echo "<div class='alert alert-success text-center'>
              ✅ Data Saved Successfully
              </div>";
    }
    else
    {
        echo "<div class='alert alert-danger text-center'>
              ❌ Failed
              </div>";
    }
}
?>






<!DOCTYPE html>
<html>
<head>
    <title>Book Store</title>

    <!-- CSS Link -->
    <link rel="stylesheet" href="./Assets/css/login.css">

    <!-- Icons -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<!-- ===== Background Image Section ===== -->
<div class="banner">

    <!-- ===== Header / Menu ===== -->
 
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

<div class="container mt-5">
<img src="./Assets/img/banner2.jpg" width="100%"  alt="">
</div>


    <!-- ===== Login Form ===== -->
    <div class="login-box">

        <h2>Login</h2>

   <form method="POST" action="">

    <!-- Email -->
    <input type="email"
    name="email"
    placeholder="Enter Email"
    class="form-control mb-3"
    required>

    <!-- Password -->
    <div class="password-box">
        <input type="password"
        name="password"
        id="password"
        placeholder="Enter Password"
        class="form-control"
        required>

        <i class="fa-solid fa-eye" id="eye"></i>
    </div>

    <!-- Submit -->
    <button type="submit"
    name="submit"
    class="btn btn-dark w-100 mt-3">
        Login
    </button>

</form>

    </div>

</div>









<section class="contact-footer">

    <div class="container ">

        <div class="row">

            <!-- About -->
            <div class="col-3">
                <h4>📚 BookStore</h4>
                <p>
                    Your one-stop destination for academic,
                    novels, and competitive exam books.
                    We provide quality books at affordable prices.
                </p>
            </div>


            <!-- Contact Details -->
            <div class="col-3">
                <h4>Contact Details</h4>

                <p>
                <i class="fa-solid fa-location-dot"></i>
                No.12 Gandhi Street, Puducherry
                </p>

                <p>
                <i class="fa-solid fa-phone"></i>
                +91 98765 43210
                </p>

                <p>
                <i class="fa-solid fa-envelope"></i>
                support@bookstore.com
                </p>

                <p>
                <i class="fa-solid fa-clock"></i>
                Mon – Sat : 9 AM – 8 PM
                </p>
            </div>


            <!-- Quick Links -->
            <div class="col-3">
                <h4>Quick Links</h4>

                <ul class="footer-links">
                    <li><a href="home.html">Home</a></li>
                    <li><a href="about.html">About</a></li>
                    <li><a href="services.html">Services</a></li>
                    <li><a href="contact.html">Contact</a></li>
                    <li><a href="login.html">Login</a></li>
                </ul>
            </div>

            <div class="col-3">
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
<!-- ===== Footer ===== -->
<footer>
    &copy; 2026 BookStore. All Rights Reserved. | Developed by Salini.
</footer>


<!-- ===== Eye Toggle JS ===== -->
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