<?php
/**
 * Page de détails d'un marché
 */
require_once 'includes/db.php';

// Vérification du paramètre id
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = intval($_GET['id']);

// Récupération du marché avec sa ville
try {
    $sql = "SELECT m.*, v.nomVille 
            FROM marches m 
            JOIN villes v ON m.idVille = v.idVille 
            WHERE m.idMarche = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    $marche = $stmt->fetch();

    if (!$marche) {
        header('Location: index.php');
        exit;
    }

    // Récupération des emplacements du marché
    $sqlEmp = "SELECT e.*, t.libelle AS typeLibelle 
               FROM emplacements e 
               JOIN type_emplacements t ON e.idType = t.idType 
               WHERE e.idMarche = :id 
               ORDER BY e.numero ASC";
    $stmtEmp = $pdo->prepare($sqlEmp);
    $stmtEmp->execute(['id' => $id]);
    $emplacements = $stmtEmp->fetchAll();

} catch (PDOException $e) {
    $error = "Erreur : " . $e->getMessage();
}

$pageTitle = $marche['nomMarche'] . " - Détail du Marché";
$headerTitle = htmlspecialchars($marche['nomMarche']);
$headerSubtitle = "Fiche détaillée de l'infrastructure";

include 'includes/header.php';
?>

<div class="container mb-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
            <li class="breadcrumb-item active"><?php echo htmlspecialchars($marche['nomMarche']); ?></li>
        </ol>
    </nav>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Image du marché -->
        <div class="col-md-5">
            <?php 
            $imagePath = !empty($marche['image']) && file_exists($marche['image']) ? $marche['image'] : 'https://via.placeholder.com/600x400?text=Image+Indisponible';
            ?>
            <img src="<?php echo htmlspecialchars($imagePath); ?>" class="img-fluid rounded-4 shadow" alt="<?php echo htmlspecialchars($marche['nomMarche']); ?>" style="width:100%; max-height:400px; object-fit:cover;">
        </div>

        <!-- Informations du marché -->
        <div class="col-md-7">
            <div class="bg-white p-4 rounded-4 shadow-sm h-100">
                <h2 class="fw-bold text-uppercase mb-3"><?php echo htmlspecialchars($marche['nomMarche']); ?></h2>
                
                <table class="table table-borderless mb-4">
                    <tr>
                        <td class="fw-bold text-muted" style="width:140px;"><i class="bi bi-geo-alt-fill text-success me-2"></i>Ville</td>
                        <td><?php echo htmlspecialchars($marche['nomVille']); ?></td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-muted"><i class="bi bi-people-fill text-success me-2"></i>Capacité</td>
                        <td><span class="badge bg-warning text-dark fs-6"><?php echo number_format($marche['capacite']); ?> places</span></td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-muted"><i class="bi bi-signpost-fill text-success me-2"></i>Adresse</td>
                        <td><?php echo htmlspecialchars($marche['adresse'] ?: 'Non renseignée'); ?></td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-muted"><i class="bi bi-telephone-fill text-success me-2"></i>Téléphone</td>
                        <td><?php echo htmlspecialchars($marche['telephone'] ?: 'Non renseigné'); ?></td>
                    </tr>
                </table>

                <h5 class="fw-bold mb-2">Description</h5>
                <p class="text-muted"><?php echo nl2br(htmlspecialchars($marche['description'] ?: 'Aucune description disponible.')); ?></p>
            </div>
        </div>
    </div>

    <!-- Section Emplacements -->
    <?php if (!empty($emplacements)): ?>
    <div class="mt-5">
        <h4 class="border-start border-4 border-success ps-3 mb-4">Emplacements Disponibles</h4>
        <div class="table-responsive">
            <table class="table table-hover bg-white rounded shadow-sm">
                <thead class="table-dark">
                    <tr>
                        <th>Numéro</th>
                        <th>Type</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($emplacements as $emp): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($emp['numero']); ?></td>
                            <td><span class="badge bg-info text-dark"><?php echo htmlspecialchars($emp['typeLibelle']); ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <div class="mt-4">
        <a href="index.php" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-arrow-left me-2"></i> Retour à la liste
        </a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
