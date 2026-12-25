<?php
/**
 * ATAKET WOOD - User Login Page
 * Handles user authentication and session creation.
 */

include_once 'functions.php';

// If user is already logged in, redirect to home page
if(isset($_SESSION['user_id'])){
    header('location:index.php');
    exit();
}

if(isset($_POST['submit'])){
   $select = db_query($conn, "SELECT id, password FROM `user_form` WHERE email = ?", [trim(field('email'))]);
   $user = mysqli_fetch_assoc($select);

   if($user && password_is_right($conn, $user, field('password'))){
      // A new session number after the sign-in, so a number known before it is worth nothing
      session_regenerate_id(true);
      $_SESSION['user_id'] = $user['id'];

      // Redirect to home page after successful login
      header('location:index.php');
      exit();
   }
   $error_msg[] = 'E-posta adresi veya şifre hatalı!';
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Giriş Yap | Ataket Wood</title>
   
   <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>
<body style="background-color: var(--light-beige);">

<div class="container d-flex align-items-center justify-content-center" style="min-height: 100vh;">
   <div class="card shadow-lg p-4" style="max-width: 420px; width: 100%; border-radius: 20px; border: none;">
      
      <div class="text-center mb-4">
         <h2 class="font-weight-bold" style="color: var(--primary-wood); font-family: 'Playfair Display', serif;">ATAKET WOOD</h2>
         <p class="text-muted small text-uppercase letter-spacing-1">Giriş Yapın</p>
      </div>

      <?php
      if(isset($error_msg)){
         foreach($error_msg as $msg){
            echo '<div class="alert alert-danger py-2 small text-center shadow-sm" style="border-radius: 10px;">'.$msg.'</div>';
         }
      }
      ?>

      <form action="" method="post">
         <?php echo token_field(); ?>
         <div class="form-group mb-3">
            <label class="small font-weight-bold text-muted">E-POSTA</label>
            <input type="email" name="email" required placeholder="example@mail.com" class="form-control rounded-pill shadow-sm border-light py-4 px-4">
         </div>
         
         <div class="form-group mb-4">
            <label class="small font-weight-bold text-muted">ŞİFRE</label>
            <input type="password" name="password" required placeholder="••••••••" class="form-control rounded-pill shadow-sm border-light py-4 px-4">
         </div>
         
         <button type="submit" name="submit" class="add-btn btn-block py-3 rounded-pill shadow border-0 transition">
            Giriş Yap
         </button>
         
         <div class="text-center mt-4">
            <p class="small text-muted">Hesabınız yok mu? <a href="register.php" class="font-weight-bold text-dark">Hemen Kayıt Ol</a></p>
            <hr>
            <a href="index.php" class="text-muted small text-decoration-none hover-gold">
                <i class="fas fa-arrow-left mr-1"></i> Mağazaya Geri Dön
            </a>
         </div>
      </form>
   </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>