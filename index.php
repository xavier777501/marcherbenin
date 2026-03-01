<?php
/**
 * Page d'accueil - Liste des marchés du Bénin
 */
require_once 'includes/db.php';

$pageTitle = "Promotion des Marchés du Bénin";
$headerTitle = "Nouveaux Marchés du Bénin";
$headerSubtitle = "Infrastructures modernes pour le développement de nos communes";

// Récupération de la liste des marchés avec le nom de leur ville
try {
    $sql = "SELECT m.*, v.nomVille 
            FROM marches m 
            JOIN villes v ON m.idVille = v.idVille 
            ORDER BY m.created_at DESC";
    $stmt = $pdo->query($sql);
    $marches = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = "Erreur lors de la récupération des données : " . $e->getMessage();
}

include 'includes/header.php';
?>

<div class="container mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h4 border-start border-4 border-success ps-3">Nos Infrastructures</h2>
        <a href="create.php" class="btn btn-primary d-flex align-items-center">
            <i class="bi bi-plus-circle me-2"></i> Ajouter un marché
        </a>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger shadow-sm">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php if (!empty($marches)): ?>
            <?php foreach ($marches as $marche): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm border-0">
                        <?php 
                        $imagePath = !empty($marche['image']) && file_exists($marche['image']) ? $marche['image'] : 'https://via.placeholder.com/300x200?text=Image+Indisponible';
                        ?>
                        <div class="position-relative">
                            <img src="<?php echo htmlspecialchars($imagePath); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($marche['nomMarche']); ?>">
                            <span class="badge position-absolute top-0 end-0 m-3 badge-capacity shadow-sm">
                                <?php echo number_format($marche['capacite']); ?> places
                            </span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold text-uppercase mb-1"><?php echo htmlspecialchars($marche['nomMarche']); ?></h5>
                            <p class="text-primary-custom small fw-bold mb-3">
                                <i class="bi bi-geo-alt-fill me-1"></i> <?php echo htmlspecialchars($marche['nomVille']); ?>
                            </p>
                            <p class="card-text text-muted small">
                                <?php echo htmlspecialchars(mb_strimwidth($marche['description'], 0, 100, "...")); ?>
                            </p>
                        </div>
                        <div class="card-footer bg-white border-0 pb-3">
                            <div class="d-grid">
                                <a href="detail.php?id=<?php echo $marche['idMarche']; ?>" class="btn btn-outline-success btn-sm rounded-pill">
                                    <i class="bi bi-info-circle me-1"></i> Voir détails
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <div class="bg-white p-5 rounded-4 shadow-sm border">
                    <i class="bi bi-clipboard2-x display-1 text-muted"></i>
                    <p class="mt-3 lead text-muted">Aucun marché n'est encore enregistré.</p>
                    <div class="mt-4">
                        <a href="init_db.php" class="btn btn-warning me-2">Initialiser la base</a>
                        <a href="create.php" class="btn btn-primary">Ajouter le premier marché</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
