<?php
// config.php dosyasını dahil et (Veritabanı bağlantısı için)
require_once "config.php";

// Değişkenleri tanımlama
$username = $email = $password = $confirm_password = "";
$username_err = $email_err = $password_err = $confirm_password_err = "";

// Form gönderildiğinde verileri işleme
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Kullanıcı Adı Kontrolü
    if (empty(trim($_POST["username"]))) {
        $username_err = "Lütfen bir kullanıcı adı giriniz.";
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', trim($_POST["username"]))) {
        $username_err = "Kullanıcı adı sadece harf, sayı ve alt çizgi içerebilir.";
    } else {
        // Kullanıcı adının zaten var olup olmadığını kontrol et
        $sql = "SELECT id FROM users WHERE username = ?";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $param_username);
            $param_username = trim($_POST["username"]);
            
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                if (mysqli_stmt_num_rows($stmt) == 1) {
                    $username_err = "Bu kullanıcı adı zaten alınmış.";
                } else {
                    $username = trim($_POST["username"]);
                }
            } else {
                echo "HATA: Bir şeyler ters gitti. Lütfen daha sonra tekrar deneyiniz.";
            }
            mysqli_stmt_close($stmt);
        }
    }

    // 2. E-posta Kontrolü (Username ile benzer mantık)
    if (empty(trim($_POST["email"]))) {
        $email_err = "Lütfen bir e-posta adresi giriniz.";
    } elseif (!filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL)) {
         $email_err = "Lütfen geçerli bir e-posta adresi giriniz.";
    } else {
        // E-postanın zaten var olup olmadığını kontrol et
        $sql = "SELECT id FROM users WHERE email = ?";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $param_email);
            $param_email = trim($_POST["email"]);
            
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                if (mysqli_stmt_num_rows($stmt) == 1) {
                    $email_err = "Bu e-posta adresi zaten kayıtlı.";
                } else {
                    $email = trim($_POST["email"]);
                }
            } else {
                echo "HATA: Bir şeyler ters gitti. Lütfen daha sonra tekrar deneyiniz.";
            }
            mysqli_stmt_close($stmt);
        }
    }

    // 3. Şifre Kontrolü
    if (empty(trim($_POST["password"]))) {
        $password_err = "Lütfen bir şifre giriniz.";
    } elseif (strlen(trim($_POST["password"])) < 6) {
        $password_err = "Şifre en az 6 karakter olmalıdır.";
    } else {
        $password = trim($_POST["password"]);
    }

    // 4. Şifre Tekrar Kontrolü
    if (empty(trim($_POST["confirm_password"]))) {
        $confirm_password_err = "Lütfen şifreyi tekrar giriniz.";
    } else {
        $confirm_password = trim($_POST["confirm_password"]);
        if (empty($password_err) && ($password != $confirm_password)) {
            $confirm_password_err = "Şifreler eşleşmiyor.";
        }
    }

    // Hata yoksa, kullanıcıyı veritabanına ekle
    if (empty($username_err) && empty($email_err) && empty($password_err) && empty($confirm_password_err)) {
        
        // SQL sorgusunu hazırla
        $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        
        if ($stmt = mysqli_prepare($link, $sql)) {
            // Parametreleri bağla
            mysqli_stmt_bind_param($stmt, "sss", $param_username, $param_email, $param_password);
            
            // Parametre değerlerini ata
            $param_username = $username;
            $param_email = $email;
            // Şifreyi güvenlik için hashle (SHA-256'dan daha güvenli)
            $param_password = password_hash($password, PASSWORD_DEFAULT); 
            
            // Sorguyu çalıştır
            if (mysqli_stmt_execute($stmt)) {
                // Başarılıysa Giriş sayfasına yönlendir
                header("location: login.php");
            } else {
                echo "HATA: Kayıt işlemi sırasında bir hata oluştu.";
            }

            mysqli_stmt_close($stmt);
        }
    }
    
    // Bağlantıyı kapat
    mysqli_close($link);
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kayıt Ol | Kozmik Keşif</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Sadece bu sayfa için ek stil (Kayıt Formunu Ortalamak) */
        body { display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .wrapper { width: 360px; padding: 20px; background-color: rgba(12, 13, 27, 0.7); border-radius: 10px; box-shadow: 0 0 20px rgba(168, 213, 226, 0.2); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #a8d5e2; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #1a233a; background-color: #05050e; color: #f0f8ff; border-radius: 5px; }
        .help-block { color: #ff6347; font-size: 0.9em; margin-top: 5px; }
        .btn { display: inline-block; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; margin-right: 10px; transition: background-color 0.3s; }
        .btn-primary { background-color: #a8d5e2; color: #0c0d1b; }
        .btn-primary:hover { background-color: #f0f8ff; }
    </style>
</head>
<body>
    <div class="wrapper">
        <h2>Kayıt Ol</h2>
        <p>Lütfen kayıt olmak için bilgilerinizi giriniz.</p>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            
            <div class="form-group">
                <label>Kullanıcı Adı</label>
                <input type="text" name="username" class="form-control" value="<?php echo $username; ?>">
                <span class="help-block"><?php echo $username_err; ?></span>
            </div>

            <div class="form-group">
                <label>E-posta</label>
                <input type="email" name="email" class="form-control" value="<?php echo $email; ?>">
                <span class="help-block"><?php echo $email_err; ?></span>
            </div>
            
            <div class="form-group">
                <label>Şifre</label>
                <input type="password" name="password" class="form-control">
                <span class="help-block"><?php echo $password_err; ?></span>
            </div>
            
            <div class="form-group">
                <label>Şifreyi Onayla</label>
                <input type="password" name="confirm_password" class="form-control">
                <span class="help-block"><?php echo $confirm_password_err; ?></span>
            </div>
            
            <div class="form-group">
                <input type="submit" class="btn btn-primary" value="Kayıt Ol">
            </div>
            
            <p>Zaten bir hesabınız var mı? <a href="login.php">Giriş Yap</a>.</p>
        </form>
    </div>    
</body>
</html>