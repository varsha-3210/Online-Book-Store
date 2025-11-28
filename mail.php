<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $subject = trim($_POST["subject"]);
    $email = trim($_POST["email"]);
    $message = trim($_POST["message"]);
    
    if (!empty($name) && !empty($subject) && !empty($email) && !empty($message)) {
        $to = "vvvx2024@gmail.com";
        $headers = "From: $email";

        if (mail($to, $subject, $message, $headers)) {
            $responseMessage = "Thank you for contacting us! We will get back to you shortly.";
            $responseStyle = "success";
        } else {
            $responseMessage = "Oops! Something went wrong, and we couldn't send your message.";
            $responseStyle = "error";
        }
    } else {
        $responseMessage = "All fields are required.";
        $responseStyle = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form Response</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Raleway', sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-image: url('https://source.unsplash.com/1600x900/?books,library');
            background-size: cover;
            background-position: center;
        }
        .container {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
            text-align: center;
            max-width: 600px;
        }
        .message {
            margin-top: 20px;
            padding: 15px;
            border-radius: 5px;
            font-size: 18px;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }
        h1 {
            color: #333;
            font-size: 2.5em;
            font-weight: 600;
            margin-bottom: 20px;
        }
        .box {
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="message <?php echo $responseStyle; ?>">
            <?php echo $responseMessage; ?>
        </div>
        <a href="index.php" class="btn btn-primary mt-3">Go to Home Page</a>
    </div>
</body>
</html>
