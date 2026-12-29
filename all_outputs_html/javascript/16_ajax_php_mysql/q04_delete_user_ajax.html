<!DOCTYPE html>
<html>
<head>
    <title>Index 16 Program 4: Delete User via AJAX</title>
</head>
<body>

<h1>Index 16 Program 4: Delete User via AJAX</h1>

<?php
if(isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $conn = mysqli_connect('localhost', 'root', 'root', 'test_db');
    if($conn) {
        $sql = "DELETE FROM users WHERE id=$id";
        if(mysqli_query($conn, $sql)) {
            echo "User with ID $id deleted.";
        } else {
            echo "Delete failed.";
        }
    } else {
        echo "Failed to connect to database.";
    }
    exit();
}
?>

User ID to Delete: <input type="text" id="uid">
<button onclick="deleteUser()">Delete</button>
<div id="msg"></div>

<script>
function deleteUser() {
    var id = document.getElementById("uid").value;
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            document.getElementById("msg").innerHTML = this.responseText;
        }
    };
    xhttp.open("POST", "", true);
    xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhttp.send("id=" + encodeURIComponent(id));
}
</script>

</body>
</html>
