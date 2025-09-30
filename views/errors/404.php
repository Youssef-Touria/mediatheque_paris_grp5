<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Page non trouvée - <?= APP_NAME ?></title>
	<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
	<link rel="stylesheet" href="<?= url('assets/css/error.css') ?>">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
	<main class="error-page">
		<!-- <div class="error-content"> -->
			<h1>404</h1>
			<p>Page non trouvée</p>
			<p>Désolé, la page que vous recherchez n'existe pas ou a été déplacée.</p>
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