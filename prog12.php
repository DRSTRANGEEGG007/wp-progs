<!DOCTYPE html>
<html>
    <head>
        <title>Search Data By Criteria</title>
    </head>
    <body>
        <?php
        $data=[['id'=>1,'name'=>'Srikanth','age'=>30],
        ['id'=>2,'name'=>'Srinath','age'=>35],
        ['id'=>3,'name'=>'Srinivas','age'=>50]];
        $criteria=['age'=>50];
        $res=array_values(array_filter($data,fn($e)=> !array_diff_assoc($criteria,$e)));
        print_r($res);
        ?>
        </body>
        </html>