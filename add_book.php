<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: url('library.jpg') no-repeat center center fixed;
            background-size: cover;
        }

        .overlay {
            background: rgba(0,0,0,0.6);
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
        }

        /* Header */
        header {
            position: relative;
            z-index: 2;
            background: rgba(0,0,0,0.8);
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 22px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 0 10px;
        }

        nav a:hover {
            color: #4caf50;
        }

        .container {
            position: relative;
            z-index: 2;
            width: 40%;
            margin: 80px auto;
            background: rgba(255,255,255,0.95);
            padding: 25px;
            border-radius: 10px;
            text-align: center;
        }

        input {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            padding: 10px 20px;
            margin: 5px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .add-btn {
            background: #28a745;
            color: white;
        }

        .add-btn:hover {
            background: #218838;
        }

        .reset-btn {
            background: #dc3545;
            color: white;
        }

        .reset-btn:hover {
            background: #a71d2a;
        }

        .msg {
            margin-top: 15px;
            padding: 10px;
            border-radius: 5px;
            background: #d4edda;
            color: #155724;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
        }

        .back-btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 15px;
            background: #007BFF;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            padding: 10px;
            background: rgba(0,0,0,0.8);
            color: white;
        }
    </style>
</head>

<body>

<div class="overlay"></div>

<!-- Header -->
<header>
    📚 Library System
    <nav>
        <a href="index.php">Home</a>
        <a href="view_books.php">View Books</a>
    </nav>
</header>

<div class="container">

<h2>Add Book</h2>

<form method="POST">
    <input type="text" name="title" placeholder="Enter Title" required><br>
    <input type="text" name="author" placeholder="Enter Author" required><br>
    <input type="number" name="quantity" placeholder="Enter Quantity" required min="1"><br>

    <button class="add-btn" type="submit" name="submit">➕ Add Book</button>
    <button class="reset-btn" type="reset">🔄 Reset</button>
</form>

<?php
if(isset($_POST['submit'])){
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $quantity = $_POST['quantity'];

    if($title == "" || $author == "" || $quantity == ""){
        echo "<div class='msg error'>❌ All fields are required!</div>";
    }
    else{
        $query = "INSERT INTO books (title, author, quantity)
                  VALUES ('$title', '$author', '$quantity')";

        if(mysqli_query($conn, $query)){
            echo "<div class='msg'>✅ Book Added Successfully!</div>";
        } else {
            echo "<div class='msg error'>❌ Error! Book not added.</div>";
        }
    }
}
?>

<a class="back-btn" href="index.php">⬅ Back</a>

</div>

<!-- Footer -->
<footer>
    © 2026 Library System | Developed by You 💻
</footer>

</body>
</html>