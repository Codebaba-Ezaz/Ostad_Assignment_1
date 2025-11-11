<?php

// Task 1: Expense Calculator

// 1. Create constants for app name and author
define('APP_NAME', 'Expense Calculator');
define('AUTHOR', 'Ezaz Ahmed');

?>


<?php

// 2. Print them using echo, print, and printf
echo "App Name using echo: " . APP_NAME . "<br>";
print "Author using print: " . AUTHOR . "<br>";
printf("Using printf: %s by %s <br>", APP_NAME, AUTHOR);

// 3. Create variables for food, transport, and other expenses
$food = 400;
$transport = 300;
$others = 200;

echo "<h3>My Daily Expenses:</h3>";
echo "Food: " . $food . "<br>";
echo "Transport: " . $transport . "<br>";
echo "Others: " . $others . "<br>";

// 4. Calculate total and average expense
$total = $food + $transport + $others;
$average = $total / 3;

echo "<h3>Calculation Results:</h3>";
echo "Total Expense: " . $total . "<br>";
echo "Average Expense: " . $average . "<br>";

// 5. If total > 1000, show "Budget Exceeded", else "Within Budget"
echo "<h3>Budget Status:</h3>";
if ($total > 1000) {
    echo "Budget Exceeded";
} else {
    echo "Within Budget";
}
echo "<br>";

// 6. Use ternary and switch case for expense range message
echo "<h3>Expense Range:</h3>";

// Using ternary operator
$range = ($total > 1000) ? "High" : "Low";
echo "Ternary Result: " . $range . "<br>";

// Using switch case
switch (true) {
    case $total > 1000:
        echo "Switch Result: Expensive";
        break;
    case $total > 500:
        echo "Switch Result: Moderate";
        break;
    default:
        echo "Switch Result: Cheap";
        break;
}
echo "<br><br>";

// 7. Write a function to calculate total expense
function calculateTotal($f, $t, $o) {
    return $f + $t + $o;
}

// 8. Write another function to check the budget and show the result
function checkBudget($amount) {
    if ($amount > 1000) {
        return "Budget Exceeded";
    } else {
        return "Within Budget";
    }
}

echo "<h3>Using Functions:</h3>";
$myTotal = calculateTotal($food, $transport, $others);
echo "Total from function: " . $myTotal . "<br>";

$status = checkBudget($myTotal);
echo "Budget Status: " . $status . "<br>";

?>

</body>
</html>
