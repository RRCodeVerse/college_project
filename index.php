<!DOCTYPE html>
<html>
<head>
    <title>School Portal - Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .box {
            background: white;
            padding: 30px;
            border-radius: 8px;
            width: 300px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h2 { text-align: center; color: #333; }
        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #4a90e2;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover { background: #357abd; }
        .error { color: red; text-align: center; }
        p { text-align: center; font-size: 13px; color: #666; }
    </style>
</head>
<body>

<div class="box">
    <h2>School Portal</h2>
    <p>Login as Student or Teacher</p>

    <?php

    if (isset($_GET['error'])) {
        echo "<p class='error'>Wrong email or password!</p>";
    }
    ?>

    <form action="login_check.php" method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
