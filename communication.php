<?php include_once 'functions.php'; ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>İletişim | Ataket Wood</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body style="background-color: #fdfaf7;">

<?php include 'header.php'; ?>

<div class="content-wrapper">

<div class="container my-5">
    <div class="row">
        <div class="col-md-5">
            <h2 class="font-weight-bold" style="color: #8B4513;">Bize Ulaşın</h2>
            <p class="text-muted">Sorularınız veya özel siparişleriniz için form doldurabilir veya doğrudan bizimle iletişime geçebilirsiniz.</p>
            <ul class="list-unstyled mt-4">
                <li class="mb-3"><strong>📍 Adres:</strong> İstanbul, Türkiye</li>
                <li class="mb-3"><strong>📞 Telefon:</strong> +90 123 456 78 90</li>
                <li class="mb-3"><strong>📧 E-posta:</strong> info@ataketwood.com</li>
            </ul>
        </div>
        <div class="col-md-7">
            <div class="card shadow-sm border-0 p-4 rounded-lg">
                <form action="#" method="POST">
                    <?php echo token_field(); ?>
                    <div class="form-group">
                        <label>Adınız</label>
                        <input type="text" class="form-control" placeholder="Adınızı giriniz" required>
                    </div>
                    <div class="form-group">
                        <label>E-posta</label>
                        <input type="email" class="form-control" placeholder="E-posta adresiniz" required>
                    </div>
                    <div class="form-group">
                        <label>Mesajınız</label>
                        <textarea class="form-control" rows="4" placeholder="Size nasıl yardımcı olabiliriz?"></textarea>
                    </div>
                    <button type="submit" class="btn btn-block text-white" style="background: #8B4513;">Mesaj Gönder</button>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
<?php include 'footer.php'; ?>
</body>
</html>