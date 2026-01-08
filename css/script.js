// Yıldız animasyonu için temel ayarlar
const starContainer = document.querySelector('#hero'); // Yıldızların ekleneceği ana alan (Hero Section)
const numberOfStars = 150; // Oluşturulacak yıldız sayısı
const colors = ['#f0f8ff', '#a8d5e2', '#e6e6fa']; // Yıldızlar için renk paleti

// Tek bir yıldız oluşturan fonksiyon
function createStar() {
    const star = document.createElement('div');
    star.classList.add('star'); // CSS'te stil vereceğimiz class
    
    // Rastgele konum belirleme
    const size = Math.random() * 2 + 0.5; // 0.5px ile 2.5px arasında boyut
    star.style.width = `${size}px`;
    star.style.height = `${size}px`;
    
    star.style.top = `${Math.random() * 100}%`; // Dikey konum (rastgele)
    star.style.left = `${Math.random() * 100}%`; // Yatay konum (rastgele)
    
    // Rastgele renk seçimi
    const randomColor = colors[Math.floor(Math.random() * colors.length)];
    star.style.backgroundColor = randomColor;

    // Rastgele titreme süresi (CSS animasyonu için)
    star.style.animationDuration = `${Math.random() * 1.5 + 0.5}s`; // 0.5s ile 2.0s arası süre

    starContainer.appendChild(star);
}

// Belirlenen sayıda yıldız oluşturma döngüsü
for (let i = 0; i < numberOfStars; i++) {
    createStar();
}