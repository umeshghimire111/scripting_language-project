<!DOCTYPE html>
<html>
<head>
    <title>Index 16 Program 2: Search Users via AJAX</title>
</head>
<body>

<h1>Index 16 Program 2: Search Users via AJAX</h1>

<?php
if(isset($_GET['q'])) {
    $q = $_GET['q'];
    $conn = mysqli_connect('localhost', 'root', 'root', 'test_db');
    if($conn) {
        $q_escaped = mysqli_real_escape_string($conn, $q);
        $sql = "SELECT username FROM users WHERE username LIKE '%$q_escaped%'";
        $result = mysqli_query($conn, $sql);
        if($result) {
            while($row = mysqli_fetch_assoc($result)) {
                echo htmlspecialchars($row['username']) . "<br>";
            }
        }
    }
    exit();
}
?>

Search User: <input type="text" onkeyup="searchUser(this.value)">
<div id="result"></div>

<script>
function searchUser(str) {
    if (str.length == 0) {
        document.getElementById("result").innerHTML = "";
        return;
    }
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            document.getElementById("result").innerHTML = this.responseText;
        }
    };
    xhttp.open("GET", "?q=" + encodeURIComponent(str), true);
    xhttp.send();
}
</script>

</body>
</html>
