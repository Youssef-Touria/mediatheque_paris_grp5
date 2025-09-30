<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Erreur - <?= APP_NAME ?></title>
	<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
	<link rel="stylesheet" href="<?= url('assets/css/error.css') ?>">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
	<main class="error-page">
		<!-- <div class="error-content"> -->
			<h1>505</h1>
			<p>Une erreur interne est survenue. Veuillez réessayer plus tard.</p>
			<div class="error-actions">
				<a href="<?= url() ?>" class="btn btn-primary">
					<i class="fas fa-home"></i>
					Retour à l'accueil
				</a>
				<button onclick="history.back()" class="btn btn-secondary">
					<i class="fas fa-arrow-left"></i>
					Page précédente
				</button>
			</div>
		</div>
	</main>
</body>
</html> 