

<head>
    <link href="login&signup.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
</head>

<body>
    <div class="main">
        <div class="container_1">
            <div class="logo"><img src="sip_with_kunal.png"/></div>
            <div><h2 class="title" style="font-weight: 900; font-size: 50px;">Sip with Kunal</h2></div>
            <!-- <img src="images logo.png"> -->
        </div>


        <div class="container_2">
            <form action="login_conn.php" method = "post">
                <div class="inner"><label><h2>User Name</h2> <input type="text" id="box" name="fullName" placeholder="Enter Your User Name"></label></div>

                <!-- <div class="inner"><label><h2>Last Name</h2> <input type="text" id="box" name="lastName" placeholder="Last Name"></label></div> -->
                <div class="inner"><label><h2>Password</h2> <input type="password" id="box" name="password" placeholder="Password"></label></div>
                <!-- <label>Adhar Photo <input type="file" id="adharPhoto" name="adharPhoto"></label><br> -->
                <button id="login"><b>login</b></button><br>
                <a href="sign_up.php" >Create a new account</a>
    
            </form>
        </div>
    </div>


</body>

</html>