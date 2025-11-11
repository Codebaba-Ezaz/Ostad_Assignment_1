<?php

session_start();

// Task 3: Session and Exception Handling

// 1. Start a session and take user name and budget from a simple form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    
    if ($action == 'save') {
        $name = $_POST['name'];
        $budget = $_POST['budget'];
        
        $_SESSION['user_name'] = $name;
        $_SESSION['user_budget'] = $budget;
    }
    
    if ($action == 'delete') {
        session_destroy();
        session_start();
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Task 3 - Session and Exception Handling</title>
</head>
<body>

<h1>Session and Exception Handling</h1>

<?php

// 2. Store the data in session and show "Welcome, (name)! Your budget is (amount)."
if (isset($_SESSION['user_name']) && isset($_SESSION['user_budget'])) {
    echo "<h3>Welcome, " . $_SESSION['user_name'] . "! Your budget is " . $_SESSION['user_budget'] . ".</h3>";
}

?>

<h3>Enter Your Details</h3>
<form method="POST">
    <input type="text" name="name" placeholder="Enter name" required>
    <input type="number" name="budget" placeholder="Enter budget" required>
    <button type="submit" name="action" value="save">Save Session</button>
</form>

<?php

// 3. Add a button to delete the session
if (isset($_SESSION['user_name'])) {
    ?>
    <form method="POST" style="display:inline;">
        <button type="submit" name="action" value="delete">Delete Session</button>
    </form>
    <?php
}

?>

<hr>

<?php

// 4. Create a recursive function to calculate sum from an array
function recursiveSum($arr, $index = 0) {
    if ($index >= count($arr)) {
        return 0;
    }
    return $arr[$index] + recursiveSum($arr, $index + 1);
}

$numbers = array(10, 20, 30, 40);
$sum = recursiveSum($numbers);

echo "<h3>Recursive Sum</h3>";
echo "Array: " . implode(", ", $numbers) . "<br>";
echo "Sum using recursion: " . $sum . "<br>";

// 5. Create a function that applies a discount using a callback
function applyDiscount($amount, $callback) {
    return $callback($amount);
}

$price = 1000;
$discountedPrice = applyDiscount($price, function($p) {
    return $p * 0.90; // 10% discount
});

echo "<h3>Discount with Callback</h3>";
echo "Original Price: " . $price . "<br>";
echo "Discounted Price: " . $discountedPrice . "<br>";

// 6. Write a function that divides two numbers and handle errors with try-catch-finally
function divideNumbers($num1, $num2) {
    try {
        if ($num2 == 0) {
            throw new Exception("Cannot divide by zero!");
        }
        $result = $num1 / $num2;
        return "Division Result: " . $result;
    } catch (Exception $e) {
        return "Error: " . $e->getMessage();
    } finally {
        // This always runs
    }
}

echo "<h3>Division with Exception Handling</h3>";
echo divideNumbers(100, 5) . "<br>";
echo divideNumbers(100, 0) . "<br>";

?>

</body>
</html>
