<?php

// Task 2: Array and File Handling

?>
<!DOCTYPE html>
<html>
<head>
    <title>Task 2 - Array and File Handling</title>
</head>
<body>

<h1>Array and File Handling</h1>

<?php

// 1. Create an array with categories and expenses
$expenses = array(
    'Food' => 300,
    'Transport' => 150,
    'Entertainment' => 100
);

echo "<h3>Original Expenses:</h3>";
foreach ($expenses as $category => $amount) {
    echo $category . ": " . $amount . "<br>";
}

// 2. Use array functions like array_push, array_pop, array_merge, and array_sum
echo "<h3>Array Functions:</h3>";

$items = array('Food', 'Transport', 'Entertainment');

// array_push - add to array
array_push($items, 'Shopping');
echo "After array_push: " . implode(", ", $items) . "<br>";

// array_pop - remove from array
$removed = array_pop($items);
echo "Removed: " . $removed . "<br>";

// array_merge - combine arrays
$moreItems = array('Health', 'Education');
$allItems = array_merge($items, $moreItems);
echo "After array_merge: " . implode(", ", $allItems) . "<br>";

// array_sum - sum values
$amounts = array(300, 150, 100, 50);
$total = array_sum($amounts);
echo "Total using array_sum: " . $total . "<br>";

// 3. Convert a string of expenses to array (explode) and back to string (implode)
echo "<h3>String to Array and Back:</h3>";

$expenseString = "500,200,150,100";
echo "Original String: " . $expenseString . "<br>";

$expenseArray = explode(",", $expenseString);
echo "After explode: " . implode(" | ", $expenseArray) . "<br>";

// 4. Use string functions like strtoupper, strlen, substr, and str_replace
echo "<h3>String Functions:</h3>";

$text = "expense budget";

echo "Original: " . $text . "<br>";
echo "strtoupper: " . strtoupper($text) . "<br>";
echo "strlen: " . strlen($text) . "<br>";
echo "substr: " . substr($text, 0, 7) . "<br>";
echo "str_replace: " . str_replace("budget", "planning", $text) . "<br>";

// 5. Create a file named expenses.txt and write your expense data into it
echo "<h3>File Handling:</h3>";

$file = "expenses.txt";
$content = "Food: 300\nTransport: 150\nEntertainment: 100\n";

file_put_contents($file, $content);
echo "File created and data written.<br>";

// 6. Append a new expense and read the file to show data on page
$newExpense = "Shopping: 200\n";
file_put_contents($file, $newExpense, FILE_APPEND);

$fileContent = file_get_contents($file);
echo "<h3>File Contents:</h3>";
echo "<pre>";
echo $fileContent;
echo "</pre>";

?>

</body>
</html>
