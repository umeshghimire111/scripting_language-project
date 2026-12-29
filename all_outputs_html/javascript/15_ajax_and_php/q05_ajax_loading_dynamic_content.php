<!DOCTYPE html>
<html>
<head>
    <title>Index 15 Program 5: AJAX Loading Dynamic Content</title>
</head>
<body>

<h1>Index 15 Program 5: AJAX Loading Dynamic Content</h1>

<?php
if(isset($_POST['load'])) {
    echo "This content is loaded dynamically at " . date("h:i:s A");
    exit();
}
?>

<button onclick="loadFile()">Load Message</button>
<div id="fileResult"></div>

<script>
function loadFile() {
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            document.getElementById("fileResult").innerHTML = this.responseText;
        }
    };
    xhttp.open("POST", "", true);
    xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhttp.send("load=1");
}
</script>

</body>
</html>
