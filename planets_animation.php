<?php
session_start();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İnteraktif Gezegenler | Kozmik Keşif</title>
    <style>
        /* SIFIRLAMA */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* ARKA PLAN */
        body {
            overflow: hidden;
            color: #fff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: radial-gradient(circle at 60% 15%, rgba(55, 133, 213, 0.3), transparent 65%),
                        radial-gradient(circle at 40% 85%, rgba(213, 0, 213, 0.3), transparent 65%),
                        radial-gradient(circle at 50% 50%, #01014a, #000);
        }

        /* YILDIZLAR */
        .Stars {
            position: absolute;
            top: 0;
            left: 0;
            width: 1px;
            height: 1px;
        }

        .Stars::before,
        .Stars::after {
            content: '';
            position: absolute;
            inset: 0;
        }

        .Stars::before {
            animation: lighting 3s linear reverse infinite;
        }

        .Stars::after {
            animation: lighting 3s linear infinite;
        }

        /* CONTAINER */
        .Container {
            position: relative;
            z-index: 10;
            display: flex;
            flex-direction: column;
            width: 90%;
            max-width: 500px;
            margin: 0 auto;
        }

        .Container button {
            width: 100%;
            margin-bottom: 1.25rem;
            padding: 0.75rem 1.5rem;
            border: 2px solid #3785d5;
            border-radius: 0.75rem;
            background: transparent;
            color: white;
            font-size: clamp(1.2rem, 5vw, 1.7rem);
            cursor: pointer;
            transition: 0.5s;
        }

        .Container button:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .Container_info {
            position: fixed;
            top: 2rem;
            left: 50%;
            transform: translateX(-50%);
            opacity: 0;
            color: white;
            pointer-events: none;
            font-size: 0.9rem;
        }

        /* GEZEGEN GÖRSEL */
        .Planet_visual {
            position: fixed;
            top: 50%;
            left: 50%;
            border-radius: 50%;
            transform: translate(-50%, -50%) scale(0);
            transition: 1s;
        }

        /* GEZEGEN BİLGİ */
        .Planet_infoContainer {
            position: fixed;
            top: 50%;
            width: calc(100% - 2rem);
            max-width: 24rem;
            left: 50%;
            transform: translateX(-50%);
            color: white;
            display: none;
        }

        .Planet_info {
            padding: 1rem;
            background: rgba(0, 0, 0, 0.8);
            border-radius: 8px;
            line-height: 1.6;
        }

        .Planet_infoContainer::before {
            content: '';
            position: absolute;
            top: -75px;
            right: 66%;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.7);
            opacity: 0;
            transition: 1s;
        }

        .Planet_infoContainer::after {
            content: '';
            position: absolute;
            top: -71px;
            right: calc(66% + 3px);
            width: 0px;
            height: 0px;
            border: 2px solid transparent;
            border-top-color: rgba(255, 255, 255, 0.5);
            border-left-color: rgba(255, 255, 255, 0.5);
            opacity: 0;
            transition: opacity 0.1s, width 0.5s, height 0.5s 0.5s;
        }

        /* TIKLANDIĞINDA */
        .Container button:focus + .Planet .Planet_visual {
            transform: translate(-50%, -50%) scale(1);
        }

        .Container button:focus + .Planet .Planet_infoContainer {
            display: block;
        }

        .Container button:focus + .Planet .Planet_infoContainer::before {
            opacity: 1;
        }

        .Container button:focus + .Planet .Planet_infoContainer::after {
            opacity: 1;
            width: 28%;
            height: 65px;
        }

        .Container:focus-within > .Container_info {
            opacity: 1;
            animation: pulse 1s linear infinite;
        }

        .Container:focus-within > button {
            opacity: 0;
            pointer-events: none;
        }

        /* GEZEGEN TASARIMLARI */
        .Planet__mercury .Planet_visual {
            width: 3rem;
            height: 3rem;
            background: radial-gradient(circle at 55% 25%, #787569 7%, transparent 8%),
                        radial-gradient(circle at 70% 45%, #787569 5%, transparent 6%),
                        radial-gradient(circle at 45% 45%, #959286 59%, #59574f 60%);
        }

        .Planet__venus .Planet_visual {
            width: 5rem;
            height: 5rem;
            background: radial-gradient(circle at 40% 30%, #e9be7d 29%, transparent 30%),
                        radial-gradient(circle at 40% 35%, #e9d27d 44%, transparent 45%),
                        radial-gradient(circle at 45% 45%, #e9be7d 59%, #a38352 60%);
        }

        .Planet__earth .Planet_visual {
            width: 5rem;
            height: 5rem;
            background: radial-gradient(circle at 45% 45%, transparent 59%, rgba(0,0,0,0.5) 60%),
                        radial-gradient(circle at 30% 60%, #ccc 19%, transparent 20%),
                        radial-gradient(circle at 45% 55%, #ccc 14%, transparent 15%),
                        radial-gradient(circle at 20% 65%, #ccc 14%, transparent 15%),
                        radial-gradient(circle at 5% 35%, #5a9323 19%, transparent 20%),
                        radial-gradient(circle at 90% 20%, #ccc 14%, transparent 15%),
                        radial-gradient(circle at 75% 25%, #ccc 9%, transparent 10%),
                        radial-gradient(circle at 90% 55%, #5a9323 19%, #638dc3 20%);
        }

        .Planet__mars .Planet_visual {
            width: 3rem;
            height: 3rem;
            background: radial-gradient(circle at 45% 45%, transparent 59%, rgba(0,0,0,0.5) 60%),
                        radial-gradient(circle at 60% 50%, #b88262 5%, transparent 6%),
                        radial-gradient(circle at 25% 25%, #b88262 6%, transparent 7%),
                        radial-gradient(circle at 45% 65%, #b88262 9%, #9e583b 10%);
        }

        .Planet__jupiter .Planet_visual {
            width: 18rem;
            height: 18rem;
            background: radial-gradient(circle at 45% 45%, transparent 59%, rgba(0,0,0,0.5) 60%),
                        radial-gradient(ellipse at 75% 57%, #9c564c 4%, #b97457 5%, #b97457 6%, #e8e8e8 7%, transparent 10%),
                        linear-gradient(to bottom, #83756b 5%, #5d5650, #83756b 24%, #a9a288 25%, #bfc5bb, #a9a288 28%, #68564a 30%, #b0c9dd 31%, #d9ebf8, #b0c9dd 35%, #b89577 36%, #a66956, #b89577 39%, #c2d1ee 40%, #c2d1ee 42%, #939b9e, #c2d1ee 46%, #c2d1ee 50%, #bf9b7b 51%, #ffe3d8, #715c44, #bf9b7b 58%, #eaeae8 59%, #cedef5, #eaeae8 64%, #5d5650 65%, #5d5650 68%, #544a41 70%, #5d5650 72%, #82746b 73%, #5d5650 74%, #5d5650 80%, #5c4a43 85%, #473a31 100%);
        }

        .Planet__saturn .Planet_visual {
            width: 15rem;
            height: 15rem;
            transform: translate(-50%, -50%) rotate(35deg) scale(0);
        }

        .Container button:focus + .Planet__saturn .Planet_visual {
            transform: translate(-50%, -50%) rotate(35deg) scale(1);
        }

        .Planet__saturn .Planet_visual > div {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: radial-gradient(circle at 45% 45%, transparent 59%, rgba(0,0,0,0.5) 60%),
                        linear-gradient(to bottom, #a59571, #b8a27d 3%, #a2876a 5%, #b8a27d 6%, #a2876a 7%, #b8a27d 15%, #a2876a 16%, #b8a27d 17%, #a2876a 18%, #a2876a 20%, #bf9a7d 21%, #cbad95, #bf9a7d 34%, #a98a6e 35%, #a98a6e 36%, #bf9a7d 37%, #bf9a7d 40%, #fbcca0 41%, #fbcca0 42%, #d5b086 43%, #e9c092 53%, #e4caaf 54%, #e9c092 55%, #d5b086 59%, #9c8964 66%, #927465 70%, #b6977a 71%, #b6977a 72%, #927465 73%, #927465 80%, #cba580 81%, #cba580 84%, #b39072 85%);
        }

        .Planet__saturn .Planet_visual::before,
        .Planet__saturn .Planet_visual::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 250%;
            height: 25%;
            transform: translateX(-50%);
            background: radial-gradient(ellipse at top, transparent 40%, #605448 41%, rgba(96, 84, 72, 0.8) 43%, transparent 44%, rgba(96, 84, 72, 0.5) 45%, rgba(96, 84, 72, 0.5) 47%, #605448 48%, #605448 49%, transparent 50%, #605448, transparent 53%, transparent 54%, #d5af8a 55%, #d5af8a 56%, #7c634f 57%, #7c634f 58%, #9c7d63 59%, #9c7d63 60%, #caa47f 61%, transparent 64%, #aa9384 65%, transparent 71%, transparent);
        }

        .Planet__saturn .Planet_visual::before {
            z-index: -1;
            transform: translate(-50%, -99.5%) rotate(180deg);
        }

        .Planet__uranus .Planet_visual {
            width: 7rem;
            height: 7rem;
            background: radial-gradient(circle at 45% 45%, transparent 59%, rgba(0,0,0,0.5) 60%),
                        radial-gradient(ellipse 25% 30% at 58% 40%, rgba(255, 255, 255, 0.3), rgba(255, 255, 255, 0.3), 90%, transparent 91%),
                        radial-gradient(ellipse 40% 45% at 65% 45%, rgba(255, 255, 255, 0.3), rgba(255, 255, 255, 0.3), 90%, transparent 91%),
                        radial-gradient(ellipse 10% 20% at 10% 50%, rgba(255, 255, 255, 0.3), rgba(255, 255, 255, 0.3), 90%, transparent 91%),
                        radial-gradient(ellipse 18% 35% at 18% 50%, rgba(255, 255, 255, 0.3), rgba(255, 255, 255, 0.3), 90%, transparent 91%),
                        radial-gradient(ellipse 100% 300% at 0% 50%, #80adaa 40%, #6794a9 41%, #719792 54%, #a1d1ce 55%, #a1d1ce 60%, #6895aa 61%, #6895aa 70%, #56828d);
        }

        .Planet__neptune .Planet_visual {
            width: 7rem;
            height: 7rem;
            background: radial-gradient(circle at 45% 45%, transparent 59%, rgba(0,0,0,0.5) 60%),
                        radial-gradient(ellipse 20% 30% at 28% 60%, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.1), 90%, transparent 91%),
                        radial-gradient(ellipse 35% 40% at 35% 55%, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.1), 90%, transparent 91%),
                        radial-gradient(ellipse 200% 100% at 60% 100%, #356581 10%, #3a6c8f 11%, #3a6c8f 25%, #4174a9 26%, #4174a9 80%, #4a88bb 81%, #4a88bb 88%, #5097c9 89%, #5097c9 91%, #32597d 92%);
        }

        /* ANİMASYONLAR */
        @keyframes lighting {
            0%, 100% { opacity: 1; }
            20% { opacity: 0.6; }
            30% { opacity: 0.9; }
            50% { opacity: 0.7; }
            70% { opacity: 1; }
            90% { opacity: 0.5; }
        }

        @keyframes pulse {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 1; }
        }

        /* GERİ DÖN BUTONU */
        .back-button {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            padding: 10px 20px;
            background: rgba(55, 133, 213, 0.3);
            border: 2px solid #3785d5;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            transition: 0.3s;
            z-index: 1000;
        }

        .back-button:hover {
            background: rgba(55, 133, 213, 0.6);
        }
    </style>
    
</head>
<body>
    
    <!-- YILDIZLAR -->
    <div class="Stars" id="stars"></div>
    
    <!-- ANA KONTEYNER -->
    <main class="Container" style="min-height: 100vh; display: flex; justify-content: center; align-items: center;">
        <div>
            <span class="Container_info">- Geri dönmek için herhangi bir yere tıklayın -</span>
            
            <!-- MERKÜR -->
            <button>Merkür</button>
            <div class="Planet Planet__mercury">
                <div class="Planet_visual"></div>
                <div class="Planet_infoContainer" style="transform: translateX(-50%) translateY(6rem);">
                    <div class="Planet_info">Merkür, Güneş'e en yakın ve Güneş Sistemi'ndeki en küçük gezegendir.</div>
                </div>
            </div>
            
            <!-- VENÜS -->
            <button>Venüs</button>
            <div class="Planet Planet__venus">
                <div class="Planet_visual"></div>
                <div class="Planet_infoContainer" style="transform: translateX(-50%) translateY(6rem);">
                    <div class="Planet_info">Venüs, Güneş'ten ikinci gezegendir ve Dünya'ya boyut olarak en yakın gezegendir.</div>
                </div>
            </div>
            
            <!-- DÜNYA -->
            <button>Dünya</button>
            <div class="Planet Planet__earth">
                <div class="Planet_visual"></div>
                <div class="Planet_infoContainer" style="transform: translateX(-50%) translateY(6rem);">
                    <div class="Planet_info">Dünya, Güneş'ten üçüncü gezegen ve evrende bilinen tek yaşanabilir gezegendir.</div>
                </div>
            </div>
            
            <!-- MARS -->
            <button>Mars</button>
            <div class="Planet Planet__mars">
                <div class="Planet_visual"></div>
                <div class="Planet_infoContainer" style="transform: translateX(-50%) translateY(6rem);">
                    <div class="Planet_info">Mars, Güneş'ten dördüncü gezegendir. Kırmızı rengi nedeniyle "Kızıl Gezegen" olarak bilinir.</div>
                </div>
            </div>
            
            <!-- JÜPİTER -->
            <button>Jüpiter</button>
            <div class="Planet Planet__jupiter">
                <div class="Planet_visual"></div>
                <div class="Planet_infoContainer" style="transform: translateX(-50%) translateY(12rem);">
                    <div class="Planet_info">Jüpiter, Güneş Sistemi'ndeki en büyük gezegendir. Tarih öncesi dönemlerden beri gözlemlenmiştir.</div>
                </div>
            </div>
            
            <!-- SATÜRN -->
            <button>Satürn</button>
            <div class="Planet Planet__saturn">
                <div class="Planet_visual"><div></div></div>
                <div class="Planet_infoContainer" style="transform: translateX(-50%) translateY(12rem);">
                    <div class="Planet_info">Satürn, Güneş'ten altıncı gezegendir ve muhteşem halkalarıyla ünlüdür.</div>
                </div>
            </div>
            
            <!-- URANÜS -->
            <button>Uranüs</button>
            <div class="Planet Planet__uranus">
                <div class="Planet_visual"></div>
                <div class="Planet_infoContainer" style="transform: translateX(-50%) translateY(6rem);">
                    <div class="Planet_info">Uranüs, Güneş'ten yedinci gezegendir ve siyan renkli bir buz devidir.</div>
                </div>
            </div>
            
            <!-- NEPTÜN -->
            <button>Neptün</button>
            <div class="Planet Planet__neptune">
                <div class="Planet_visual"></div>
                <div class="Planet_infoContainer" style="transform: translateX(-50%) translateY(6rem);">
                    <div class="Planet_info">Neptün, Güneş'ten sekizinci ve en uzak gezegendir.</div>
                </div>
            </div>
        </div>
    </main>
    
    <!-- GERİ DÖN BUTONU -->
    <a href="index.php" class="back-button">← Ana Sayfaya Dön</a>

    <script>
        // Yıldızları oluştur
        const starContainer = document.getElementById('stars');
        function createRandomStars(count) {
            let shadows = [];
            for(let i = 0; i < count; i++) {
                let x = Math.random() * 100;
                let y = Math.random() * 100;
                shadows.push(`${x}vw ${y}vh #fff`);
            }
            return shadows.join(', ');
        }
        starContainer.style.boxShadow = createRandomStars(300);
        
        // Herhangi bir yere tıklandığında butonları tekrar göster
        document.addEventListener('click', function(e) {
            if(!e.target.closest('button') && !e.target.closest('.back-button')) {
                document.querySelectorAll('.Container button').forEach(btn => {
                    btn.blur();
                });
            }
        });
    </script>
</body>
</html>