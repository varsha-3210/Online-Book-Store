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
        body {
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
        @import url('https://fonts.googleapis.com/css2?family=Raleway:wght@100;200;300;400;500;600;700;800;900&display=swap');
        *{
          margin: 0;
          padding: 0;
          box-sizing: border-box;
          font-family: 'Raleway', sans-serif;
        }
        body, html {
          color: #333;
          display: grid;
          max-width: 100%;
          place-items: center;
        }

        h2 {
          margin: 0;
          color: #5959FF;
          font-size: 2.5em;
          font-weight: 600;
          margin-top: 5rem;
        }

        form{
          width: 50%;
        }

        form label{
          font-size: 1.2rem;
        }

        input, textarea, button {
          width: 100%;
          padding: 0.5em;
          border: none;
          font-size: 1.2rem;
        }
        input[type="text"], input[type="subject"], input[type="email"], textarea {
          margin: 0 0 1em;
          border: 1px solid #ccc;
          outline: none;
        }

        textarea {
          height: 6em;
        }
        input[type="submit"], button {
          background: #4570F3;
          color: #fff;
          cursor: pointer;
        }
        input[type="submit"]:hover, button:hover {
          background: #6E65F4;
        }
        .heading{
          padding-bottom: 20px;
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
        $title = "Contact Us";
        ?>
        <div class="box">
            <h1 class="heading"><?php echo $title; ?></h1>

            <form action="mail.php" method="post" autocomplete="off">
                <label for="name">Your Name</label>
                <input type="text" name="name" required>

                <label for="email">Email</label>
                <input type="email" name="email" required>

                <label for="subject">Subject</label>
                <input type="text" name="subject" >

                <label for="message">Message</label>
                <textarea name="message" required></textarea>

                <input type="submit" value="Submit">
            </form>
        </div>
    </div>
</body>
</html>
