<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Primer - Functions</title>
</head>
<?php
$DEBUG = true;
if ($DEBUG) {
    ini_set('display_errors', 'on');
    error_reporting(E_ALL);
}
?>
<body>
    <h1>Functions</h1>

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

function writeMessage()
{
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
function addNumbers($num1, $num2)
{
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

function changeNum($noNum1)
{
    $noSum = $noNum1 +=10;
    echo "Adding 10 to the passed var = $noSum. <br/>";
}
$noNum1 = 500;
echo "This is the output: " . "<br/>";
changeNum($noNum1,);
echo '<br/>';
echo "Since $ noNum1 was changed to 500, and even though a fnctn added 10, here's how $ noNum1 is after changing it to 500<br/>
since the reference symbol $ was not put before the var name $ noNum1:";
echo $noNum1;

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
function changeNumRef(&$num3)
{
    $sumRef = $num3 += 10;
    echo "Adding 10 to the passed var = $sumRef.";
}
$num3 = 500;
echo '<br/>$num3 has been set to:'.$num3;

echo "<br.>The following is the actual output from calling the changeNumRef function:  ";
echo "<br/>";
changeNumRef($num3);
echo '<br >after calling changeNumRef($num3), <strong>$num3 is:'.$num3.'</strong>'; // NOTE: $num3 was mutated to 510

echo "<hr >changeNumRef2($ num3);<br/>" . '<br/>';
function changeNumRef2($num3) // NOTE: & was NOT used
{
    $sumRef = $num3 += 10;
    echo "Adding 10 to the passed var = $sumRef.";
}
$num3 = 500;
echo '<br/>$num3 has been reset to:'.$num3;

echo "<br.>The following is the actual output from calling the changeNumRef2 function:  ";
echo "<br/>";
changeNumRef2($num3);
echo '<br/>after calling changeNumRef2($num3), <strong>$num3 is:'.$num3.'</strong> <br/>'; // NOTE: $num3 is STILL 500

?>
</body>
</html>