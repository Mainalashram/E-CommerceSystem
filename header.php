<?php
/**
 * ATAKET WOOD - Premium Navigation Header
 * Modern UX with User Profile and Dynamic Cart
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config.php';

$user_id = $_SESSION['user_id'] ?? null;
$username = "";
$user_email = ""; // Added for a more professional detail in dropdown

if($user_id) {
    $select_profile = mysqli_query($conn, "SELECT name, email FROM `user_form` WHERE id = '$user_id'");
    if(mysqli_num_rows($select_profile) > 0) {
        $fetch_user = mysqli_fetch_assoc($select_profile);
        $username = $fetch_user['name'];
        $user_email = $fetch_user['email'];
    }
}
?>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="css/style.css">

<nav class="navbar navbar-expand-lg main-nav sticky-top shadow-sm py-3" style="background-color: #fff; transition: all 0.3s ease;">
    <div class="container">
        <a class="navbar-brand font-weight-bold" href="index.php" style="font-family: 'Playfair Display', serif; font-size: 26px; letter-spacing: 1px;">
            ATAKET <span style="color: var(--accent-gold);">WOOD</span>
        </a>
        
        <button class="navbar-toggler border-0 shadow-none" type="button" data-toggle="collapse" data-target="#navbarNav">
            <span class="navbar-toggler-icon d-flex align-items-center justify-content-center">
                <i class="fas fa-bars" style="color: var(--primary-wood); font-size: 22px;"></i>
            </span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link px-3 font-weight-500" href="index.php">Ana Sayfa</a></li>
                <li class="nav-item"><a class="nav-link px-3 font-weight-500" href="about-us.php">Neden Biz?</a></li>
                <li class="nav-item"><a class="nav-link px-3 font-weight-500" href="communication.php">İletişim</a></li>
            </ul>
            
            <div class="navbar-nav ml-auto align-items-center">
                
                <?php if($user_id): ?>
                    <a class="nav-link cart-wrapper d-flex align-items-center mr-lg-4" href="sepet.php" title="Sepetim">
                        <div class="position-relative">
                            <i class="fas fa-shopping-bag" style="font-size: 20px; color: var(--primary-wood);"></i>
                            <?php 
                                $select_cart_count = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'");
                                $cart_rows_number = mysqli_num_rows($select_cart_count);
                            ?>
                            <span class="badge badge-pill position-absolute d-flex align-items-center justify-content-center" 
                                  style="top: -8px; right: -10px; font-size: 10px; background: var(--accent-gold); color: white; width: 18px; height: 18px; border: 2px solid #fff;">
                                <?php echo $cart_rows_number; ?>
                            </span>
                        </div>
                        <span class="ml-2 d-none d-lg-inline-block font-weight-bold" style="font-size: 14px; color: #444;">Sepetim</span>
                    </a>

                    <div class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center text-dark" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <div class="user-avatar-small mr-2 d-flex align-items-center justify-content-center" 
                                 style="width: 35px; height: 35px; background: #f4f1ea; border-radius: 50%; color: var(--primary-wood); border: 1px solid #ddd;">
                                <i class="fas fa-user" style="font-size: 14px;"></i>
                            </div>
                            <div class="user-info-text d-none d-sm-block">
                                <span class="d-block font-weight-bold" style="line-height: 1; font-size: 14px;"><?php echo htmlspecialchars($username); ?></span>
                                <small class="text-muted" style="font-size: 11px;">Hoş Geldiniz</small>
                            </div>
                        </a>
                        
                        <div class="dropdown-menu dropdown-menu-right shadow border-0 mt-2 p-2" style="border-radius: 15px; min-width: 220px;">
                            <div class="dropdown-header px-3 py-3 border-bottom mb-2">
                                <h6 class="mb-0 font-weight-bold text-dark"><?php echo htmlspecialchars($username); ?></h6>
                                <p class="mb-0 small text-muted text-truncate"><?php echo htmlspecialchars($user_email); ?></p>
                            </div>
                            <a class="dropdown-item py-2 px-3 rounded" href="orders.php">
                                <i class="fas fa-box-open mr-2 text-muted"></i> Siparişlerim
                            </a>
                            <a class="dropdown-item py-2 px-3 rounded" href="profile_settings.php">
                                <i class="fas fa-cog mr-2 text-muted"></i> Ayarlar
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item py-2 px-3 rounded text-danger" href="logout.php" onclick="return confirm('Çıkış yapmak istiyor musunuz?');">
                                <i class="fas fa-sign-out-alt mr-2"></i> Güvenli Çıkış
                            </a>
                        </div>
                    </div>

                <?php else: ?>
                    <a href="login.php" class="btn btn-login d-flex align-items-center px-4 py-2 rounded-pill font-weight-bold transition" 
                       style="background: transparent; border: 2px solid var(--primary-wood); color: var(--primary-wood); font-size: 13px;">
                        <i class="fas fa-user-lock mr-2"></i> Giriş Yap
                    </a>
                <?php endif; ?>

            </div>
        </div>
    </div>
</nav>
