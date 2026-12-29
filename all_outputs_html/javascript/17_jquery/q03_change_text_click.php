<!DOCTYPE html>
<html>
<head>
    <title>Index 17 Program 3: Change Text with Click</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>
<body>

<h1>Index 17 Program 3: Change Text with Click</h1>

<button id="changeBtn">Change Text</button>
<p id="msg">Original Text</p>

<script>
$(document).ready(function() {
    $("#changeBtn").click(function() {
        $("#msg").text("Text has been changed by jQuery!");
    });
});
</script>

</body>
</html>
