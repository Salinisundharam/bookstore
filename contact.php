<?php
include("config.php");

if(isset($_POST['submit']))
{
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $message = $_POST['message'];

    $sql = "INSERT INTO demo(name,email,message)
            VALUES(:name,:email,:message)";

    $stmt = $conn->prepare($sql);

    if($stmt->execute([
        ':name'    => $name,
        ':email'   => $email,
        ':message' => $message
    ]))
    {
        echo "Message Sent Successfully";
    }
}
?>




<!DOCTYPE html>
<html>
<head>
    <title> BookStore</title>

    <!-- CSS Link -->
    <link rel="stylesheet" href="./Assets/css/contact.css">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<!-- ===== Header ===== -->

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

<!-- ===== Contact Section ===== -->
<div class="container mt-5">

    <h1 class="text-center mb-5">Contact Us</h1>

    <div class="row">

        <!-- Contact Info -->
        <div class="col-md-5 contact-info">

            <h4 class="mt-5 font">Contact Details</h4>

            <p class="mt-5 font">
            <i class="fa-solid fa-location-dot"></i>
            No.12 Gandhi Street, Puducherry
            </p>

            <p class="mt-2 font">
            <i class="fa-solid fa-phone"></i>
            +91 98765 43210
            </p>

            <p class="mt-2 font">
            <i class="fa-solid fa-envelope"></i>
            support@bookstore.com
            </p>

            <p class="mt-2 font">
            <i class="fa-solid fa-clock"></i>
            Mon – Sat : 9 AM – 8 PM
            </p>

        </div>


        <!-- Contact Form -->


        <div class="col-md-7">

            <div class="contact-box">

                <h2 class="text-center mb-4">
                    Contact Us
                </h2>

<form method="POST" action="">

<!-- Name -->
<input type="text"
name="name"
class="form-control mb-3"
placeholder="Your Name" required>

<!-- Email -->
<input type="email"
name="email"
class="form-control mb-3"
placeholder="Your Email" required>

<!-- Message -->
<textarea
name="message"
class="form-control mb-3"
rows="4"
placeholder="Your Message"></textarea>

<!-- Submit -->
<button type="submit"
name="submit"
class="btn submit-btn w-100">
Send Message
</button>

</form>

            </div>

        </div>

    </div>

</div>





<!-- ===== Testimonial Section ===== -->
<div class="container mt-5 mb-5">

    <h1 class="text-center mb-3">
        Customer Testimonials
    </h1>

    <p class="text-center mb-5">
        What our happy readers say ❤️
    </p>

    <div class="row g-4">

        <!-- Member 1 -->
        <div class="col-md-3">
            <div class="testimonial-card">
                <img src="https://i.pravatar.cc/100?img=1">
                <h5>Ravi Kumar</h5>
                <p>Excellent bookstore and fast delivery.</p>
                <div class="stars">★★★★★</div>
            </div>
        </div>

        <!-- Member 2 -->
        <div class="col-md-3">
            <div class="testimonial-card">
                <img src="https://i.pravatar.cc/100?img=5">
                <h5>Priya Sharma</h5>
                <p>Great discounts and membership offers.</p>
                <div class="stars">★★★★☆</div>
            </div>
        </div>

        <!-- Member 3 -->
        <div class="col-md-3">
            <div class="testimonial-card">
                <img src="https://i.pravatar.cc/100?img=12">
                <h5>Arun Raj</h5>
                <p>Best place for academic books.</p>
                <div class="stars">★★★★★</div>
            </div>
        </div>

        <!-- Member 4 -->
        <div class="col-md-3">
            <div class="testimonial-card">
                <img src="https://i.pravatar.cc/100?img=20">
                <h5>Sneha Devi</h5>
                <p>Friendly support and quick response.</p>
                <div class="stars">★★★★☆</div>
            </div>
        </div>

    </div>

</div>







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


            <!-- Contact Details -->
            <div class="col-md-3">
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
<!-- ===== Footer ===== -->
<footer>
    &copy; 2026 BookStore. All Rights Reserved. | Developed by Salini.
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
