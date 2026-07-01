<?php
if (isset($_GET['error'])) {
    echo '<div class="alert alert-danger">
            Invalid username or password.
          </div>';
}
?>

<div class="hero">
    <h3>Admin Login</h3>
    <form action="authenticate.php" method="post">
        <label for="username">Username:</label>
        <input type="text" name="username" id="username" required><br>
        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required><br>
        <button type="submit">Login</button>
    </form>
</div>