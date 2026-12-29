<!DOCTYPE html>
<html>
<head>
    <title>Index 16 Program 5: Display Users in Table</title>
</head>
<body>

<h1>Index 16 Program 5: Display Users in Table</h1>

<?php
if(isset($_POST['load'])) {
    $conn = mysqli_connect('localhost', 'root', 'root', 'test_db');
    if($conn) {
        $result = mysqli_query($conn, "SELECT * FROM users");
        echo "<table border='1'>";
        echo "<tr><th>ID</th><th>Username</th></tr>";
        if($result) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr><td>" . htmlspecialchars($row['id']) . "</td><td>" . htmlspecialchars($row['username']) . "</td></tr>";
            }
        }
        echo "</table>";
    }
    exit();
}
?>

<button onclick="showTable()">Show All Users</button>
<div id="tableData"></div>

<script>
function showTable() {
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            document.getElementById("tableData").innerHTML = this.responseText;
        }
    };
    xhttp.open("POST", "", true);
    xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhttp.send("load=1");
}
</script>

</body>
</html>
