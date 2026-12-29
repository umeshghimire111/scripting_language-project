<!DOCTYPE html>
<html>
<head>
    <title>Index 17 Program 1: Hide and Show</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>
<body>

<h1>Index 17 Program 1: Hide and Show</h1>

<button id="hideBtn">Hide</button>
<button id="showBtn">Show</button>
<p id="text">This is a jQuery Hide/Show example.</p>

<script>
$(document).ready(function() {
    $("#hideBtn").click(function() {
        $("#text").hide();
    });
    $("#showBtn").click(function() {
        $("#text").show();
    });
});
</script>

</body>
</html>
