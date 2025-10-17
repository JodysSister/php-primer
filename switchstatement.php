<?php 
    $title="Switchstatement";
    include 'includes/header.php' 
?>
    <h1><?php echo $title ?></h1>
    <?php
        $grade = "F";
        switch($grade){
            case 'A':
                echo '<h2 style ="color: green";>You did well!</h2>';
                break;
                case 'B':
                    echo '<h2 style="color: blue";>You did ok.</h2>';
                    break;
                    default:
                    echo '<h2 style ="color: red";>You failed.</h2>';
                    break;
        }
    ?>
    
</body>
</html>