<?php
// Oturumu başlat
session_start();

// PHP ile metin çevirisi yapan yardımcı fonksiyon (Şimdilik sorun giderme için devre dışı)
function translate_to_turkish($text) {
    // Bu fonksiyon şu an devre dışı bırakıldığı için, doğrudan orijinal metni döndürüyoruz.
    return $text; 
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gökyüzü ve Yıldızlar Projesi | Kozmik Keşif</title>
    <link rel="stylesheet" href="css/style.css"> 
    <style>
        /* Mini gezegen container'ı için stil */
        .mini-planet-container {
            width: 100%;
            height: 180px; /* Modelin görüneceği alanın yüksekliği */
            margin-bottom: 15px;
            background: radial-gradient(circle, #1a233a, #000); /* Arka plan gradyanı */
            border-radius: 10px;
            overflow: hidden; /* Taşmaları engelle */
            display: flex; /* Canvas'ı ortalamak için */
            justify-content: center; /* Canvas'ı yatayda ortala */
            align-items: center; /* Canvas'ı dikeyde ortala */
        }
        .miniPlanetCanvas {
            width: 100% !important;
            height: 100% !important;
            display: block;
        }
    </style>
</head>
<body>

    <header id="anasayfa">
        <nav>
            <h1>Kozmik Keşif</h1>
            <ul>
                <li><a href="#apod">Günün Verisi</a></li>
               <li><a href="javascript:void(0)" onclick="openPlanetModal()">Gezegenler</a></li>
                <li><a href="planets_animation.php">Güneş Sistemi</a></li>
                <?php if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true): ?>
                    <li><a href="#">Hoş Geldin, <?php echo htmlspecialchars($_SESSION["username"]); ?></a></li>
                    <li><a href="logout.php" class="btn-primary">Çıkış Yap</a></li>
                <?php else: ?>
                    <li><a href="login.php" class="btn-primary">Giriş Yap</a></li> 
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <section id="hero">
        <div class="hero-content">
            <h2>Sınırları Olmayan Bir Evren</h2>
            <p>Yıldızların ve takımyıldızların büyülü dünyasına dalın.</p>
            <a href="planets_animation.php" class="cta-button">Keşfetmeye Başla</a>
        </div>
        <div class="star-background"></div>
    </section>

    <section id="apod" class="content-section">
        <h3>✨ Günün Astronomi Verisi (NASA)</h3>
        <div id="apod-data">
            <?php
                // NASA API Çağrısı
                $api_key = 'DEMO_KEY'; 
                $api_url = "https://api.nasa.gov/planetary/apod?api_key={$api_key}";

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $api_url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                curl_setopt($ch, CURLOPT_USERAGENT, 'KozmikKeşifBot');
                $response = curl_exec($ch);
                curl_close($ch);

                $data = json_decode($response, true); 

                if ($data && !isset($data['error'])) {
                    // Çeviri atlandı, direkt İngilizce başlık ve açıklama kullanılıyor
                    $title = $data['title']; 
                    $explanation = $data['explanation']; 
                    
                    echo "<h4>" . $title . "</h4>";
                    echo "<p>Tarih: " . $data['date'] . "</p>";
                    
                    if ($data['media_type'] == 'image') {
                        echo "<img src='" . $data['url'] . "' alt='" . $title . "' style='max-width: 100%; height: auto; margin-top: 15px; border-radius: 8px;'>";
                    } else if ($data['media_type'] == 'video') {
                        echo "<p style='margin-top: 15px;'>Bugünün verisi video formatında. İzlemek için: <a href='" . $data['url'] . "' target='_blank'>NASA APOD Videosu</a></p>";
                    }
                    
                    echo "<p style='margin-top: 20px; font-size: 0.9em;'>" . $explanation . "</p>";

                } else {
                    echo "<p>Üzgünüz, Günün Astronomi Verisi şu an yüklenemiyor. (API Hatası)</p>";
                }
            ?>
        </div>
    </section>

    <section id="kesfet" class="content-section">
        <h3>Güneş Sistemi Gezegenlerini Keşfet</h3>
        <div class="filter-controls">
            </div>
        
        <div class="constellation-list" style="display: flex; flex-wrap: wrap; gap: 30px; justify-content: center; margin-top: 30px;">
            <?php
            // Veri tabanı bağlantısını config.php'den çağır
           require_once "config.php";

            // Gezegenleri veritabanından çekme sorgusu
            // ÖNEMLİ: model_embed_code sütununu SELECT kısmına eklediğinizden emin olun.
            $sql = "SELECT id, name_tr, moons, discovery_date, discoverer, model_embed_code FROM gezegenler";
            $result = mysqli_query($link, $sql);

            if (mysqli_num_rows($result) > 0) {
                // Her gezegen için bir kart oluşturma döngüsü
                while($row = mysqli_fetch_assoc($result)) {
            ?>
                <article class="star-card planet-card" style="width: 300px; padding: 20px; background: #1a233a; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.5); text-align: center;">
                    
                    <div class="mini-planet-container">
                        <canvas class="miniPlanetCanvas" data-model="<?php echo htmlspecialchars($row['model_embed_code']); ?>"></canvas>
                    </div>

                    <h4 style="color: #a8d5e2; margin-bottom: 10px;"><?php echo htmlspecialchars($row['name_tr']); ?></h4>
                    <p style="font-size: 0.85em; text-align: left; color: #ccc;">
                        <strong>Uydu:</strong> <?php echo htmlspecialchars($row['moons']); ?><br>
                        <strong>Gözlem:</strong> <?php echo htmlspecialchars($row['discoverer']); ?>
                    </p>
                    <a href="planet.php?id=<?php echo htmlspecialchars($row['id']); ?>" class="cta-button" style="margin-top: 15px; display: inline-block; width: 100%;">Detaylı İncele</a>
                </article>
                <?php
                }
            } else {
                echo "<p style='text-align:center;'>Veri tabanında gezegen bilgisi bulunamadı.</p>";
            }

            mysqli_close($link); // Bağlantıyı kapat
            ?>
        </div>
    </section>

    <footer>
        <p>&copy; 2024 Kozmik Keşif Projesi. Tüm hakları saklıdır.</p>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script src="https://unpkg.com/three@0.128.0/examples/js/loaders/GLTFLoader.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.miniPlanetCanvas').forEach(canvas => {
                const modelPath = canvas.getAttribute('data-model');
                // Eğer modelPath boş veya geçersizse yükleme yapma
                if (!modelPath || modelPath.trim() === "") {
                    console.warn("Boş model yolu tespit edildi, yükleme atlandı.");
                    return;
                }

                // Sahne Kurulumu
                const scene = new THREE.Scene();
                const parent = canvas.parentElement;
                const camera = new THREE.PerspectiveCamera(45, parent.clientWidth / parent.clientHeight, 0.1, 1000);
                camera.position.z = 2.5;

                const renderer = new THREE.WebGLRenderer({ canvas: canvas, antialias: true, alpha: true });
                renderer.setSize(parent.clientWidth, parent.clientHeight);
                renderer.setPixelRatio(window.devicePixelRatio);

                // Işıklandırma
                const ambientLight = new THREE.AmbientLight(0xffffff, 1.2); // Genel ışık
                scene.add(ambientLight);
                const pointLight = new THREE.PointLight(0xffffff, 1); // Nokta ışık
                pointLight.position.set(5, 5, 5);
                scene.add(pointLight);

                // Model Yükleme
                const loader = new THREE.GLTFLoader();
                loader.load(modelPath, (gltf) => {
                    const model = gltf.scene;
                    
                    // Modeli kartın içine sığacak şekilde ölçeklendir
                    const box = new THREE.Box3().setFromObject(model);
                    const size = box.getSize(new THREE.Vector3());
                    const maxDim = Math.max(size.x, size.y, size.z);
                    const scale = 1.0 / maxDim; // Modeli 1 birim içine sığdır
                    model.scale.set(scale, scale, scale);
                    
                    // Modeli merkezle
                    const center = box.getCenter(new THREE.Vector3());
                    model.position.x -= center.x * scale;
                    model.position.y -= center.y * scale;
                    model.position.z -= center.z * scale;

                    scene.add(model);

                    // Animasyon (Dönme efekti)
                    function animate() {
                        requestAnimationFrame(animate);
                        if (model) { // Modelin yüklenip yüklenmediğini kontrol et
                            model.rotation.y += 0.005; // Y ekseninde dönme
                        }
                        renderer.render(scene, camera);
                    }
                    animate();
                }, undefined, (error) => {
                    console.error("3D model yüklenemedi: " + modelPath, error);
                    // Yükleme hatası durumunda canvas'ı gizleyebilir veya bir hata mesajı gösterebiliriz
                    canvas.style.display = 'none'; 
                    parent.innerHTML += '<p style="color:red; font-size:0.7em;">Model yüklenemedi.</p>';
                });

                // Pencere boyutu değiştiğinde renderer'ı güncelle
                window.addEventListener('resize', () => {
                    if (parent && canvas) {
                        camera.aspect = parent.clientWidth / parent.clientHeight;
                        camera.updateProjectionMatrix();
                        renderer.setSize(parent.clientWidth, parent.clientHeight);
                    }
                });
            });
        });
    </script>
<div id="planetModal" class="planet-modal" style="display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.9); overflow: auto;">
    <div class="modal-content" style="background-color: #0c0d1b; margin: 5% auto; padding: 30px; border: 1px solid #3785d5; width: 85%; max-width: 1100px; border-radius: 20px; box-shadow: 0 0 30px #3785d5; position: relative;">
        <span class="close-modal" onclick="closePlanetModal()" style="color: #fff; position: absolute; right: 20px; top: 10px; font-size: 40px; font-weight: bold; cursor: pointer;">&times;</span>
        <h2 style="text-align: center; color: #a8d5e2; margin-bottom: 20px;">Güneş Sistemi Gezegenlerini Keşfet</h2>
        
        <div style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center;">
            <?php
            // Bağlantıyı tazeleyerek "mysqli object is already closed" hatasını engelliyoruz
            include "config.php"; 
            $sql_modal = "SELECT * FROM gezegenler";
            $result_modal = mysqli_query($link, $sql_modal);
            while($row_m = mysqli_fetch_assoc($result_modal)):
            ?>
            <div style="width: 220px; background: #1a233a; padding: 15px; border-radius: 12px; border: 1px solid #3785d5; text-align:center;">
                <div style="height: 150px; background: #000; border-radius: 8px; margin-bottom: 10px; overflow: hidden;">
                    <canvas class="miniPlanetCanvas" data-model="<?php echo $row_m['model_embed_code']; ?>" style="width: 100%; height: 100%;"></canvas>
                </div>
                <h4 style="color: #fff; margin-bottom: 10px;"><?php echo $row_m['name_tr']; ?></h4>
                <a href="planet.php?id=<?php echo $row_m['id']; ?>" class="cta-button" style="font-size: 0.8em; width: 100%; padding: 8px; display: block; background: #3785d5; color: white; border-radius: 5px; text-decoration: none;">Detaylı İncele</a>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script src="https://unpkg.com/three@0.128.0/examples/js/loaders/GLTFLoader.js"></script>

<script>
// Pencereyi açan fonksiyon
function openPlanetModal() {
    document.getElementById('planetModal').style.display = "block";
    loadMiniPlanets();
}

// Pencereyi kapatan fonksiyon
function closePlanetModal() {
    document.getElementById('planetModal').style.display = "none";
}

// Modelleri yükleyen fonksiyon
function loadMiniPlanets() {
    document.querySelectorAll('.miniPlanetCanvas').forEach(canvas => {
        if (canvas.getAttribute('data-loaded')) return;
        const modelPath = canvas.getAttribute('data-model');
        if (!modelPath) return;

        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(45, 220/150, 0.1, 1000);
        camera.position.z = 2.5;

        const renderer = new THREE.WebGLRenderer({ canvas: canvas, antialias: true, alpha: true });
        renderer.setSize(220, 150);

        const light = new THREE.AmbientLight(0xffffff, 2);
        scene.add(light);

        const loader = new THREE.GLTFLoader();
        loader.load(modelPath, (gltf) => {
            const model = gltf.scene;
            const box = new THREE.Box3().setFromObject(model);
            const size = box.getSize(new THREE.Vector3());
            const maxDim = Math.max(size.x, size.y, size.z);
            const scale = 1.0 / maxDim;
            model.scale.set(scale, scale, scale);
            scene.add(model);
            canvas.setAttribute('data-loaded', 'true');

            function animate() {
                requestAnimationFrame(animate);
                model.rotation.y += 0.01;
                renderer.render(scene, camera);
            }
            animate();
        });
    });
}
</script>
    <script src="js/script.js"></script> 
</body>
</html>