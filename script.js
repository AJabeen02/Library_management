// Library System JS

console.log("Library System Loaded");

// Welcome message
function showMessage() {
    alert("Welcome to Library Management System!");
}

// Confirm delete
function confirmDelete() {
    return confirm("Are you sure you want to delete this book?");
}

// Validate Add Book form
function validateForm() {
    var title = document.getElementById("title").value;
    var author = document.getElementById("author").value;
    var quantity = document.getElementById("quantity").value;

    if (title == "" || author == "" || quantity == "") {
        alert("All fields are required!");
        return false;
    }

    if (quantity <= 0) {
        alert("Quantity must be greater than 0!");
        return false;
    }

    return true;
}

// Validate Search
function validateSearch() {
    var search = document.getElementById("search").value;

    if (search.trim() == "") {
        alert("Enter something to search!");
        return false;
    }

    return true;
}