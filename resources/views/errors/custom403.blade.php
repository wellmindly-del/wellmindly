<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Access Denied</title>

<style>
body{
    margin:0;
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg,#ff4b2b,#ff416c);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    color:white;
}

.box{
    background:rgba(0,0,0,0.6);
    padding:40px;
    border-radius:12px;
    text-align:center;
    box-shadow:0 10px 30px rgba(0,0,0,0.4);
}

button{
    margin-top:20px;
    padding:10px 20px;
    border:none;
    border-radius:6px;
    background:#fff;
    color:#ff416c;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#ffd6de;
}
</style>

<!--<script>
alert("You cannot access this section");
window.history.back();
</script>-->

<script>
// window.onload = function(){
    // alert("⚠ Access Denied! You cannot access this section.");
// }

function goBack(){
    window.history.back();
}
</script>

</head>

<body>

<div class="box">
    <h1>🚫 Access Denied</h1>
    <p>You are not allowed to access this section.</p>
    <button onclick="goBack()">⬅ Go Back</button>
</div>

</body>
</html>
