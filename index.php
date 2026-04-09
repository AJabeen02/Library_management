<!DOCTYPE html>
<html>
<head>
    <title>Library System</title>

    <link rel="stylesheet" href="style.css">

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

        header {
            position: relative;
            z-index: 2;
            background: rgba(0,0,0,0.8);
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 22px;
        }

        .container {
            position: relative;
            z-index: 2;
            text-align: center;
            margin-top: 150px;
            color: white;
        }

        /* 🔥 Welcome style */
        .welcome {
            color: #ffcc00;
            text-shadow: 0 0 10px #d94fb2;
            margin-bottom: 30px;
        }

        .card {
            display: inline-block;
            padding: 30px;
            background: rgba(255,255,255,0.95);
            border-radius: 12px;
        }

        .btn {
            display: block;
            margin: 15px auto;
            padding: 12px;
            width: 240px;
            text-decoration: none;
            color: white;
            border-radius: 8px;
            font-weight: bold;
        }

        .add {
            background: #4caf50;
        }

        .view {
            background: #1976d2;
        }

        .btn:hover {
            opacity: 0.8;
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

<header>
    📚 Library Management System
</header>

<div class="container">

    <h1 class="welcome">Welcome all</h1>

    <div class="card">
        <a class="btn add" href="add_book.php">➕ Add Book</a>
        <a class="btn view" href="view_books.php">📖 View Books</a>
    </div>

</div>

<footer>
    © 2026 Library System | Developed by 💻
</footer>

<script src="script.js"></script>

</body>
</html>