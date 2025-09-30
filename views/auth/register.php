<div class="auth-container">
	<div class="auth-card">
		<div class="auth-header">
			<h1><?= esc($title) ?></h1>
			<p>Créez votre compte</p>
		</div>

		<form method="POST" class="auth-form">
			<input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

			<div class="form-group">
				<label for="nom">Nom</label>
				<input type="text" id="nom" name="nom" required
				value="<?= esc(post('nom', '')) ?>"
				placeholder="Votre nom">
			</div>

			<div class="form-group">
				<label for="prenom">Prénom</label>
				<input type="text" id="prenom" name="prenom" required
				value="<?= esc(post('prenom', '')) ?>"
				placeholder="Votre prénom">
			</div>

			<div class="form-group">
				<label for="email">Adresse email</label>
				<input type="email" id="email" name="email" required
				value="<?= esc(post('email', '')) ?>"
				placeholder="votre@email.com">
			</div>

			<div class="form-group">
				<label for="password">Mot de passe</label>
				<input type="password" id="password" name="password" required
				placeholder="Au moins 8 caractères">
			</div>

			<div class="form-group">
				<label for="confirm_password">Confirmer le mot de passe</label>
				<input type="password" id="confirm_password" name="confirm_password" required
				placeholder="Confirmez votre mot de passe">
			</div>

			<button type="submit" class="btn btn-primary btn-full">
				<i class="fas fa-user-plus"></i>
				S'inscrire
			</button>
		</form>

		<div class="auth-footer">
			<p>Déjà un compte ?
				<a href="<?= url('auth/login') ?>">Se connecter</a>
			</p>
		</div>
	</div>
</div>