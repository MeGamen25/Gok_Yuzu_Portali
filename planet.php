<?php
// DB bağlantısını başlat ve oturumu başlat
require_once "config.php";
session_start(); 

// 1. Gezegen ID'sini URL'den al
if (isset($_GET["id"]) && !empty(trim($_GET["id"]))) {
    $planet_id = trim($_GET["id"]);
} else {
    // ID yoksa ana sayfaya yönlendir
    header("location: index.php");
    exit();
}

// 2. Gezegenin tüm verilerini çekme sorgusu
$sql = "SELECT * FROM gezegenler WHERE id = ?";

if ($stmt = mysqli_prepare($link, $sql)) {
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $planet_id;

    if (mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 1) {
            // Veri bulundu
            $planet = mysqli_fetch_array($result, MYSQLI_ASSOC);
            
            // Değişkenleri tanımla
            $name_tr = $planet["name_tr"];
            $description_tr = $planet["description_tr"];
            $discoverer = $planet["discoverer"];
            $moons = $planet["moons"];
            $discovery_date = $planet["discovery_date"];
            $model_filepath = $planet["model_embed_code"]; // 3D dosya yolu

        } else {
            // Gezegen bulunamadı
            header("location: index.php");
            exit();
        }
    } else {
        echo "HATA: Veritabanı sorgusunda bir sorun oluştu.";
    }
    mysqli_stmt_close($stmt);
}
mysqli_close($link);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $name_tr; ?> Detayları | Kozmik Keşif</title>
    <link rel="stylesheet" href="css/style.css"> 
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script src="https://unpkg.com/three@0.128.0/examples/js/loaders/GLTFLoader.js"></script>
    <script src="https://unpkg.com/three@0.128.0/examples/js/controls/OrbitControls.js"></script>
</head>
<body>

    <header id="anasayfa">
        <nav>
            <h1>Kozmik Keşif</h1>
            <ul>
                <li><a href="index.php#apod">Günün Verisi</a></li>
                <li><a href="index.php#kesfet">Gezegenler</a></li>
                <?php if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true): ?>
                    <li><a href="#">Hoş Geldin, <?php echo htmlspecialchars($_SESSION["username"]); ?></a></li>
                    <li><a href="logout.php" class="btn-primary">Çıkış Yap</a></li>
                <?php else: ?>
                    <li><a href="login.php" class="btn-primary">Giriş Yap</a></li> 
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <section class="content-section" style="padding-top: 40px;">
        <h2 style="color: #f0f8ff; font-size: 2.5em; border-bottom: 2px solid #1a233a; padding-bottom: 10px;"><?php echo $name_tr; ?> Detay Sayfası</h2>

        <div class="model-container" style="margin-top: 30px; margin-bottom: 40px; background: #05050e; padding: 20px; border-radius: 10px;">
            <h4 style="color: #a8d5e2; margin-bottom: 20px; text-align: center;">3D Model Görünümü (Yakınlaştır/Uzaklaştır ve Döndür)</h4>
            
            <canvas id="planetCanvas" style="width: 100%; height: 500px; background: transparent; border-radius: 10px;"></canvas>
            
        </div>

        <div class="detail-info">
            <h3>Genel Bilgiler</h3>
            <ul style="list-style: none; padding-left: 0;">
                <li style="margin-bottom: 5px;">**Uydu Sayısı:** <?php echo $moons; ?></li>
                <li style="margin-bottom: 5px;">**İlk Gözlemleyen:** <?php echo $discoverer; ?></li>
                <li style="margin-bottom: 20px;">**Gözlem Tarihi:** <?php echo $discovery_date; ?></li>
                
                <h4 style="color: #a8d5e2; margin-top: 20px;">Açıklama</h4>
                <p><?php echo nl2br($description_tr); ?></p>
            </ul>
        </div>
    </section>

    <footer>
        <p>&copy; 2024 Kozmik Keşif Projesi. Tüm hakları saklıdır.</p>
    </footer>

    <script>
        const modelPath = '<?php echo $model_filepath; ?>'; 
        const canvas = document.getElementById('planetCanvas');
        const container = document.querySelector('.model-container');

        if (!modelPath || modelPath.trim() === '' || modelPath.indexOf('.glb') === -1) {
            canvas.style.display = 'none';
            container.innerHTML += '<p style="padding: 20px; color: #ff6347; text-align: center;">3D model dosyası (Gezegenler tablosundaki model_embed_code sütunu) tanımlanmamış.</p>';
        } else {
            // --- THREE.JS ORTAMI KURULUYOR ---
            
            const scene = new THREE.Scene();
            const renderer = new THREE.WebGLRenderer({ canvas: canvas, antialias: true, alpha: true });
            renderer.setSize(canvas.clientWidth, canvas.clientHeight);

            // Kamera ayarları
            const camera = new THREE.PerspectiveCamera(75, canvas.clientWidth / canvas.clientHeight, 0.1, 1000);
            camera.position.z = 3; // DÜZELTİLDİ: Başlangıç kamerasını modele yaklaştırdık (15'ten 3'e)

            // Işıklandırma
            const ambientLight = new THREE.AmbientLight(0xffffff, 1); 
            scene.add(ambientLight);

            const directionalLight = new THREE.DirectionalLight(0xffffff, 1);
            directionalLight.position.set(5, 5, 5).normalize();
            scene.add(directionalLight);
            
            // ===================================================
            // 🌌 SKYBOX (UZAY ARKA PLANI) YÜKLEME
            // ===================================================

            const loaderCube = new THREE.CubeTextureLoader();
            const texture = loaderCube.setPath( 'assets/skybox/' ) 
                .load( [
                    '_px.png', // +X (Sağ)
                    '_nx.png', // -X (Sol)
                    '_py.png', // +Y (Yukarı)
                    '_ny.png', // -Y (Aşağı)
                    '_pz.png', // +Z (Ön)
                    '_nz.png'  // -Z (Arka)
                ] );

            scene.background = texture; 

            // ===================================================
            // SKYBOX YÜKLEME BİTİŞİ
            // ===================================================


            // YENİ EK: ORBIT KONTROLLERİ BAŞLATILIYOR
            const controls = new THREE.OrbitControls(camera, renderer.domElement);
            controls.minDistance = 0.1; // DÜZELTİLDİ: Yakınlaşma sınırını 0.1'e düşürdük
            controls.maxDistance = 100; 
            controls.enableDamping = true; 
            controls.dampingFactor = 0.05;


            // Model yükleyiciyi başlatma
            const loader = new THREE.GLTFLoader(); 
            let planetModel;

            loader.load(modelPath, function (gltf) {
                planetModel = gltf.scene;
                
                // Modeli merkezle ve sahneye ekle
                const box = new THREE.Box3().setFromObject(planetModel);
                const center = box.getCenter(new THREE.Vector3());
                planetModel.position.sub(center); 
                
                // YAMUKLUK DÜZELTMESİ: X ekseninde 90 derece döndürme (Mars'ı düzeltir)
                planetModel.rotation.x = Math.PI / 2; 
                
                // ÖLÇEKLENDİRME: Boyut korunuyor.
                planetModel.scale.set(0.1, 0.1, 0.1); 

                scene.add(planetModel);
            }, undefined, function (error) {
                console.error('Model yüklenirken hata oluştu:', error);
                container.innerHTML = '<p style="padding: 20px; color: #ff6347; text-align: center;">Model yüklenemedi. Dosya yolu yanlış veya model formatı desteklenmiyor.</p>';
            });

            // Animasyon döngüsü
            function animate() {
                requestAnimationFrame(animate);
                
                // Kontrollerin güncellenmesi zorunludur
                controls.update();

                renderer.render(scene, camera);
            }
            animate();

            // Ekran boyutlandırması değiştiğinde canvas'ı güncelle
            window.addEventListener('resize', () => {
                camera.aspect = canvas.clientWidth / canvas.clientHeight;
                camera.updateProjectionMatrix();
                renderer.setSize(canvas.clientWidth, canvas.clientHeight);
            });
        }
    </script>
</body>
</html>