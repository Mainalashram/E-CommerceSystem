<?php
/**
 * ATAKET WOOD - User Orders Page
 * Displays the history of purchases for the logged-in user.
 */

include_once 'functions.php';

// Redirect to login if the user is not authenticated
$user_id = $_SESSION['user_id'] ?? null;
if(!$user_id){
   header('location:login.php');
   exit();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Siparişlerim | Ataket Wood</title>
   
   <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>
<body style="background-color: var(--light-beige);">

<?php include 'header.php'; ?>

<div class="content-wrapper">

<div class="container mt-5 pt-4 pb-5">
   <div class="d-flex align-items-center mb-4">
      <div class="icon-box mr-3" style="background: var(--primary-wood); color: white; padding: 10px 15px; border-radius: 12px;">
         <i class="fas fa-box-open fa-lg"></i>
      </div>
      <h2 class="font-weight-bold mb-0" style="color: var(--primary-wood); font-family: 'Playfair Display', serif;">Siparişlerim</h2>
   </div>

   <div class="card shadow-sm border-0" style="border-radius: 15px; overflow: hidden;">
      <div class="table-responsive">
         <table class="table table-hover mb-0">
            <thead style="background-color: #f8f9fa;">
               <tr>
                  <th class="border-0 px-4 py-3 text-muted small uppercase">Tarih</th>
                  <th class="border-0 px-4 py-3 text-muted small uppercase">Sipariş Detayı</th>
                  <th class="border-0 px-4 py-3 text-muted small uppercase text-center">Toplam Tutar</th>
                  <th class="border-0 px-4 py-3 text-muted small uppercase text-center">Durum</th>
               </tr>
            </thead>
            <tbody>
               <?php
                  // Fetch orders for the logged-in user
                  $select_orders = db_query($conn, "SELECT * FROM `orders` WHERE user_id = ? ORDER BY id DESC", [$user_id]);
                  
                  if(mysqli_num_rows($select_orders) > 0){
                     while($fetch_order = mysqli_fetch_assoc($select_orders)){
                        
                        // SAFE CHECK: Avoid "Undefined Array Key" warnings
                        $order_status = $fetch_order['payment_status'] ?? $fetch_order['status'] ?? 'pending';
                        $order_date   = $fetch_order['placed_on'] ?? $fetch_order['date'] ?? 'N/A';
                        $order_total  = $fetch_order['total_price'] ?? $fetch_order['price'] ?? 0;
                        $order_method = $fetch_order['method'] ?? 'N/A';
                        $products     = $fetch_order['total_products'] ?? '';

                        // Visual logic for status badges
                        $status_class = ($order_status == 'completed' || $order_status == 'paid') ? 'badge-success' : 'badge-warning';
                        $status_text  = ($order_status == 'completed' || $order_status == 'paid') ? 'Tamamlandı' : 'Beklemede';
               ?>
               <tr>
                  <td class="px-4 py-4 align-middle text-muted small">
                     <?php echo $order_date; ?>
                  </td>

                  <td class="px-4 py-4 align-middle">
                     <span class="font-weight-bold text-dark"><?php echo htmlspecialchars($order_method); ?></span>
                     <div class="small text-muted font-weight-normal mt-1" style="max-width: 300px;">
                        <?php echo htmlspecialchars($products); ?>
                     </div>
                  </td>

                  <td class="px-4 py-4 align-middle text-center font-weight-bold text-dark">
                     ₺<?php echo number_format((float)$order_total, 2); ?>
                  </td>

                  <td class="px-4 py-4 align-middle text-center">
                     <span class="badge badge-pill <?php echo $status_class; ?> px-3 py-2" style="font-size: 11px; min-width: 90px;">
                        <?php echo $status_text; ?>
                     </span>
                  </td>
               </tr>
               <?php
                     }
                  } else {
                     // Empty State
                     echo '<tr><td colspan="4" class="text-center py-5 text-muted italic">Henüz bir siparişiniz bulunmamaktadır.</td></tr>';
                  }
               ?>
            </tbody>
         </table>
      </div>
   </div>

   <div class="mt-4 text-center">
      <a href="index.php" class="btn btn-outline-dark rounded-pill px-4 shadow-sm font-weight-bold transition">
         <i class="fas fa-shopping-cart mr-2"></i> Alışverişe Devam Et
      </a>
   </div>
</div>
</div>
<?php include 'footer.php'; ?>

</body>
</html>