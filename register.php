<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="register.css">
    <title>register</title>
    
</head>
<body>
    <div class="rgs">
        <div class="mix">
        <div class="atr">
            <img src="foto\reg.png" alt="">
        </div>
        
    <div class="background">
        <div class="card">
        <form action="P_reg.php" method="post">
            <h1>REGISTER</h1>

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

            <input type="text" name="username" id="" placeholder="buatlah username kamu" required><br>
            <input type="email" name="email" id="" placeholder="masukkan email kamu" required><br>
            <input type="password" name="password" id="" placeholder="bikin password dulu" required><br>
            <button type="submit">Register</button><br>
            <p>udah punya akun? <a href="login.php">login yuk</a></p>
        </form>
        </div>
        </div>
        </div>
    </div>
</body>
</html>