<!DOCTYPE html>
<html>
<head>
    <title>Index 16 Program 3: Insert User via AJAX</title>
</head>
<body>

<h1>Index 16 Program 3: Insert User via AJAX</h1>

<?php
if(isset($_POST['name'])) {
    $name = $_POST['name'];
    $conn = mysqli_connect('localhost', 'root', 'root', 'test_db');
    if($conn) {
        $name_escaped = mysqli_real_escape_string($conn, $name);
        $sql = "INSERT INTO users (username) VALUES ('$name_escaped')";
        if(mysqli_query($conn, $sql)) {
            echo "User '$name' added successfully.";
        } else {
            echo "Failed to add user.";
        }
    } else {
        echo "Failed to connect to database.";
    }
    exit();
}
?>

Name: <input type="text" id="uname">
<button onclick="addUser()">Add User</button>
<div id="msg"></div>

<script>
function addUser() {
    var name = document.getElementById("uname").value;
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            document.getElementById("msg").innerHTML = this.responseText;
        }
    };
    xhttp.open("POST", "", true);
    xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhttp.send("name=" + encodeURIComponent(name));
}
</script>

</body>
</html>
