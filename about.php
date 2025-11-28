<?php 
session_start();

# Database Connection File
include "db_conn.php";

# Book helper function
include "php/func-book.php";
$books = get_all_books($conn);

# author helper function
include "php/func-author.php";
$authors = get_all_author($conn);

# Category helper function
include "php/func-category.php";
$categories = get_all_categories($conn);

 ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Store</title>

    <!-- bootstrap 5 CDN-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-F3w7mX95PdgyTmZZMECAngseQB83DfGTowi0iMjiWaeVhAn4FJkqJByhZMI3AhiU" crossorigin="anonymous">

    <!-- bootstrap 5 Js bundle CDN-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-/bQdsTh/da6pkI1MST/rWKFNjaCP5gBSY4sEBT38Q/9RBh9AH40zEOg7Hlq2THRZ" crossorigin="anonymous"></script>

    <!--<link rel="stylesheet" href="css/style.css">-->

    <style>
        body 
        {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        

        .box {
            margin: 20px auto;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 5px;
        }

        .sticky-navbar {
            position: sticky;
            top: 0.25rem;
        }
        
    </style>

</head>
<body>
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
          <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Book Store</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" 
                 id="navbarSupportedContent">
              <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                  <a class="nav-link active" 
                     aria-current="page" 
                     href="index.php">Home</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" 
                     href="contact.php">Contact</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" 
                     href="about.php">About</a>
                </li>
                <li class="nav-item">
                  <?php if (isset($_SESSION['user_id'])) {?>
                    <a class="nav-link" 
                     href="admin.php">Admin</a>
                  <?php }else{ ?>
                  <a class="nav-link" 
                     href="login.php">Login</a>
                  <?php } ?>

                </li>
              </ul>
            </div>
          </div>
        </nav>
        <?php
        $title = "About Us";
        ?>
        <div class="box">
        <h1><?php echo $title; ?></h1>
        <p>Welcome to our Book Store website! We are dedicated to providing you with a wide range of books that you can read online or download for free. Our mission is to make literature accessible to everyone and to foster a love of reading.</p>
        
        <h2>Our Mission</h2>
        <p>Our goal is to offer a diverse collection of books across various genres, including fiction, non-fiction, history, science, and more. We believe that everyone should have access to knowledge and the joy of reading without any cost barriers.</p>
        
        <h2>How It Works</h2>
        <p>Browse our extensive library of books, which are categorized by genre and author. You can read books directly on our website or download them for offline reading. Our user-friendly interface makes it easy to find and enjoy your favorite books.</p>
        
        <h2>Contact Us</h2>
        <p>If you have any questions, feedback, or book requests, feel free to <a href="contact.php">contact us</a>. We value your input and are happy to assist.</p>
    </div>
        
    </div>
</body>
</html>