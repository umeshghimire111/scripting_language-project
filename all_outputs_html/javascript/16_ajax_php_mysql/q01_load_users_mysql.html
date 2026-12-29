<!DOCTYPE html>
<html>
<head>
    <title>Index 16 Program 1: Load Users from MySQL</title>
</head>
<body>

<h1>Index 16 Program 1: Load Users from MySQL</h1>

<?php
if(isset($_POST['action'])) {
    $conn = mysqli_connect('localhost', 'root', 'root', 'test_db');
    if($conn) {
        $result = mysqli_query($conn, "SELECT username FROM users");
        if($result) {
            while($row = mysqli_fetch_assoc($result)) {
                echo $row['username'] . "<br>";
            }
        }
    }
    exit();
}
?>

<button onclick="loadUsers()">Load Users</button>
<div id="users"></div>

<script>
function loadUsers() {
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            document.getElementById("users").innerHTML = this.responseText;
        }
    };
    xhttp.open("POST", "", true);
    xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhttp.send("action=load");
}
</script>

</body>
</html>
