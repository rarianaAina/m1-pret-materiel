<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">

  <title>Détail équipement | Prêt de matériel</title>
</head>
<body>

  <header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container">

        <a class="navbar-brand" href="index.php">Prêt de matériel</a>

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
              <a class="nav-link active" href="liste.php">Équipements</a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
            </li>

          </ul>
        </div>

      </div>
    </nav>
  </header>

  <main class="container my-5">

    <a href="liste.php" class="text-decoration-none">
      &larr; Retour à la liste
    </a>

    <div class="card shadow-sm my-4">
      <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

          <div>
            <h1 class="h4 mb-3">VP-001 - Vidéoprojecteur</h1>

            <p class="mb-2">
              <strong>Salle :</strong> B12
            </p>

            <p class="mb-2">
              <strong>Statut :</strong>
              <span class="badge bg-success">Disponible</span>
            </p>

            <p class="mb-0">
              <strong>Acheté en :</strong> 2023
            </p>
          </div>

          <div>
            <a href="formulaire.php" class="btn btn-primary">
              Emprunter
            </a>
          </div>

        </div>

      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-header bg-white">
        <h2 class="h5 mb-0">Historique des prêts</h2>
      </div>

      <div class="card-body">

        <div class="table-responsive">
          <table class="table table-striped table-hover align-middle mb-0">

            <thead class="table-dark">
              <tr>
                <th>Emprunteur</th>
                <th>Date de début</th>
                <th>Date de retour</th>
              </tr>
            </thead>

            <tbody>
              <tr>
                <td>Rakoto</td>
                <td>12/11</td>
                <td>14/11</td>
              </tr>

              <tr>
                <td>Rasoa</td>
                <td>03/11</td>
                <td>05/11</td>
              </tr>
            </tbody>

          </table>
        </div>

      </div>
    </div>

  </main>

  <footer class="border-top py-3 mt-5">
    <div class="container text-center">
      <p class="text-muted mb-0">© 2026 ITUniversity</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
