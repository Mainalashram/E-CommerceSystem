<?php
/**
 * ATAKET WOOD - User Profile Settings
 */

include 'config.php';

// Safe session start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user_id = $_SESSION['user_id'] ?? null;

if(!$user_id){
    header('location:login.php');
    exit();
}

$message = [];

if(isset($_POST['update_profile'])){
   $update_name = mysqli_real_escape_string($conn, $_POST['update_name']);
   $update_email = mysqli_real_escape_string($conn, $_POST['update_email']);

   mysqli_query($conn, "UPDATE `user_form` SET name = '$update_name', email = '$update_email' WHERE id = '$user_id'") or die('Query failed');

   if(!empty($_POST['update_pass']) || !empty($_POST['new_pass']) || !empty($_POST['confirm_pass'])){
      $old_pass = $_POST['old_pass'];
      $update_pass = mysqli_real_escape_string($conn, md5($_POST['update_pass']));
      $new_pass = mysqli_real_escape_string($conn, md5($_POST['new_pass']));
      $confirm_pass = mysqli_real_escape_string($conn, md5($_POST['confirm_pass']));

      if($update_pass != $old_pass){
         $message[] = 'Eski şifre hatalı!';
      }elseif($new_pass != $confirm_pass){
         $message[] = 'Yeni şifreler eşleşmiyor!';
      }else{
         mysqli_query($conn, "UPDATE `user_form` SET password = '$confirm_pass' WHERE id = '$user_id'") or die('Query failed');
         $message[] = 'Şifre başarıyla güncellendi!';
      }
   }
   $message[] = 'Bilgiler güncellendi!';
}

$select_user = mysqli_query($conn, "SELECT * FROM `user_form` WHERE id = '$user_id'") or die('Query failed');
$fetch_user = mysqli_fetch_assoc($select_user);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Profil Ayarları | Ataket Wood</title>
   <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>
<body style="background-color: var(--light-beige);">

<?php include 'header.php'; ?>

<div class="content-wrapper">

<div class="container mt-5 pt-4 pb-5">
   <div class="row justify-content-center">
      <div class="col-md-8 col-lg-6">
         
         <div class="d-flex align-items-center mb-4">
            <h2 class="font-weight-bold mb-0" style="color: var(--primary-wood); font-family: 'Playfair Display', serif;">Profil Ayarları</h2>
         </div>

         <?php if(!empty($message)) foreach($message as $msg) echo '<div class="alert alert-info py-2 small">'.$msg.'</div>'; ?>

         <div class="card shadow-sm border-0" style="border-radius: 20px;">
            <div class="card-body p-4 p-lg-5">
               <form action="" method="post">
                  
                  <div class="text-center mb-4">
                     <div style="width: 80px; height: 80px; background: #f4f1ea; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid var(--accent-gold); margin: 0 auto;">
                        <i class="fas fa-user text-muted" style="font-size: 30px;"></i>
                     </div>
                     <h5 class="mt-3 font-weight-bold mb-0"><?php echo htmlspecialchars($fetch_user['name']); ?></h5>
                  </div>

                  <div class="form-group mb-3">
                     <label class="small font-weight-bold text-muted">AD SOYAD</label>
                     <input type="text" name="update_name" value="<?php echo htmlspecialchars($fetch_user['name']); ?>" required class="form-control rounded-pill border-light shadow-sm py-4 px-4">
                  </div>

                  <div class="form-group mb-4">
                     <label class="small font-weight-bold text-muted">E-POSTA</label>
                     <input type="email" name="update_email" value="<?php echo htmlspecialchars($fetch_user['email']); ?>" required class="form-control rounded-pill border-light shadow-sm py-4 px-4">
                  </div>

                  <hr>
                  <h6 class="font-weight-bold mb-3 mt-4" style="color: var(--primary-wood);">Şifre Değiştir</h6>
                  
                  <div class="form-group mb-3">
                     <input type="password" name="update_pass" placeholder="Eski Şifre" class="form-control rounded-pill border-light shadow-sm py-4 px-4">
                  </div>

                  <div class="row">
                     <div class="col-6 mb-3">
                        <input type="password" name="new_pass" placeholder="Yeni Şifre" class="form-control rounded-pill border-light shadow-sm py-4 px-4">
                     </div>
                     <div class="col-6 mb-3">
                        <input type="password" name="confirm_pass" placeholder="Şifre Tekrar" class="form-control rounded-pill border-light shadow-sm py-4 px-4">
                     </div>
                  </div>

                  <button type="submit" name="update_profile" class="add-btn py-3 rounded-pill shadow-sm border-0 mt-3 w-100">
                     <i class="fas fa-save mr-2"></i> Ayarları Kaydet
                  </button>

                  <div class="text-center mt-4">
                     <a href="index.php" class="text-muted small">Vazgeç ve Ana Sayfaya Dön</a>
                  </div>

               </form>
            </div>
         </div>

      </div>
   </div>
</div>
</div>
<?php include 'footer.php'; ?>

</body>
</html>