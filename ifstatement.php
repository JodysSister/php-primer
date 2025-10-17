<?php 
    $title="If Statement";
    include 'includes/header.php' ?>
    <h3 style="color: red"></h3>
    <h1><?php echo $title ?></h1>
    <?php
        //An If statement that will carry out an action based on the value of the variable.

        echo '<h2>If Statement</h2>';
        $grade = 80;
        // ===, ==, >, < , <=, >=,
        if($grade >= 50){
            echo '<h3 style="color: green">You have Passed!</h3>';
        }
        else {
            echo '<h3 style="color:red">You have Failed!</h3>';
        }
        $grade ='C';
         //If-Else If-Else
        if($grade == 'A'){
            echo '<h2 style="color: green">You are a Superstar!</h2>' ;
        }
        elseif ($grade == 'B'){
            echo '<h2  style="color:blue">You did well!</h2>';
        }
        else{
            echo '<h2  style="color:red">You failed.</h2>';
        }
    ?>
    
</body>
</html>