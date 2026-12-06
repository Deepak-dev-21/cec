
<!DOCTYPE html>
<html>
<body>

<h2>Electricity Bill Calculator</h2>

<form method="post">
    Enter units:
    <input type="number" name="units" required>
    <input type="submit" name="submit" value="Calculate">
</form>

<?php
if(isset($_POST['submit']))
{
    $u = $_POST['units'];

    if($u <= 100)
        $bill = $u * 1.50;
    elseif($u <= 200)
        $bill = 150 + ($u-100) * 2.50;
    else
        $bill = 400 + ($u-200) * 4;

    echo "Units: $u <br>";
    echo "Bill: Rs. ".number_format($bill,2);
}
?>

</body>
</html>
