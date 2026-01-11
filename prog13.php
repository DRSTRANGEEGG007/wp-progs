<!DOCTYPE html>
<html>
    <head>
        <title>Captcha</title>
    </head>
    <body>
        <?php
        session_start();
        function captcha($n=6)
        {$c='0123456789 abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $s='';
        for($i=0,$L=strlen($c)-1;$i<$n;$i++)
            $s.=$c[random_int(0,$L)];
        return $s;}
        echo "Captcha code is: ".captcha();
        ?>
        </body>
        </html>