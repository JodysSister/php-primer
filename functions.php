<?php 
    $title="Functions"; 
    include 'includes/header.php' ?>
    <h1><?php echo $title ?></h1>

    <?php

    /*Defining a function */
    //show how the function is defined on the screen

    echo "fnctn writeMessage( ){";
    echo "<br/>";
    echo "  echo quote You're exceeding co-worker's expectations with dignity! end quote<br/>;";
    echo "}";
    echo "<br/>";
    echo "Call the function's name so the results shows on the screen when code runs:"; 
    echo "<br/>";
    echo "writeMessage no space between name and ();";
    echo "<br/><br/>";

    function writeMessage(){
        echo "You're exceeding co-worker's expectations with dignity! <br/>";
    }
    //Call the function
    writeMessage();
    echo "<hr>";

    //show on screen what the function looks like
    echo "Fnctn passing content into the variables inside the parens:  <br/>";
    echo "Fnctn name-addNumbers($ num1, $ num2){";
    echo "<br/>";
    echo "   $ sum = $ num1 + $ num2;";
    echo "<br/>";
    echo "  echo 'The sum of $ num1 and $ num2 is $ sum <br/>";
    echo "<br/>";
    echo "} <br/>";
    echo "Call the function name including the parens.  Adding #s inside the parens passes those #s to the vars that were put inside the parens next to the name.<br/>";
    echo "name-addNumbers(10, 40)";
    echo "<br/>";

    //function with parameters
    function addNumbers($num1, $num2){
        $sum = $num1 + $num2;
        echo "The sum of $num1 and $num2 is $sum <br/>";
    }
    echo "This is the actual output from calling the function: <br/>";
    addNumbers(10, 40);
    echo "<br/>";
    echo "<hr/>";

    //assign a number to a var, then call the function with var as parameter
    echo "Testing using same function above (name-addNumbers), but passing a var inside the call to the function<br/>";
    echo "$ num2 = 500 <br/>";
    echo "Call the fnctn and pass #10 for $ num1, and pass the var $ num2: <br/>";
    echo "  Fnctn name-addNumbers(10, $ num2); <br/>";
    echo "Next line is the output from actual calling function: <br/>";
    $num2 = 500;
    addNumbers(10, $num2);
    echo '<br/>';
    echo "<hr>";

    //ability to modify the variable outside of the function is called Reference, which is done by adding a $ before var
    //this shows the number not changing because there's no reference
    echo "Even though the action inside the fnctn states to add 10 to the number 500, it does not change the value of the 500 because there's no ref of & before the var :" . '<br/>';
    echo "Function noChangeNum($ num){ </br>";
    echo "   $ num = $ num + 10; <br/>";
    echo "}";
    echo "<br/>";
    echo "$ num = 500; <br/>";
  
    function changeNum($noNum1, $noNum2){
        $noSum = $noNum1 + $noNum2;
        echo "The sum of $noNum1 and $noNum2 is $noSum <br/>";
    }
    $noNum1 = 500;
    echo "This is the output: " . "<br/>";
    changeNum($noNum1, 10);
    echo '<br/>';

    //this shows the content inside the fnctn work because a ref of & before the $var
    echo "<hr>";
    echo "<br/>";
    echo "The following allows ????? assigning variables outside the function because of the reference '&' before the var $ num: <br/><br/>";
    echo "fnction changeNumRef(&$ num3){ <br/>";
    echo "<br/>";
    echo "   $ sumRef = $ num3 +=10; <br/>" . '<br/>';
    echo "  Adding 10 to the passed var = $ sumRef. <br/>";
    echo "} <br/>";
    echo "$ num3 = 500;" . '<br/>';

    echo "changeNumRef($ num3);<br/>" . '<br/>';
    function changeNumRef(&$num3){
        $sumRef = $num3 +=10;
        echo "Adding 10 to the passed var = $sumRef.";
    }
    $num3 = 500;
    
    echo "The following is the actual output from calling the function:  ";
    echo "<br/>";
    changeNumRef($num3);
    
    echo "<hr>";

    echo "The action and keyword 'return' inside the function will output the passed values: <br/>";
    echo "fnctn returnProduct($ num1, $ num2) { <br/>";
    echo "   $ prod = $ num1 * $ num2; <br/>";
    echo "   return $ prod; <br/>";
    echo "} <br/>";

    echo "The outcome of the keyword 'return' can be stored into another fnctn: <br/>";
    echo "$ return_value = returnProduct(10, 200); <br/>";
    echo "So the arguments of 10 and 200 are passed into the fnctn returnProduct, and <br/>";
    echo "the arguments get stored into the var $ prod, which then the keyword 'return' $ prod can be echoed
    or put into a variable that gets dispalyed, which is done by: <br/>:";
    echo "$ returnValue = returnProduct(10, 200)";
    echo "echo $ returnValue; <br/>";
    echo "The following line is the actual result from the code: <br/>";

    function returnProduct($num1, $num2) {
        $prod = $num1 * $num2;
        return $prod;
    }

    $returnValue = returnProduct(10, 200);
    echo $returnValue;





    ?>
</body>
</html>