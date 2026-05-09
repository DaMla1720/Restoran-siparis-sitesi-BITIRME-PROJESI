<?php
session_start();

include(__DIR__ . "/../config/db.php");


if (!isset($_SESSION['user_id'])) {
    header("Location: mlogin.php");
    exit();
}


$kategoriler = ['Hamburgerler', 'İçecekler', 'Tatlılar'];
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GLAZ Restoran - Menü</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="navbar">
    <h3>GLAZ Restoran Menü</h3>
    <div>
        <span style="font-size: 14px; background: rgba(255,255,255,0.2); padding: 5px 12px; border-radius: 20px; margin-right: 10px;">
            <i class="fas fa-user"></i> Hoşgeldin, <?php echo $_SESSION['user_name']; ?>
        </span>
        <a href="cart.php"><i class="fas fa-shopping-cart"></i> Sepetim</a>
        <a href="morders.php">Siparişlerim</a>
        <a href="logout.php">Çıkış</a>
    </div>
</div>

<div class="dashboard">
    <div class="card" style="margin-bottom: 20px; border-radius: 30px; padding: 10px 20px;">
    <div style="position: relative; display: flex; align-items: center;">
        <i class="fas fa-search" style="position: absolute; left: 15px; color: #999;"></i>
        <input type="text" id="menuAra" placeholder="Canın ne çekiyor? (Hamburger, İçecek...)" 
               style="width: 100%; padding: 12px 12px 12px 45px; border-radius: 25px; border: 1px solid #ddd; outline: none; font-size: 15px;"
               onkeyup="menuFiltrele()">
    </div>
</div>

<script>
function menuFiltrele() {
    let input = document.getElementById('menuAra').value.toLowerCase();
    // Sayfadaki tüm ürün kartlarını bul (card sınıfına sahip divler)
    let cards = document.querySelectorAll('.dashboard > .card, .dashboard > div > .card');
    
    cards.forEach(card => {
        // Arama kutusunun kendisini ve başlıkları filtreleme dışı tut
        if (card.contains(document.getElementById('menuAra')) || card.querySelector('h2')) return;
        
        let text = card.innerText.toLowerCase();
        card.style.display = text.includes(input) ? "" : "none";
    });
}
</script>
    
    <?php if (isset($_GET['durum']) && $_GET['durum'] == 'eklendi'): ?>
        <div id="basari-mesaji" style="background: #28a745; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-weight: bold; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <i class="fas fa-check-circle"></i> Ürün sepetinize başarıyla eklendi! 
            <a href="cart.php" style="color: white; text-decoration: underline; margin-left: 10px;">Sepete Git</a>
        </div>
        
        <script>
            setTimeout(function() {
                var element = document.getElementById("basari-mesaji");
                if (element) {
                    element.style.opacity = '0';
                    element.style.transition = 'opacity 0.5s ease';
                    setTimeout(function() { element.style.display = 'none'; }, 500);
                }
            }, 3000);
        </script>
    <?php endif; ?>

    <div class="card" style="text-align: center; margin-bottom: 30px;">
        <h2 style="color: #ed6313;">Lezzet Dolu Menümüz</h2>
        <p style="color: #666;">Kategorilere ayrılmış taze lezzetlerimizi keşfedin.</p>
    </div>

    <?php foreach ($kategoriler as $kat): 
        // Her kategori için veritabanından ürünleri filtreleyerek çek
        $urunler = $conn->query("SELECT * FROM urunler WHERE kategori = '$kat'");
        
        if ($urunler && $urunler->num_rows > 0): ?>
            
            <h2 style="color: #333; margin: 40px 0 20px 10px; border-left: 5px solid #ed6313; padding-left: 15px; text-transform: uppercase; letter-spacing: 1px;">
                <?php echo $kat; ?>
            </h2>

            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 25px; padding: 0 10px; margin-bottom: 40px;">
                <?php while($row = $urunler->fetch_assoc()): ?>
                    <div class="card" style="margin: 0; display: flex; flex-direction: column; justify-content: space-between; border-radius: 15px;">
                        <div>
                            <h3 style="color: #333; margin-bottom: 10px;"><?php echo $row['ad']; ?></h3>
                            <p style="font-size: 14px; color: #777; line-height: 1.5;">
                                <?php echo $row['icerik']; ?>
                            </p>
                        </div>
                        
                        <div style="margin-top: 20px; padding-top: 15px; border-top: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-weight: bold; font-size: 20px; color: #ed6313;">
                                <?php echo $row['fiyat']; ?> TL
                            </span>
                            
                            <form action="add_to_cart.php" method="POST" style="margin: 0;">
                                <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                                <button type="submit" style="background: #28a745; width: auto; padding: 10px 20px; border-radius: 8px; cursor: pointer; border: none; color: white; font-weight: bold;">
                                    <i class="fas fa-cart-plus"></i> Ekle
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

        <?php endif; ?>
    <?php endforeach; ?>

    <?php 
    $check = $conn->query("SELECT id FROM urunler LIMIT 1");
    if ($check->num_rows == 0): ?>
        <div class="card" style="grid-column: 1 / -1; text-align: center; padding: 50px;">
            <i class="fas fa-utensils" style="font-size: 40px; color: #ccc; margin-bottom: 15px;"></i>
            <p style="color: #999;">Henüz menüde aktif bir ürün bulunmuyor.</p>
        </div>
    <?php endif; ?>

</div>


</body>
</html>