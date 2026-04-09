<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Books List</title>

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
        }

        header {
            position: relative;
            z-index: 2;
            background: rgba(0,0,0,0.8);
            color: white;
            padding: 15px;
            text-align: center;
        }

        .container {
            position: relative;
            z-index: 2;
            width: 85%;
            margin: 50px auto;
            background: rgba(255,255,255,0.95);
            padding: 20px;
            border-radius: 10px;
        }

        h2 {
            text-align: center;
        }

        .search-box {
            text-align: center;
            margin-bottom: 15px;
        }

        .search-box input {
            padding: 8px;
            width: 250px;
        }

        .search-box button {
            padding: 8px 15px;
            background: orange;
            border: none;
            color: white;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #333;
            color: white;
            padding: 12px;
        }

        td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ccc;
        }

        tr:hover {
            background-color: #f2f2f2;
        }

        .delete-btn {
            background: red;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 5px;
        }

        .back-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px;
            background: #007BFF;
            color: white;
            text-decoration: none;
        }

        footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            background: rgba(0,0,0,0.8);
            color: white;
            text-align: center;
            padding: 10px;
        }

        .no-data {
            text-align: center;
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="overlay"></div>

<header>
    📚 View Books
</header>

<div class="container">

<h2>Books List</h2>

<!-- Search -->
<form method="GET" class="search-box">
    <input type="text" name="search" placeholder="Search by title or author">
    <button type="submit">🔍 Search</button>
</form>

<table>
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Author</th>
    <th>Quantity</th>
    <th>Action</th>
</tr>

<?php
$search = "";

if(isset($_GET['search'])){
    $search = $_GET['search'];
    $query = "SELECT * FROM books 
              WHERE title LIKE '%$search%' 
              OR author LIKE '%$search%'";
} else {
    $query = "SELECT * FROM books";
}

$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['title']}</td>
            <td>{$row['author']}</td>
            <td>{$row['quantity']}</td>
            <td>
                <a class='delete-btn' onclick='return confirm(\"Delete this book?\")' href='?delete={$row['id']}'>Delete</a>
            </td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='5' class='no-data'>No Books Found</td></tr>";
}
?>

</table>

<?php
// DELETE CODE (IMPORTANT)
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM books WHERE id=$id");
    echo "<script>alert('Book Deleted Successfully'); window.location='view_books.php';</script>";
}
?>

<a class="back-btn" href="index.php">⬅ Back</a>

</div>

<footer>
    © 2026 Library System
</footer>

<script src="script.js"></script>

</body>
</html>