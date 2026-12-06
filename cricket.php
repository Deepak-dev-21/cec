
<!DOCTYPE html>
<html>
<body>

<h2>Indian Cricket Players</h2>

<?php
$players = array("Virat Kohli", "Rohit Sharma", "MS Dhoni",
                 "Hardik Pandya", "Jasprit Bumrah");

echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Sl.No</th><th>Player Name</th></tr>";

$i = 1;
foreach($players as $name)
{
    echo "<tr><td>$i</td><td>$name</td></tr>";
    $i++;
}
echo "</table>";
?>

</body>
</html>
