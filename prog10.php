<!DOCTYPE html>
<html>
    <head>
        <title>Remove duplicate</title>
    </head>
    <body>
        <?php
        $a=[1,1,2,2,3,3,4,4,5,5];
        $u=array_values(array_unique($a));
        echo "Original List: ";
        print_r($a);
        echo "<br> Unique List: ";
        print_r($u);
        ?> 
    </body>
</html>