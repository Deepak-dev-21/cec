
<!DOCTYPE html>
<html>
<body>

<h2>Student Registration</h2>

<form method="post">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="text" name="email" required><br><br>
    Phone: <input type="text" name="phone" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    Confirm Password: <input type="password" name="confirm" required><br><br>

    <input type="submit" name="submit" value="Register">
    <input type="reset" value="Clear">
</form>

<?php
if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $pass = $_POST['password'];
    $confirm = $_POST['confirm'];

    if(!preg_match("/^[a-zA-Z ]+$/", $name))
        echo "Invalid Name";
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL))
        echo "Invalid Email";
    elseif(!preg_match("/^[0-9]{10}$/", $phone))
        echo "Invalid Phone";
    elseif(strlen($pass) < 8)
        echo "Password must be 8 characters";
    elseif($pass != $confirm)
        echo "Passwords do not match";
    else
        echo "Registration Successful!";
}
?>

</body>
</html>
