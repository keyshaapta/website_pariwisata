<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="login.css">
    <title>login</title>
   
</head>
<body>

    <div class="lgn">
        <div class="mix">
        <div class="atr">
            <img src="foto\lgn.png" alt="">
        </div>
        
    <div class="background">
        <div class="card">
        <form action="P_lgn.php" method="post">
            <h1>LOGIN</h1>

            <?php if(isset($_GET['error'])): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>

            <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($_GET['success']); ?>
                </div>
            <?php endif; ?>

            <input type="text" name="email" id="" placeholder="masukkan email kamu" required><br>
            <input type="password" name="password" id="" placeholder="masukkan password kamu" required><br>
            <button type="submit">Login</button>
            <P>belum punya akun? <a href="register.php">register yuk</a></P>
        </form>
        </div>
        </div>
        </div>
    </div>
</body>
</html>