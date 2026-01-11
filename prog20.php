<!DOCTYPE html>
<html>
    <head>
        <title>Exception handling</title>
    </head>
    <body>
        <?php
        function divide($a,$b){
            if(!$b)throw new Exception("Cannot divide by zero");
            return $a/$b;}
        function validDate($d,$f='Y-m-d')
        {
            $dt=DateTime::createFromFormat($f,$d);
            if(!$dt||$dt->format($f)!==$d)
                throw new Exception("Invalid date format");
            echo "The date $d is valid.<br>";}
            try{echo divide(10,2)."<br>";
            echo divide(10,0)."<br>";}catch(Exception $e){
                echo "Division error: ".$e->getMessage()."<br>";}
                try{validDate("2023-03-10"); validDate("10/03/2023");}
                catch(Exception $e)
                {
                    echo "Date error: ".$e->getMessage()."<br>";
                }
                ?>
                </body>
                </html>