<?php
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    echo "Hello, ".$name."!";
} else {
?>
    <form action="hello.php" method="POST">
        <label for="name">Enter your name:</label>
        <input type="text" id="name" name="name" required>
        <input type="submit" name="submit" value="Submit">
    </form>
<?php
}
?>
