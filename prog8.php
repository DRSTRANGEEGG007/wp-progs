<!DOCTYPE html>
<html>
    <head>
        <title>Color Change</title>
        <?php
        $colors= [
        'Sunday'=>'#FF5733',
        'Monday'=>'#33ff57',
        'Tuesday'=>'#3357ff',
        'Wednesday'=>'#ffff33',
        'Thursday'=>'#ff33ff',
        'Friday'=>'#33ffff',
        'Saturday'=>'#ff3333'];
        $day=date('l');
        $bg=$colors[$day]??
        '#FFFFFF';
        echo
        "<style>
        body{background-color:{$bg};margin:0;font-family:sans-serif}
        </style>";
        ?>
        </head>
<body>
<h1>Welcome!Today is<?php echo
htmlspecialchars($day,ENT_QUOTES);?></h1>
</body>
</html>