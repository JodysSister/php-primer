<?php 
    $title="Date and Time Manipulation";
    include 'includes/header.php' ?>
    <h1><?php echo $title ?></h1>

    <?php

    $datenow = getdate();

        echo "Today's date:  <br/>";
        echo "Today's day:  " . $datenow['mday'] . '<br/>';
        echo "Today's month number: " . $datenow['mon'] . '<br/>';
        echo "The year is: " . $datenow['year'] . '<br/>';

    //Assign the month's number to a new variable name
    $month_number = $datenow['mon'];

    // Convert the month number to a full month name (e.g., "October")
$month_name_full = date('F', mktime(0, 0, 0, $month_number, 1, 2000));

// Convert the month number to a three-letter abbreviation (e.g., "Oct")
$month_name_abbr = date('M', mktime(0, 0, 0, $month_number, 1, 2000));

echo "Full month name: " . $month_name_full . "<br/>";

        echo "Today's date in full: " . $month_name_abbr . ". " . $datenow['mday'] . ', ' . $datenow['year'] . '<br/>'
        
        

    ?>

</body>
</html>