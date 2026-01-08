
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="sign_up.css" rel="stylesheet">
</head>
<body>
    <div class="main">
        <div class="container1">
            <div class="logo"><img src="sip_with_kunal.png"/></div>
            <div class="titlt"><h1>Register Here</h1></div>
            <!-- <div class="logo"><img src="sip_with_kunal.png"/></div> -->
        </div>
        <div class="container2" >
            <form action="connection.php" method="POST">
                <div id="inner"><label><h2>Full Name</h2> <input type="text" id="box" name="fullName"></label></div>
                <!-- <div id="inner"><label><h2>Last Name</h2> <input type="text" id="box"></label></div> -->
                <div id="inner"><label><h2>Phone No</h2> <input type="tel" id="box" name="phoneNo"></label></div>
                <div id="inner"><label><h2>Adhar No</h2> <input type="text" id="box" name="adharNo" pattern="\d{4} \d{4} \d{4}" 
       maxlength="14" placeholder="1234 5678 9012" required title="Enter 12 digits as XXXX XXXX XXXX"></label></div>
                <div id="inner"><label><h2>Gmail</h2> <input type="email" id="box" name="gmail"></label></div>
                <div id="inner"><label><h2>Password</h2> <input type="password" id="box" name="password"></label></div>
                <div><button   type="submit" id="register" >Register</button></div>
            </form>
        </div>
    </div>
    
</body>
</html>