<?php
require_once __DIR__ . '/includes/header.php';

// Récupération des bouquets
$query = "SELECT * FROM bouquets WHERE actif = 1 AND stock > 0 ORDER BY date_creation DESC";
$result = $mysqli->query($query);
$bouquets = $result->fetch_all(MYSQLI_ASSOC);
?>

<main style="padding-top: 120px;">
    <section class="services">
        <div class="section-heading centered">
            <p class="eyebrow reveal-up">notre collection</p>
            <h2 class="section-title reveal-up">Choisissez votre bouquet idéal</h2>
            <p class="section-text reveal-up" style="max-width: 600px; margin: 0 auto;">
                Des compositions artisanales créées avec passion pour embellir vos moments précieux.
            </p>
        </div>

        <div class="cards-grid" style="margin-top: 60px;">
            <?php if (empty($bouquets)): ?>
                <p style="text-align: center; grid-column: 1/-1; padding: 50px;">Aucun bouquet n'est disponible pour le moment.</p>
            <?php else: ?>
                <?php foreach ($bouquets as $bouquet): ?>
                    <article class="service-card reveal-card">
                        <?php 
                        $image_path = $bouquet['image'] ?: 'service-1.jpg';
                        $full_upload_path = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/uploads/' . $image_path;
                        $full_assets_path = $_SERVER['DOCUMENT_ROOT'] . '/flower_shop/assets/' . $image_path;
                        
                        if (!empty($bouquet['image']) && file_exists($full_upload_path)) {
                            $image_src = '/flower_shop/assets/uploads/' . $image_path;
                        } elseif (file_exists($full_assets_path)) {
                            $image_src = '/flower_shop/assets/' . $image_path;
                        } else {
                            $image_src = '/flower_shop/assets/service-1.jpg';
                        }
                        ?>
                        <div class="service-image" style="background-image: url('<?= $image_src ?>'); height: 400px; border-radius: 20px; margin-bottom: 20px;"></div>
                        <div style="display: flex; justify-content: space-between; align-items: baseline;">
                            <h3 style="margin-bottom: 10px;"><?= htmlspecialchars($bouquet['nom']) ?></h3>
                            <span style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; color: #d4a373; font-weight: 600;">
                                <?= format_price($bouquet['prix']) ?>
                            </span>
                        </div>
                        <p style="margin-bottom: 20px; min-height: 3em;"><?= htmlspecialchars($bouquet['description']) ?></p>
                        
                        <form action="panier-ajouter.php" method="POST">
                            <input type="hidden" name="bouquet_id" value="<?= $bouquet['id'] ?>">
                            <button type="submit" class="btn btn-dark full">Ajouter au panier</button>
                        </form>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
