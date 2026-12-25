<?php
/**
 * ATAKET WOOD - Shopping Cart Management
 * Clean, Responsive and Secure Cart System
 */

include_once 'functions.php';

// Authentication Check
$user_id = $_SESSION['user_id'] ?? null;

if(!$user_id){
   header('location:login.php');
   exit();
}

/**
 * UPDATE CART QUANTITY
 */
if(isset($_POST['update_cart'])){
   db_query($conn, "UPDATE `cart` SET quantity = ? WHERE id = ? AND user_id = ?", [quantity('cart_quantity'), field('cart_id'), $user_id]);
   $message[] = 'Sepet güncellendi!';
}

/**
 * REMOVE SINGLE ITEM
 */
if(isset($_POST['remove'])){
   db_query($conn, "DELETE FROM `cart` WHERE id = ? AND user_id = ?", [field('remove'), $user_id]);
   header('location:sepet.php');
   exit();
}

/**
 * CLEAR ALL ITEMS
 */
if(isset($_POST['delete_all'])){
   db_query($conn, "DELETE FROM `cart` WHERE user_id = ?", [$user_id]);
   header('location:sepet.php');
   exit();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sepetim | Ataket Wood</title>
    
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css"> 
</head>
<body>

<?php include 'header.php'; ?>

<div class="content-wrapper">

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="font-weight-bold" style="color: var(--primary-wood); font-family: 'Playfair Display', serif;">Alışveriş Sepeti</h1>
        <p class="text-muted">Seçtiğiniz el yapımı ürünler burada listelenir.</p>
    </div>

    <?php
    if(isset($message)){
       foreach($message as $msg){
          echo '<div class="alert alert-custom text-center mb-4 py-3" onclick="this.remove();" style="cursor:pointer;">'.$msg.' <i class="fas fa-times ml-2"></i></div>';
       }
    }
    ?>

    <div class="shopping-cart">
        <div class="table-responsive shadow-sm rounded-lg">
            <table class="table text-center bg-white mb-0">
                <thead style="background: var(--primary-wood); color: white;">
                    <tr>
                        <th>Ürün</th>
                        <th>Ad</th>
                        <th>Fiyat</th>
                        <th>Miktar</th>
                        <th>Toplam</th>
                        <th>Eylem</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $cart_query = db_query($conn, "SELECT * FROM `cart` WHERE user_id = ?", [$user_id]);
                    $grand_total = 0;
                    
                    if(mysqli_num_rows($cart_query) > 0){
                       while($fetch_cart = mysqli_fetch_assoc($cart_query)){
                          $sub_total = ($fetch_cart['price'] * $fetch_cart['quantity']);
                          $grand_total += $sub_total;
                ?>
                    <tr>
                        <td data-label="Resim">
                            <img src="images/<?php echo htmlspecialchars($fetch_cart['image']); ?>" class="rounded" height="70" style="object-fit: cover;">
                        </td>
                        <td data-label="Ürün Adı" class="font-weight-bold"><?php echo htmlspecialchars($fetch_cart['name']); ?></td>
                        <td data-label="Fiyat">₺<?php echo number_format($fetch_cart['price'], 2); ?></td>
                        <td data-label="Miktar">
                            <form action="" method="post" class="d-flex justify-content-center">
                                <?php echo token_field(); ?>
                                <input type="hidden" name="cart_id" value="<?php echo $fetch_cart['id']; ?>">
                                <input type="number" min="1" max="999" name="cart_quantity" value="<?php echo $fetch_cart['quantity']; ?>" class="qty-input mb-0 mr-2">
                                <button type="submit" name="update_cart" class="btn btn-sm btn-outline-info rounded-pill">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </form>
                        </td>
                        <td data-label="Toplam" class="font-weight-bold text-dark">₺<?php echo number_format($sub_total, 2); ?></td>
                        <td data-label="Eylem">
                            <form action="" method="post" onsubmit="return confirm('Bu ürünü silmek istiyor musunuz?');">
                                <?php echo token_field(); ?>
                                <button type="submit" name="remove" value="<?php echo $fetch_cart['id']; ?>" class="btn btn-link text-danger p-0" title="Sil">
                                    <i class="fas fa-trash-alt h5"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php
                       }
                    } else {
                       echo '<tr><td colspan="6" class="py-5 text-muted lead">Sepetinizde ürün bulunmamaktadır.</td></tr>';
                    }
                ?>
                </tbody>
            </table>
        </div>

        <?php if($grand_total > 0): ?>
        <div class="row mt-4 align-items-center">
            <div class="col-md-6 mb-3 mb-md-0">
                <form action="" method="post" onsubmit="return confirm('Tüm sepeti boşaltmak istiyor musunuz?');">
                    <?php echo token_field(); ?>
                    <button type="submit" name="delete_all" class="btn btn-link text-danger font-weight-bold p-0" style="font-size: 80%;">
                        <i class="fas fa-shopping-basket mr-1"></i> Sepeti Tamamen Boşalt
                    </button>
                </form>
            </div>
            <div class="col-md-6 text-md-right">
                <div class="bg-white p-3 rounded shadow-sm border">
                    <span class="text-muted mr-3">Genel Toplam:</span>
                    <span class="h3 font-weight-bold" style="color: var(--primary-wood);">₺<?php echo number_format($grand_total, 2); ?></span>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-md-6 mb-3">
                <a href="index.php" class="btn btn-outline-secondary btn-block py-3 rounded-pill shadow-sm">
                    <i class="fas fa-arrow-left mr-2"></i> Alışverişe Devam Et
                </a>
            </div>
            <div class="col-md-6">
                <a href="odeme.php" class="add-btn btn-block py-3 h5 rounded-pill shadow text-center text-decoration-none d-block">
                    <i class="fas fa-credit-card mr-2"></i> Ödeme Adımına Geç
                </a>
            </div>
        </div>
        <?php else: ?>
            <div class="text-center mt-5">
                <a href="index.php" class="add-btn px-5 py-3 text-decoration-none rounded-pill">Mağazaya Git</a>
            </div>
        <?php endif; ?>
    </div>
</div>
</div>
<?php include 'footer.php'; ?>

</body>
</html>