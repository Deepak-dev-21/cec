<html>
<head>
<title>Odd or Even</title>
</head>
<body
<h2>ODD OR EVEn CHECKING</h2>
<form method="GET">
Enter a NUmber:
<input type="text" name="num">
<input type="submit"name="submit"
value="CHECK">
</form>
<?php
if(isset($_GET['submit']))
{
$n=$_GET['num'];
if($n%2==0)
{
echo"$n is an Even NUmber";
}
else
{
echo"$n is Odd Number";
}
}
?>
</body>
</html>
