<?php

session_start();

require_once __DIR__ . '/config.php';

$erreur = null;
$ancien_email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ancien_email = trim($_POST['email']    ?? '');
    $password     = trim($_POST['password'] ?? '');

    if ($ancien_email === '' || $password === '') {
        $erreur = "Veuillez remplir tous les champs.";
    } else {
        $db = getDB();

        $stmt = $db->prepare("SELECT id, nom, password, verification FROM utilisateurs WHERE email = ?");
        $stmt->execute([$ancien_email]);
        $utilisateur = $stmt->fetch();

        if (!$utilisateur) {
            $erreur = "Email ou mot de passe incorrect.";
        } elseif (!password_verify($password, $utilisateur['password'])) {
            $erreur = "Email ou mot de passe incorrect.";
        } elseif ($utilisateur['verification'] !== 'oui') {
            $erreur = "Votre compte n'est pas encore vérifié. Vérifiez votre email.";
        } else {
            $_SESSION['user_id']      = $utilisateur['id'];
            $_SESSION['user_nom']     = $utilisateur['nom'];
            $_SESSION['flash_succes'] = "Bienvenue " . $utilisateur['nom'] . " !";

            header("Location: admin/dist/admin.php");
            exit();
        }
    }
}

?>
<!doctype html>
<html lang="fr">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Connexion</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="css/style.css" />
  </head>

  <body class="login-page bg-body-secondary">
    <div class="login-box">
      <div class="login-logo">
        <a href="#"><b>Formulaire</b> de Connexion</a>
      </div>

      <div class="card">
        <div class="card-body login-card-body">
          <p class="login-box-msg">Connectez-vous pour commencer votre session</p>

          <?php if ($erreur !== null): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <i class="bi bi-exclamation-triangle-fill me-2"></i>
              <?= htmlspecialchars($erreur) ?>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
          <?php endif; ?>

          <form action="login.php" method="post">
            <div class="input-group mb-3">
              <input type="email" name="email" class="form-control" placeholder="Email"
                     value="<?= htmlspecialchars($ancien_email) ?>" required />
              <div class="input-group-text"><span class="bi bi-envelope"></span></div>
            </div>
            <div class="input-group mb-3">
              <input type="password" name="password" class="form-control" placeholder="Mot de passe" required />
              <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
            </div>

            <div class="row">
              <div class="col-8">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="flexCheckDefault" />
                  <label class="form-check-label" for="flexCheckDefault">Se souvenir de moi</label>
                </div>
              </div>
              <div class="col-4">
                <div class="d-grid gap-2">
                  <button type="submit" class="btn btn-primary">Valider</button>
                </div>
              </div>
            </div>
          </form>

          <p class="mb-0 mt-3">
            <a href="index.php" class="text-center">Créer un compte</a>
          </p>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>

    <?php if ($erreur !== null): ?>
      <script>alert("<?= htmlspecialchars($erreur, ENT_QUOTES) ?>");</script>
    <?php endif; ?>
  </body>
</html>