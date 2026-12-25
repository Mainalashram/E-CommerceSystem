<?php include_once 'functions.php'; ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neden Biz? | Ataket Wood</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'header.php'; ?>

<div class="content-wrapper">

<div class="container my-5">
    <div class="text-center mb-5">
        <h1 class="display-4 font-weight-bold" style="color: #8B4513;">Neden Biz?</h1>
        <p class="lead text-muted">Müşterilerimize doğanın estetiğini ve kalitesini sunuyoruz.</p>
    </div>

    <div class="row text-center">
        <?php
        $features = [
            ['title' => 'Yüksek Kalite', 'desc' => 'En iyi ağaç türlerini kullanarak ömür boyu dayanıklı ürünler üretiyoruz.'],
            ['title' => 'Hızlı Teslimat', 'desc' => 'Siparişleriniz özenle paketlenir ve en kısa sürede kapınıza ulaşır.'],
            ['title' => 'El İşçiliği', 'desc' => 'Her bir ürünümüz, ustalarımızın elinde şekillenerek benzersiz bir sanat eserine dönüşür.'],
            ['title' => 'Müşteri Desteği', 'desc' => 'Satış öncesi ve sonrası sorularınız için her zaman yanınızdayız.'],
            ['title' => 'Sürdürülebilirlik', 'desc' => 'Doğaya saygı duyuyor, sürdürülebilir kaynaklardan elde edilen ahşapları kullanıyoruz.']
        ];
        foreach($features as $f): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 feature-card p-4">
                    <div class="card-body">
                        <h5 class="card-title font-weight-bold"><?php echo $f['title']; ?></h5>
                        <p class="card-text text-secondary"><?php echo $f['desc']; ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</div>
<?php include 'footer.php'; ?>
</body>
</html>