<?php
/**
 * ATAKET WOOD - Storefront Index Page
 * Main landing page to browse and add products to cart.
 */

include 'config.php';
session_start();

// Authentication recovery from persistent cookie
if(!isset($_SESSION['user_id']) && isset($_COOKIE['user_id'])){
    $_SESSION['user_id'] = $_COOKIE['user_id'];
}

$user_id = $_SESSION['user_id'] ?? null;

/**
 * ADD TO CART LOGIC
 */
if(isset($_POST['add_to_cart'])){
   // Guard: Redirect guests to login before adding to cart
   if(!$user_id){
      $p_name = urlencode($_POST['product_name']);
      header("location:login.php?add_item=$p_name");
      exit();
   }

   $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
   $product_price = $_POST['product_price'];
   $product_image = $_POST['product_image'];
   $product_quantity = $_POST['product_quantity'];

   // Check duplicate items in cart
   $select_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$product_name' AND user_id = '$user_id'");

   if(mysqli_num_rows($select_cart) > 0){
      $message[] = 'Bu ürün zaten sepetinizde bulunuyor.';
   } else {
      mysqli_query($conn, "INSERT INTO `cart`(user_id, name, price, image, quantity) VALUES('$user_id', '$product_name', '$product_price', '$product_image', '$product_quantity')");
      header('location:index.php?success=1');
      exit();
   }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Ataket Wood | Doğal Ahşap Mağazası</title>
   
   <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>

<body style="background-color: var(--light-beige);">

<?php include 'header.php'; ?>

<div class="content-wrapper">

<div class="container mt-3">
    <?php
    if(isset($message)){
       foreach($message as $msg){
          echo '<div class="alert alert-custom text-center shadow-sm py-3 mb-2" onclick="this.remove();" style="cursor:pointer; border-left: 5px solid var(--accent-gold); transition: 0.3s;">'.$msg.' <i class="fas fa-times ml-2"></i></div>';
       }
    }
    if(isset($_GET['success'])){
        echo '<div class="alert alert-success text-center shadow-sm py-3 mb-2" onclick="this.remove();" style="cursor:pointer; background-color:#d4edda; color:#155724; border:none; border-left:5px solid #28a745;">Ürün başarıyla sepete eklendi! <i class="fas fa-check-circle ml-2"></i></div>';
    }
    ?>
</div>

<div class="container mt-5 pt-4">
   <div class="text-center mb-5 pb-3 border-bottom">
      <h1 class="display-4 font-weight-bold" style="color: var(--primary-wood); font-family: 'Playfair Display', serif;">Sanatın Ahşap Hali</h1>
      <p class="text-muted lead">Eviniz için el yapımı ve eşsiz tasarımlar.</p>
   </div>

   <div class="row">
      <?php
         $select_product = mysqli_query($conn, "SELECT * FROM `products`") or die('Query failed');
         if(mysqli_num_rows($select_product) > 0){
            while($fetch_product = mysqli_fetch_assoc($select_product)){
      ?>
         <div class="col-lg-4 col-md-6 mb-5">
            <form method="post" action="" class="card product-card h-100 border-0 shadow-sm rounded-lg overflow-hidden transition">
               <div class="position-relative overflow-hidden" style="height: 250px;">
                  <img src="images/<?php echo $fetch_product['image']; ?>" class="card-img-top h-100 w-100" style="object-fit: cover;" alt="<?php echo $fetch_product['name']; ?>">
               </div>

               <div class="card-body text-center d-flex flex-column p-4">
                  <h5 class="card-title font-weight-bold text-dark mb-2"><?php echo $fetch_product['name']; ?></h5>
                  <p class="h4 mb-4" style="color: var(--primary-wood); font-weight: 600;">₺<?php echo number_format($fetch_product['price'], 2); ?></p>
                  
                  <div class="mt-auto">
                     <div class="d-flex justify-content-center align-items-center mb-3">
                        <span class="mr-3 small text-muted font-weight-bold uppercase">Miktar:</span>
                        <input type="number" min="1" name="product_quantity" value="1" class="qty-input border text-center rounded-pill shadow-sm" style="width: 70px; height: 35px;">
                     </div>

                     <input type="hidden" name="product_image" value="<?php echo $fetch_product['image']; ?>">
                     <input type="hidden" name="product_name" value="<?php echo $fetch_product['name']; ?>">
                     <input type="hidden" name="product_price" value="<?php echo $fetch_product['price']; ?>">
                     
                     <?php if($user_id): ?>
                        <button type="submit" name="add_to_cart" class="add-btn btn-block py-3 rounded-pill shadow-sm">
                           <i class="fas fa-shopping-basket mr-2"></i> Sepete Ekle
                        </button>
                     <?php else: ?>
                        <a href="login.php?add_item=<?php echo urlencode($fetch_product['name']); ?>" class="add-btn btn-block py-3 rounded-pill shadow-sm text-decoration-none d-block">
                           <i class="fas fa-sign-in-alt mr-2"></i>Sepete Ekle
                        </a>
                     <?php endif; ?>
                  </div>
               </div>
            </form>
         </div>
      <?php
            }
         } else {
            echo '<div class="col-12 text-center py-5"><p class="lead text-muted italic">Mağazamızda henüz ürün bulunmamaktadır.</p></div>';
         }
      ?>
   </div>
</div>
</div>
<?php include 'footer.php'; ?>

</body>
</html>