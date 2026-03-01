<?php
/**
 * Page de création d'un nouveau marché
 */
require_once 'includes/db.php';

$pageTitle = "Ajouter un Marché - Administration";
$headerTitle = "Enregistrement d'un Marché";
$headerSubtitle = "Complétez les informations pour ajouter une nouvelle infrastructure au réseau national";

// Récupération des villes pour le sélecteur
try {
    $sqlVilles = "SELECT * FROM villes ORDER BY nomVille ASC";
    $villes = $pdo->query($sqlVilles)->fetchAll();
} catch (PDOException $e) {
    $error = "Erreur technique : " . $e->getMessage();
}

$success = null;
$error = null;

// Traitement du formulaire d'insertion (Point 6.b de l'épreuve)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nomMarche']);
    $description = trim($_POST['description']);
    $capacite = intval($_POST['capacite']);
    $adresse = trim($_POST['adresse']);
    $telephone = trim($_POST['telephone']);
    $idVille = intval($_POST['idVille']);
    
    // Gestion sécurisée de l'upload d'image
    $imagePath = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'assets/images/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $fileExtension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        
        if (in_array($fileExtension, $allowedExtensions)) {
            $fileName = uniqid('marche_') . '.' . $fileExtension;
            $targetPath = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                $imagePath = $targetPath;
            } else {
                $error = "Erreur lors du déplacement du fichier téléchargé.";
            }
        } else {
            $error = "Format d'image non autorisé (JPG, PNG, WEBP uniquement).";
        }
    }

    if (!$error) {
        try {
            $stmt = $pdo->prepare("INSERT INTO marches (nomMarche, description, capacite, adresse, telephone, image, idVille) 
                                    VALUES (:nom, :desc, :cap, :adr, :tel, :img, :ville)");
            
            $stmt->execute([
                'nom' => $nom,
                'desc' => $description,
                'cap' => $capacite,
                'adr' => $adresse,
                'tel' => $telephone,
                'img' => $imagePath,
                'ville' => $idVille
            ]);
            
            $success = "Le marché <strong>" . htmlspecialchars($nom) . "</strong> a été ajouté avec succès !";
        } catch (PDOException $e) {
            $error = "Erreur d'insertion dans la base de données : " . $e->getMessage();
        }
    }
}

include 'includes/header.php';
?>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Nouveau Marché</li>
                </ol>
            </nav>

            <div class="form-container">
                <h2 class="h4 mb-4 border-bottom pb-3">
                    <i class="bi bi-pencil-square text-success me-2"></i> Formulaire d'Enregistrement
                </h2>
                
                <?php if ($success): ?>
                    <div class="alert alert-success shadow-sm d-flex align-items-center mb-4">
                        <i class="bi bi-check-circle-fill me-3 fs-4"></i>
                        <div>
                            <?php echo $success; ?>
                            <div class="mt-2 text-start">
                                <a href="index.php" class="btn btn-sm btn-success rounded-pill">Retour à la liste</a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger shadow-sm d-flex align-items-center mb-4">
                        <i class="bi bi-exclamation-octagon-fill me-3 fs-4"></i>
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST" enctype="multipart/form-data" class="needs-validation">
                    <div class="row g-4">
                        <div class="col-md-7">
                            <label class="form-label fw-bold">Nom du marché <span class="text-danger">*</span></label>
                            <input type="text" name="nomMarche" class="form-control" placeholder="Ex: Marché de Gbégamey" required>
                        </div>
                        
                        <div class="col-md-5">
                            <label class="form-label fw-bold">Ville <span class="text-danger">*</span></label>
                            <select name="idVille" class="form-select" required>
                                <option value="" disabled selected>Choisir...</option>
                                <?php foreach ($villes as $v): ?>
                                    <option value="<?php echo $v['idVille']; ?>"><?php echo htmlspecialchars($v['nomVille']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Description complète <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Décrivez les infrastructures et services du marché..." required></textarea>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Capacité (places) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-people"></i></span>
                                <input type="number" name="capacite" class="form-control" placeholder="1000" min="1" required>
                            </div>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label fw-bold">Adresse précise</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-geo"></i></span>
                                <input type="text" name="adresse" class="form-control" placeholder="Ex: Quartier Gbégamey, Rue 12">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Téléphone de contact</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                <input type="tel" name="telephone" class="form-control" placeholder="+229 ...">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Photographie du marché</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>

                        <div class="col-12 mt-5 border-top pt-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="index.php" class="btn btn-outline-secondary px-4 rounded-pill">
                                    <i class="bi bi-x-lg me-1"></i> Annuler
                                </a>
                                <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill shadow-sm">
                                    <i class="bi bi-cloud-arrow-up me-2"></i> Enregistrer le Marché
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
