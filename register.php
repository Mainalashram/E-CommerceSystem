<?php
/**
 * ATAKET WOOD - User Registration Page
 * Handles new account creation with password verification.
 */

include 'config.php';
session_start();

// Redirect to home if user is already logged in
if(isset($_SESSION['user_id'])){
    header('location:index.php');
    exit();
}

if(isset($_POST['submit'])){

   // Sanitize user inputs to prevent SQL Injection
   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $pass = mysqli_real_escape_string($conn, md5($_POST['password']));
   $cpass = mysqli_real_escape_string($conn, md5($_POST['cpassword']));

   // Check if the email already exists in the database
   $select = mysqli_query($conn, "SELECT * FROM `user_form` WHERE email = '$email'") or die('Query failed');

   if(mysqli_num_rows($select) > 0){
      $message[] = 'Bu e-posta adresi zaten kayıtlı!';
   } else {
      // Validate that both passwords match
      if($pass != $cpass){
         $message[] = 'Şifreler birbiriyle eşleşmiyor!';
      } else {
         // Insert new user record into the database
         mysqli_query($conn, "INSERT INTO `user_form`(name, email, password) VALUES('$name', '$email', '$pass')") or die('Query failed');
         
         // Redirect to login page after successful registration
         header('location:login.php?registered=true');
         exit();
      }
   }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Kayıt Ol | Ataket Wood</title>

   <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>
<body style="background-color: var(--light-beige);">

<div class="container d-flex align-items-center justify-content-center" style="min-height: 100vh; padding: 20px 0;">
   <div class="card shadow-lg p-4" style="max-width: 450px; width: 100%; border-radius: 20px; border: none;">
      
      <div class="text-center mb-4">
         <h2 class="font-weight-bold" style="color: var(--primary-wood); font-family: 'Playfair Display', serif;">ATAKET WOOD</h2>
         <p class="text-muted small text-uppercase">Yeni Hesap Oluştur</p>
      </div>

      <?php
      if(isset($message)){
         foreach($message as $msg){
            echo '<div class="alert alert-danger py-2 small text-center shadow-sm" style="border-radius: 10px;" onclick="this.remove();">'.$msg.'</div>';
         }
      }
      ?>

      <form action="" method="post">
         <div class="form-group mb-3">
            <label class="small font-weight-bold text-muted">TAM ADINIZ</label>
            <input type="text" name="name" required placeholder="Ad Soyad" class="form-control rounded-pill shadow-sm border-light py-4 px-4">
         </div>

         <div class="form-group mb-3">
            <label class="small font-weight-bold text-muted">E-POSTA</label>
            <input type="email" name="email" required placeholder="example@mail.com" class="form-control rounded-pill shadow-sm border-light py-4 px-4">
         </div>
         
         <div class="form-group mb-3">
            <label class="small font-weight-bold text-muted">ŞİFRE BELİRLEYİN</label>
            <input type="password" name="password" required placeholder="••••••••" class="form-control rounded-pill shadow-sm border-light py-4 px-4">
         </div>

         <div class="form-group mb-4">
            <label class="small font-weight-bold text-muted">ŞİFREYİ TEKRAR GİRİN</label>
            <input type="password" name="cpassword" required placeholder="••••••••" class="form-control rounded-pill shadow-sm border-light py-4 px-4">
         </div>
         
         <button type="submit" name="submit" class="add-btn btn-block py-3 rounded-pill shadow border-0 transition">
            <i class="fas fa-user-plus mr-2"></i> Kayıt Ol
         </button>
         
         <div class="text-center mt-4">
            <p class="small text-muted">Zaten bir hesabınız var mı? <a href="login.php" class="font-weight-bold text-dark">Giriş Yapın</a></p>
            <hr>
            <a href="index.php" class="text-muted small text-decoration-none">
                <i class="fas fa-arrow-left mr-1"></i> Mağazaya Geri Dön
            </a>
         </div>
      </form>
   </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>