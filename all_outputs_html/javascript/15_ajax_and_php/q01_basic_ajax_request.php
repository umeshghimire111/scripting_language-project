<!DOCTYPE html>
<html>
<head>
    <title>Index 15 Program 1: Basic AJAX Request</title>
</head>
<body>

<h1>Index 15 Program 1: Basic AJAX Request</h1>

<?php
// This PHP code runs only when AJAX sends the request
if(isset($_POST['action']) && $_POST['action'] == 'load') {
    echo "Hello, this text came from the PHP server using AJAX!";
    exit(); // Stop the rest of the page from loading
}
?>

<button onclick="loadData()">Click to Load Data</button>
<div id="result"></div>

<script>
function loadData() {
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            document.getElementById("result").innerHTML = this.responseText;
        }
    };
    xhttp.open("POST", "", true); // Empty URL means send to the same file
    xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhttp.send("action=load");
}
</script>

</body>
</html>
