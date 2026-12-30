<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$erreurs = [];

// Valeurs initiales du formulaire
$emprunteur = '';
$email = '';
$equipement = '';
$date_sortie = '';
$date_retour = '';
$remarques = '';

// Récupération de l'équipement transmis par URL
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $equipement = $_GET['equipement'] ?? '';
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupération et nettoyage des données
    $emprunteur = trim($_POST['emprunteur'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $equipement = trim($_POST['equipement'] ?? '');
    $date_sortie = trim($_POST['date_sortie'] ?? '');
    $date_retour = trim($_POST['date_retour'] ?? '');
    $remarques = trim($_POST['remarques'] ?? '');

    // 1. Validation du nom
    if ($emprunteur === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }

    // 2. Validation de l'e-mail
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail est invalide.";
    }

    // 3. Validation des dates
    if ($date_sortie === '') {
        $erreurs[] = "La date de sortie est obligatoire.";
    }

    if ($date_retour === '') {
        $erreurs[] = "La date de retour est obligatoire.";
    }

    // Vérification du format réel des dates
    $dateSortieValide = DateTime::createFromFormat('!Y-m-d', $date_sortie);
    $dateRetourValide = DateTime::createFromFormat('!Y-m-d', $date_retour);

    if (
        $date_sortie !== '' &&
        (!$dateSortieValide || $dateSortieValide->format('Y-m-d') !== $date_sortie)
    ) {
        $erreurs[] = "La date de sortie est invalide.";
    }

    if (
        $date_retour !== '' &&
        (!$dateRetourValide || $dateRetourValide->format('Y-m-d') !== $date_retour)
    ) {
        $erreurs[] = "La date de retour est invalide.";
    }

    if (
        $dateSortieValide &&
        $dateRetourValide &&
        $date_sortie !== '' &&
        $date_retour !== '' &&
        $date_retour < $date_sortie
    ) {
        $erreurs[] = "La date de retour ne peut pas être antérieure à la date de sortie.";
    }

    // 4. Validation de l'équipement
    if (!ctype_digit($equipement) || (int)$equipement <= 0) {
        $erreurs[] = "Veuillez sélectionner un équipement valide.";
    }

    // 5. Enregistrement si aucune erreur
    if (empty($erreurs)) {

        try {
            $pdo->beginTransaction();

            // Vérifier et réserver l'équipement
            $sql = "UPDATE equipements
                    SET etat = 'Prêté'
                    WHERE id = :id
                    AND etat = 'Disponible'";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':id' => (int)$equipement
            ]);

            // Si aucun équipement disponible n'a été modifié
            if ($stmt->rowCount() !== 1) {
                throw new RuntimeException(
                    "Cet équipement n'existe pas ou n'est plus disponible."
                );
            }

            // Enregistrer le prêt
            $sql = "INSERT INTO prets (
                        equipement_id,
                        emprunteur,
                        email,
                        date_sortie,
                        date_retour_prevue,
                        remarques
                    ) VALUES (
                        :equipement_id,
                        :emprunteur,
                        :email,
                        :date_sortie,
                        :date_retour_prevue,
                        :remarques
                    )";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':equipement_id' => (int)$equipement,
                ':emprunteur' => $emprunteur,
                ':email' => $email,
                ':date_sortie' => $date_sortie,
                ':date_retour_prevue' => $date_retour,
                ':remarques' => $remarques !== '' ? $remarques : null
            ]);

            // Valider les deux opérations
            $pdo->commit();

            // Redirection après succès
            header('Location: liste.php');
            exit;

        } catch (Throwable $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $erreurs[] = $e instanceof RuntimeException
                ? $e->getMessage()
                : "Une erreur est survenue lors de l'enregistrement du prêt.";
        }
    }
}

// Récupération des équipements disponibles
$sql = "SELECT id, reference, designation
        FROM equipements
        WHERE etat = 'Disponible'
        ORDER BY designation";

$equipements = $pdo->query($sql)->fetchAll();

// Vérifier si l'équipement précédemment sélectionné
// est toujours disponible
$equipementDisponible = false;

foreach ($equipements as $item) {
    if ((string)$item['id'] === $equipement) {
        $equipementDisponible = true;
        break;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

    <title>Nouveau prêt | Prêt de matériel</title>
</head>

<body>

<header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">

            <a class="navbar-brand" href="index.php">
                Prêt de matériel
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menuNavigation"
                aria-controls="menuNavigation"
                aria-expanded="false"
                aria-label="Ouvrir le menu">

                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuNavigation">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Accueil</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="liste.php">Équipements</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active"
                           aria-current="page"
                           href="formulaire.php">
                            Nouveau prêt
                        </a>
                    </li>

                </ul>
            </div>

        </div>
    </nav>
</header>

<main class="container my-5">

    <h1 class="mb-4">Nouveau prêt</h1>

    <?php if (!empty($erreurs)): ?>
        <div class="alert alert-danger" role="alert">
            <strong>Veuillez corriger les erreurs suivantes :</strong>

            <ul class="mb-0 mt-2">
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= e($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="formulaire.php" method="post">

        <div class="mb-3">
            <label for="emprunteur" class="form-label">
                Nom de l'emprunteur
            </label>

            <input type="text"
                class="form-control"
                id="emprunteur"
                name="emprunteur"
                value="<?= e($emprunteur) ?>"
                required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">
                E-mail
            </label>

            <input type="email"
                class="form-control"
                id="email"
                name="email"
                value="<?= e($email) ?>"
                required>
        </div>

        <div class="mb-3">
            <label for="equipement" class="form-label">
                Équipement
            </label>

            <select class="form-select"
                id="equipement"
                name="equipement"
                required>

                <option value="">-- Sélectionner un équipement --</option>

                <?php foreach ($equipements as $item): ?>
                    <option
                        value="<?= e((string)$item['id']) ?>"
                        <?= (string)$item['id'] === $equipement ? 'selected' : '' ?>>

                        <?= e($item['reference']) ?>
                        - <?= e($item['designation']) ?>

                    </option>
                <?php endforeach; ?>

                <?php if (
                    $equipement !== '' &&
                    !$equipementDisponible &&
                    ctype_digit($equipement) &&
                    (int)$equipement > 0
                ): ?>
                    <option value="<?= e($equipement) ?>" selected disabled>
                        Équipement indisponible
                    </option>
                <?php endif; ?>

            </select>
        </div>

        <div class="row">

            <div class="col-12 col-md-6 mb-3">
                <label for="date_sortie" class="form-label">
                    Date de sortie
                </label>

                <input type="date"
                    class="form-control"
                    id="date_sortie"
                    name="date_sortie"
                    value="<?= e($date_sortie) ?>"
                    required>
            </div>

            <div class="col-12 col-md-6 mb-3">
                <label for="date_retour" class="form-label">
                    Retour prévu
                </label>

                <input type="date"
                    class="form-control"
                    id="date_retour"
                    name="date_retour"
                    value="<?= e($date_retour) ?>"
                    required>
            </div>

        </div>

        <div class="mb-3">
            <label for="remarques" class="form-label">
                Remarques
            </label>

            <textarea class="form-control"
                id="remarques"
                name="remarques"
                rows="3"><?= e($remarques) ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            Enregistrer le prêt
        </button>

    </form>

</main>

<footer class="border-top py-3 mt-5">
    <div class="container text-center">
        <p class="text-muted mb-0">
            © 2026 ITUniversity
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
