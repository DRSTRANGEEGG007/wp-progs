<!DOCTYPE html>
<html>
    <head>
        <title>Input validation</title>
    </head>
    <body>
        <form method="post">Name:<input name="name"><br><br>
            Email:<input name="email"><br><br>
            <button>Submit</button></form>
            <?php
            if($_SERVER["REQUEST_METHOD"]==="POST")
            {
                $n=trim($_POST['name']??'');
                $e=trim($_POST['email']??'');
                echo $n?"Name: ".htmlspecialchars($n)."<br>":"Name is required<br>";
                echo empty($e) ? "Email is required<br>" : 
             (filter_var($e, FILTER_VALIDATE_EMAIL) ? 
              "Email: " . htmlspecialchars($e) . "<br>" : "Invalid email<br>");
            }
            ?>
            </body>
            </html>