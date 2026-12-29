<!DOCTYPE html>
<html>
<head>
    <title>Index 15 Program 4: AJAX for Live Search</title>
</head>
<body>

<h1>Index 15 Program 4: AJAX for Live Search</h1>

<?php
if(isset($_GET['q'])) {
    $q = $_GET['q'];
    $items = array("Apple", "Banana", "Mango", "Orange", "Grapes");
    foreach($items as $item) {
        if (stripos($item, $q) !== false) {
            echo $item . "<br>";
        }
    }
    exit();
}
?>

Search: <input type="text" onkeyup="searchData(this.value)">
<p>Results: <br><span id="searchResult"></span></p>

<script>
function searchData(str) {
    if (str.length == 0) {
        document.getElementById("searchResult").innerHTML = "";
        return;
    }
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            document.getElementById("searchResult").innerHTML = this.responseText;
        }
    };
    xhttp.open("GET", "?q=" + encodeURIComponent(str), true);
    xhttp.send();
}
</script>

</body>
</html>
