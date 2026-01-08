<?php
// Oturumu başlat
session_start();

// Kullanıcı zaten giriş yapmışsa ana sayfaya yönlendir
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: index.php");
    exit;
}

require_once "config.php";

$username = $password = "";
$username_err = $password_err = $login_err = "";

// Form gönderildiğinde verileri işle
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Kullanıcı Adı/E-posta Kontrolü
    if (empty(trim($_POST["username"]))) {
        $username_err = "Lütfen kullanıcı adınızı veya e-postanızı giriniz.";
    } else {
        $username = trim($_POST["username"]);
    }

    // 2. Şifre Kontrolü
    if (empty(trim($_POST["password"]))) {
        $password_err = "Lütfen şifrenizi giriniz.";
    } else {
        $password = trim($_POST["password"]);
    }

    // Hata yoksa veritabanından kullanıcıyı kontrol et
    if (empty($username_err) && empty($password_err)) {
        
        // Kullanıcının kullanıcı adı veya e-posta ile giriş yapmasına izin ver
        $sql = "SELECT id, username, password FROM users WHERE username = ? OR email = ?";
        
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "ss", $param_username, $param_email);
            
            // Hem username hem de email parametrelerine girilen değeri atıyoruz
            $param_username = $username; 
            $param_email = $username; 
            
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);

                // Kullanıcı bulunduysa
                if (mysqli_stmt_num_rows($stmt) == 1) {
                    mysqli_stmt_bind_result($stmt, $id, $db_username, $hashed_password);
                    if (mysqli_stmt_fetch($stmt)) {
                        // Şifre doğrulama
                        if (password_verify($password, $hashed_password)) {
                            
                            // Oturumu başlat
                            session_start();
                            
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["username"] = $db_username;                            
                            
                            // Ana sayfaya yönlendir
                            header("location: index.php");
                        } else {
                            // Şifre yanlış
                            $login_err = "Kullanıcı adı veya şifre yanlış.";
                        }
                    }
                } else {
                    // Kullanıcı adı/e-posta bulunamadı
                    $login_err = "Kullanıcı adı veya şifre yanlış.";
                }
            } else {
                echo "HATA: Bir şeyler ters gitti. Lütfen daha sonra tekrar deneyiniz.";
            }

            mysqli_stmt_close($stmt);
        }
    }
    
    mysqli_close($link);
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Giriş Yap | Kozmik Keşif</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* SADECE BU SAYFA İÇİN EK STİL: Formu ortalar ve görünümünü sağlar */
        body { display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .wrapper { 
            width: 360px; 
            padding: 20px; 
            background-color: rgba(12, 13, 27, 0.7); 
            border-radius: 10px; 
            box-shadow: 0 0 20px rgba(168, 213, 226, 0.2); 
            text-align: left; /* İçerik soldan başlasın */
        }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #a8d5e2; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #1a233a; background-color: #05050e; color: #f0f8ff; border-radius: 5px; }
        .help-block { color: #ff6347; font-size: 0.9em; margin-top: 5px; }
        .btn { display: inline-block; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; margin-right: 10px; transition: background-color 0.3s; }
        .btn-primary { background-color: #a8d5e2; color: #0c0d1b; }
        .btn-primary:hover { background-color: #f0f8ff; }
        h2 { text-align: center; }
        p { text-align: center; }
        /* Hata bloğu stili */
        .alert-danger { background-color: #3e0b0b; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="wrapper">
        <h2>Giriş Yap</h2>
        <?php 
        if(!empty($login_err)){
            echo '<div class="alert alert-danger help-block">' . $login_err . '</div>';
        }        
        ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            
            <div class="form-group">
                <label>Kullanıcı Adı veya E-posta</label>
                <input type="text" name="username" class="form-control" value="<?php echo $username; ?>">
                <span class="help-block"><?php echo $username_err; ?></span>
            </div>
            
            <div class="form-group">
                <label>Şifre</label>
                <input type="password" name="password" class="form-control">
                <span class="help-block"><?php echo $password_err; ?></span>
            </div>
            
            <div class="form-group">
                <input type="submit" class="btn btn-primary" value="Giriş Yap">
            </div>
            
            <p>Hesabınız yok mu? Hemen <a href="register.php">Kayıt Ol</a>.</p>
        </form>
    </div>    
</body>
</html>