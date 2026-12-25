<?php
/**
 * ATAKET WOOD - Checkout Page
 * Turns the cart into an order.
 */

include_once 'functions.php';

$user_id = $_SESSION['user_id'] ?? null;

if(!$user_id){
    header('location:login.php');
    exit();
}

// Retrieve account holder (current user) data
$user_query = db_query($conn, "SELECT name FROM `user_form` WHERE id = ?", [$user_id]);
$fetch_user = mysqli_fetch_assoc($user_query);

$cart_total = 0;
$all_products = [];
$select_cart = db_query($conn, "SELECT * FROM `cart` WHERE user_id = ?", [$user_id]);
while($fetch_cart = mysqli_fetch_assoc($select_cart)){
   $all_products[] = $fetch_cart['name'].' ('.$fetch_cart['quantity'].')';
   $cart_total += ($fetch_cart['price'] * $fetch_cart['quantity']);
}
$total_products = implode(', ', $all_products);

$show_success = false;

if(isset($_POST['place_order']) && $cart_total > 0){
   $receiver_name = trim(field('receiver_name'));
   $number = trim(field('number'));
   $method = field('method');
   $address = trim(field('address'));

   if($receiver_name === '' || $number === '' || $address === '' || !in_array($method, ['Kapıda Ödeme', 'Banka Havalesi'], true)){
      $message[] = 'Lütfen tüm teslimat bilgilerini doldurun!';
   } else {
      // The order and the empty cart are saved together, or neither of them
      mysqli_begin_transaction($conn);
      db_query($conn, "INSERT INTO `orders`(user_id, name, number, method, address, total_products, total_price) VALUES(?, ?, ?, ?, ?, ?, ?)",
         [$user_id, $receiver_name, $number, $method, $address, $total_products, $cart_total]);
      db_query($conn, "DELETE FROM `cart` WHERE user_id = ?", [$user_id]);
      mysqli_commit($conn);
      $show_success = true;
   }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Güvenli Ödeme | Ataket Wood</title>
   <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>
<body style="background-color: var(--light-beige);">

<?php include 'header.php'; ?>

<div class="content-wrapper">

<?php if($show_success): ?>
   <div class="success-overlay">
      <div class="success-card shadow-lg p-5">
         <div class="mb-4"><i class="fas fa-check-circle" style="font-size: 70px; color: #2ecc71;"></i></div>
         
         <h3 class="font-weight-bold mb-4" style="color: var(--primary-wood);">Sayın <?php echo htmlspecialchars($fetch_user['name']); ?></h3>
         
         <div style="line-height: 1.8; color: #555; font-size: 17px;">
            <p>
               <strong><?php echo htmlspecialchars($receiver_name); ?></strong> adına oluşturduğunuz siparişiniz tarafımıza ulaşmıştır ve en kısa sürede teslim edilecektir.
            </p>
            <p class="font-weight-bold mt-3" style="color: var(--accent-gold);">Bizi tercih ettiğiniz için teşekkür ederiz.</p>
         </div>

         <div class="alert alert-light mt-4 py-3 border">
            <p class="small text-muted mb-1 text-uppercase">Herhangi bir şikayet veya öneri için</p>
            <span class="h5 font-weight-bold text-dark">📞 0539 232 66 30</span>
         </div>

         <a href="index.php" class="add-btn btn-block py-3 text-decoration-none mt-4 shadow-sm">Ana Sayfaya Dön</a>
      </div>
   </div>
<?php endif; ?>

<div class="container py-5">
   <div class="checkout-container mx-auto" style="max-width: 850px;">
      <div class="text-center mb-5">
         <h1 class="font-weight-bold" style="color: var(--primary-wood); font-family: 'Playfair Display', serif;">Güvenli Ödeme</h1>
      </div>

      <div class="checkout-form p-4 p-md-5 bg-white shadow-sm rounded-lg border-top" style="border-top: 5px solid var(--primary-wood) !important;">
         <?php
         if(isset($message)){
            foreach($message as $msg){
               echo '<div class="alert alert-danger py-2 small text-center">'.$msg.'</div>';
            }
         }
         ?>
         <form action="" method="post">
            <?php echo token_field(); ?>
            <h5 class="font-weight-bold mb-4" style="color: var(--accent-gold); border-bottom: 1px solid #eee; padding-bottom: 15px;">
               <i class="fas fa-truck mr-2"></i> Teslimat Bilgileri
            </h5>
            
            <div class="row mb-4">
               <div class="col-md-6 mb-3">
                  <div class="p-3 rounded border shadow-sm bg-light">
                     <label class="small text-muted d-block mb-1 font-weight-bold">ALICI ADI (Alıcının adı)</label>
                     <input type="text" name="receiver_name" maxlength="100" value="<?php echo htmlspecialchars($fetch_user['name']); ?>" class="form-control border-0 bg-transparent p-0 shadow-none font-weight-bold" required>
                     <small class="text-muted" style="font-size: 10px;">* Başka birine gönderiyorsanız ismi değiştirebilirsiniz.</small>
                  </div>
               </div>

               <div class="col-md-6 mb-3">
                  <div class="p-3 rounded border shadow-sm bg-light">
                     <label class="small text-muted d-block mb-1 font-weight-bold">İLETİŞİM NUMARASI</label>
                     <input type="text" name="number" maxlength="12" placeholder="05xx xxx xx xx" class="form-control border-0 bg-transparent p-0 shadow-none font-weight-bold" required>
                  </div>
               </div>
            </div>

            <div class="mb-4">
               <label class="small font-weight-bold text-muted text-uppercase">Teslimat Adresi</label>
               <textarea name="address" maxlength="500" class="form-control mt-2 shadow-none" rows="3" placeholder="Mahalle, Sokak, Daire..." required style="border-radius:10px; border: 1px solid #ddd;"></textarea>
            </div>
            
            <div class="row align-items-center bg-light p-4 rounded-lg shadow-sm">
               <div class="col-md-7 mb-3 mb-md-0">
                  <label class="small font-weight-bold text-muted">ÖDEME YÖNTEMİ</label>
                  <select name="method" class="form-control mt-1 border-0 shadow-sm" style="border-radius:8px;">
                     <option value="Kapıda Ödeme">🏠 Kapıda Ödeme</option>
                     <option value="Banka Havalesi">🏦 Banka Havalesi / EFT</option>
                  </select>
               </div>
               <div class="col-md-5 text-md-right text-center">
                  <span class="text-muted small d-block font-weight-bold">TOPLAM TUTAR:</span>
                  <span class="h2 font-weight-bold" style="color: var(--primary-wood);">₺<?php echo number_format($cart_total, 2); ?></span>
               </div>
            </div>

            <div class="mt-5">
               <button type="submit" name="place_order" class="add-btn btn-block py-3 h5 mb-3 shadow" <?php echo ($cart_total > 0)?'':'disabled'; ?>>
                  <i class="fas fa-lock mr-2"></i> Siparişi Tamamla
               </button>
            </div>
         </form>
      </div>
   </div>
</div>
</div>
<?php include 'footer.php'; ?>

</body>
</html>