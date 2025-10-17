 <?php 
    $title="String Manipulation";
    include 'includes/header.php' 
?>
    <h1><?php echo $title ?></h1>
    <?php
        $phrase1 = "By taking this class ";
        $phrase2 = "I will be seeked out & offered 3x what I'm making.";
        $name = "janis atuk-jones";
        echo $phrase1 . ", " . $phrase2;
        echo "<br/>";
        //String tansformation
        echo 'Uppercase first letter with function ucfirst:' . "  " . ucfirst($name) . '<br/>';
        echo 'Uppercase each words with function ucwords:' . ucwords($name) . '<br/>';
        echo "Uppercase all letters with function strtoupper: " . strtoupper($name) . '<br/>';
        echo "Lowercase all the capitalized letters with function strtolower and a string inside parenthesis: " . strtolower("THIS STRING WAS CAPITALIZED") . ". <br/>";

        echo '<hr/>';

        echo "Repeat string with function str_repeat with word or var as 1st argument comma then # to repeat as 2nd argument: " . str_repeat('Hello  ' . ", ", 5) . '<br/>';
        echo 'Repeat String with Nested Function of strtoupper and str_repeat as 1st argument of function: ' . strtoupper(str_repeat('janis' . ", ", 5)) . '<br/>';
        echo 'Get a substring with substr function with string or var as 1st arg comma,
                starting point of string as # comma, and how many chars as 3rd argument: ' . substr($name, 4, 6) . '<br/>'; 
        echo 'Get position of string w fnctn strpos using string or var as 1st arg comma, quote letter j end-quote: ' . strpos($name, 'j') . '<br/>';
        echo 'Find char "n" w fnctn strchr with string as 1st arg comma quoted letter as 2nd arg: ' . strchr($name, 'n') . '<br/>';
        echo 'Find length of string with strlen fnctn passing a string or var as arg: ' . strlen($name) . '<br/>';

        echo 'Without trim: ' . "A" . " B C D " . "E" . "<br/>";
        echo 'Trim both sides with trim fnctn: ' . "A" . trim(" B C D ") . "E" . "<br/>";
        echo 'Trim left side with ltrim fnctn: ' . "A" . ltrim(" B C D ") . "E" . "<br/>";
        echo 'Trim right side with rtrim fnctn: ' . "A" . rtrim(" B C D ") . "E" . "<br/>";
        echo "Replace 3x with 5x in phrase2 var with str_replace fnctn: " . str_replace("3x", "5x", $phrase2) . "<br/>";


    ?>
</body>
</html>