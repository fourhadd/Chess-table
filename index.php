<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <title>Table generator</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h2 { text-align: center; color: #0b55a4; }
        p { text-align: center; }
        table {
            margin:auto;
            border: 3px solid ;
        }
        th {
            border: 1px;
            text-align: center;
            min-width: 40px;
            background: #fff;
        }
        td {
            border: 2px solid ;
            width: 48px;
            height: 48px;
            text-align: center;
        }
        .black_parts {
            display:inline-block;
            width:48px;
            height:48px;
            
            background:#000;
        }
    </style>
</head>
<body>

<h2>Chess table</h2>


<table>
    <tr>
        <?php
        $cols = 10;
        for ($i = 0; $i < $cols; $i++) {
            
        }
        ?>
    </tr>

    <?php
    $rows = 10;
    for ($j = 1; $j < $rows; $j++) {
        echo "<tr>";
        
        for ($i = 1; $i < $cols; $i++) {
            if (($i+$j)%2==1) {
                echo "<td><span class='black_parts'></span></td>";
            } else {
                echo "<td></td>";
            }
        }
        echo "</tr>";
    }
    ?>
</table>

</body>
</html>