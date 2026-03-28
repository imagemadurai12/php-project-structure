<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>


    <?php

        // $a=10; $b=100;

        // function calc()
        // {
        //     $GLOBALS['c']=$GLOBALS['a']+$GLOBALS['b'];
        // }
        // calc();

        // echo "Calculation value is : ".$c;



        // echo $_SERVER['PHP_SELF']."<br>";
        // echo basename($_SERVER['PHP_SELF'])."<br>";
        // echo $_SERVER['SERVER_NAME']."<br>";
        // echo $_SERVER['HTTP_HOST']."<br>";
        // echo $_SERVER['HTTP_REFERER']."<br>";
        // echo $_SERVER['HTTP_USER_AGENT']."<br>";
        // echo $_SERVER['SCRIPT_NAME']."<br>";

        // if($_SERVER['REQUEST_METHOD']=="GET")
        // if(isset($_POST['submit']))
        // {
        //     $username=$_POST['username'];

        //     if($username)
        //     {
        //         echo "Username : ".$username;
        //     }
        //     else{
        //         echo "Have Error";
        //     }
        // }
        if(isset($_GET['submit']))
        {
            $username=$_GET['username'];

            if($username)
            {
                echo "Username : ".$username;
            }
            else{
                echo "Have Error";
            }
        }


    ?>
    

    <!-- REQUEST -->

    <form method="GET" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <input type="text" name="username" id="" placeholder="Enter the username"> <br> <br>
        <input type="submit" name="submit">
    </form>


</body>
</html>