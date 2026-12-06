
<?php
$students = array("Anu", "Rahul", "Meera", "Arun", "Divya");

echo "Original Array: ";
print_r($students);

sort($students);
echo "<br>sort(): ";
print_r($students);

asort($students);
echo "<br>asort(): ";
print_r($students);

arsort($students);
echo "<br>arsort(): ";
print_r($students);
?>
