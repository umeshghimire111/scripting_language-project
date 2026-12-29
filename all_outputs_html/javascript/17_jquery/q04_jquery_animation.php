<!DOCTYPE html>
<html>
<head>
    <title>Index 17 Program 4: jQuery Animation</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>
<body>

<h1>Index 17 Program 4: jQuery Animation</h1>

<button id="animateBtn">Animate Box</button>
<div id="box" style="background:gray; height:100px; width:100px; position:relative;"></div>

<script>
$(document).ready(function() {
    $("#animateBtn").click(function() {
        $("#box").animate({
            left: '250px',
            opacity: '0.5',
            height: '150px',
            width: '150px'
        });
    });
});
</script>

</body>
</html>
