<!DOCTYPE html>
<html lang="fr">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?= isset($title) ? esc($title) . ' - ' . APP_NAME : APP_NAME ?></title>

<!-- CSS global -->
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">

<!-- CSS spécifique aux pages -->
<link rel="stylesheet" href="<?= url('assets/css/auth.css') ?>">

<!-- Font Awesome pour les icônes -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
	
	<div class="auth-container">
		<div class="auth-card">
			<div class="auth-header">
				<h1><?= esc($title) ?></h1>
			</div>
			<!-- Flash messages -->
			<?php if (!empty($_SESSION['flash_messages'])): ?>
				<div class="flash-messages alert">
					<?php foreach ($_SESSION['flash_messages'] as $type => $messages): ?>
						<?php foreach ($messages as $key => $message): ?>

							<div class="flash <?= $type ?>"><?= esc($message) ?></div>
						<?php endforeach; ?>
					<?php endforeach; ?>
					<?php unset($_SESSION['flash_messages']); ?>
				</div>
			<?php endif; ?>
			<form method="POST" class="auth-form" action="<?= url('/auth/login', $admin) ?>">
				<input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
				
				<div class="form-group">
					<label for="email">Adresse email</label>
					<input type="email" id="email" name="email" required
					value="<?= esc(post('email', '')) ?>"
					placeholder="votre@email.com">
				</div>
				
				<div class="form-group">
					<label for="password">Mot de passe</label>
					<input type="password" id="password" name="password" required
					placeholder="Votre mot de passe">
				</div>
				
				<button type="submit" class="btn btn-primary btn-full">
					<i class="fas fa-sign-in-alt"></i>
					Se connecter
				</button>
			</form>
		</div>
	</div>
	<script src="<?= url('assets/js/app.js') ?>"></script>
</body>