<!DOCTYPE html>
<html>

<head>
    <title>Feedback Form</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:#f4f4f4;
        }

        .container{
            background:white;
            padding:35px;
            width:350px;
            border-radius:12px;
            box-shadow:0 4px 15px rgba(0,0,0,0.1);
        }

        h2{
            text-align:center;
            margin-bottom:25px;
            color:#222;
        }

        input,
        textarea{
            width:100%;
            padding:12px;
            margin-bottom:15px;
            border:1px solid #ccc;
            border-radius:8px;
            outline:none;
            font-size:14px;
        }

        textarea{
            resize:none;
            height:100px;
        }

        button{
            width:100%;
            padding:12px;
            border:none;
            border-radius:8px;
            background:#222;
            color:white;
            font-size:15px;
            cursor:pointer;
        }

        button:hover{
            background:#444;
        }

        .message{
            text-align:center;
            margin-top:15px;
            color:green;
        }

    </style>
</head>

<body>

<div class="container">

    <h2>Feedback Form</h2>

    <form method="POST">

        <input
            type="text"
            name="name"
            placeholder="Enter your name"
            required>

        <input
            type="email"
            name="email"
            placeholder="Enter your email"
            required>

        <textarea
            name="feedback"
            placeholder="Enter your feedback"
            required></textarea>

        <button type="submit" name="submit">
            Submit
        </button>

    </form>

<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "feedback_db"
);

if(!$conn){
    die("Connection Failed");
}

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $feedback = $_POST['feedback'];

    $sql = "INSERT INTO feedback(name,email,feedback)
            VALUES('$name','$email','$feedback')";

    if(mysqli_query($conn,$sql)){
        echo "<p class='message'>Feedback Submitted Successfully</p>";
    }
    else{
        echo "Error";
    }
}

?>

</div>

</body>
</html>