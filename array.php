 <?php 
    $title="Array";
    include 'includes/header.php' 
?>
    <h1><?php echo $title ?></h1>
    <?php
        //a variable
        $num = 3;

        //an array
        //only one datatype
        $numbers = array(1,2,3,4,5,6,7,8,9,10, 23, 44, 55, 99,103, 24, 19);
    //access the value in a subscript of the arrray using the index
        echo $numbers[3];

    //Use the function count to count how much content is inside array
        $size = count($numbers);
        echo "<p>Array numbers is size: $size</p>";

    //Output everything in the array on the screen
        for($count = 0; $count < $size; $count++){
            echo "<br/>$numbers[$count]";

        }

?>
</body>
</html>