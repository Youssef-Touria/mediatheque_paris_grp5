<?php
// Variables attendues :
// $user (obj/array): id, firstname, lastname, email, avatar_url, created_at, role
// $loans (array): emprunts en cours => id, media_id, titre, cover_url, due_date (Y-m-d), days_left (int), late (bool)
// $history (array): emprunts rendus => titre, cover_url, borrowed_at, returned_at
// $stats (array): total_loans, active_loans, returned_loans
// $page_hist (int), $total_pages_hist (int) pour la pagination de l'historique (optionnel)
$title = 'Mon profil';
ob_start();
?>

<div class="container py-4">
	<h1 class="h3 mb-4">Mon profil</h1>

	<div class="row g-4">
		<!-- Colonne profil -->
		<div class="col-12 col-lg-4">
			<div class="card shadow-sm">
				<div class="card-body">
					<div class="d-flex align-items-center gap-3">
						<div class="ratio ratio-1x1 rounded-circle overflow-hidden bg-light" style="width:96px;">
							<img
								src="<?= htmlspecialchars($user['avatar_url'] ?? '/assets/images/avatar-default.png') ?>"
								class="w-100 h-100 object-fit-cover" alt="Avatar">
						</div>
						<div>
							<h2 class="h5 mb-1"><?= htmlspecialchars(($user['firstname'] ?? '') . ' ' . ($user['lastname'] ?? '')) ?></h2>
							<p class="mb-0 text-muted small"><?= htmlspecialchars($user['email'] ?? '') ?></p>
							<?php if (!empty($user['role'])): ?>
								<span class="badge bg-secondary mt-1 text-uppercase"><?= htmlspecialchars($user['role']) ?></span>
							<?php endif; ?>
						</div>
					</div>

					<!-- Stats -->
					<div class="d-flex justify-content-between text-center mt-3 border rounded py-2">
						<div>
							<div class="fw-bold"><?= (int)($stats['active_loans'] ?? 0) ?></div>
							<div class="text-muted small">Emprunts actifs</div>
						</div>
						<div class="vr"></div>
						<div>
							<div class="fw-bold"><?= (int)($stats['returned_loans'] ?? 0) ?></div>
							<div class="text-muted small">Rendus</div>
						</div>
						<div class="vr"></div>
						<div>
							<div class="fw-bold"><?= (int)($stats['total_loans'] ?? 0) ?></div>
							<div class="text-muted small">Total</div>
						</div>
					</div>

					<!-- Upload avatar -->
					<hr>
					<form method="post" action="<?= url('profile/avatar') ?>" enctype="multipart/form-data" class="vstack gap-2">
						<label class="form-label">Photo de profil (JPG/PNG/GIF ≤ 2 Mo)</label>
						<input class="form-control" type="file" name="avatar" accept=".jpg,.jpeg,.png,.gif" onchange="previewAvatar(event)">
						<div id="avatarPreview" class="mt-2 d-none">
							<div class="ratio ratio-1x1" style="max-width:120px;">
								<img class="rounded object-fit-cover w-100 h-100" alt="Aperçu avatar">
							</div>
						</div>
						<button class="btn btn-primary btn-sm mt-1">Mettre à jour l’avatar</button>
					</form>

					<!-- Infos compte (readonly ici, à toi de brancher si édition complète) -->
					<hr>
					<div class="small text-muted">
						Membre depuis le
						<?= !empty($user['created_at']) ? date('d/m/Y', strtotime($user['created_at'])) : '—' ?>
					</div>
				</div>
			</div>
		</div>

		<!-- Colonne contenu -->
		<div class="col-12 col-lg-8">
			<!-- Préférences & mot de passe -->
			<div class="card shadow-sm mb-4">
				<div class="card-body">
					<h2 class="h5 mb-3">Paramètres</h2>
					<div class="row g-3">
						<div class="col-12 col-md-6">
							<form method="post" action="<?= url('profile/preferences') ?>" class="vstack gap-2">
								<label class="form-label">Langue</label>
								<select name="lang" class="form-select">
									<option value="fr" selected>Français</option>
									<option value="en">English</option>
								</select>

								<label class="form-label mt-2">Notifications e-mail</label>
								<div class="form-check">
									<input class="form-check-input" type="checkbox" name="notif_due" id="notif_due" checked>
									<label class="form-check-label" for="notif_due">Rappel avant la date de retour</label>
								</div>
								<button class="btn btn-outline-primary btn-sm mt-2">Enregistrer</button>
							</form>
						</div>

						<div class="col-12 col-md-6">
							<form method="post" action="<?= url('profile/password') ?>" class="vstack gap-2">
								<label class="form-label">Changer le mot de passe</label>
								<input type="password" name="current_password" class="form-control" placeholder="Mot de passe actuel">
								<input type="password" name="new_password" class="form-control" placeholder="Nouveau mot de passe">
								<input type="password" name="new_password_confirm" class="form-control" placeholder="Confirmer le nouveau">
								<button class="btn btn-outline-secondary btn-sm mt-2">Mettre à jour</button>
							</form>
						</div>
					</div>
				</div>
			</div>

			<!-- Emprunts en cours -->
			<div class="card shadow-sm mb-4">
				<div class="card-body">
					<h2 class="h5 mb-3">Mes emprunts en cours</h2>

					<?php if (empty($loans)): ?>
						<p class="text-muted mb-0">Aucun emprunt en cours.</p>
					<?php else: ?>
						<div class="row row-cols-1 row-cols-md-2 g-3">
							<?php foreach ($loans as $l): ?>
								<div class="col">
									<div class="card h-100 border">
										<div class="row g-0 h-100">
											<div class="col-4">
												<div class="ratio ratio-3x4 h-100">
													<img src="<?= htmlspecialchars($l['cover_url'] ?? '/uploads/covers/default.jpg') ?>"
														class="rounded-start object-fit-cover" alt="Couverture">
												</div>
											</div>
											<div class="col-8">
												<div class="card-body">
													<h3 class="fs-6 mb-1 text-truncate"><?= htmlspecialchars($l['titre']) ?></h3>
													<div class="small text-muted mb-2">
														Retour prévu :
														<strong><?= date('d/m/Y', strtotime($l['due_date'])) ?></strong>
													</div>

													<?php if (!empty($l['late'])): ?>
														<span class="badge text-bg-danger me-2">En retard</span>
													<?php else: ?>
														<span class="badge text-bg-success me-2">
															<?= (int)($l['days_left'] ?? 0) ?> j restants
														</span>
													<?php endif; ?>

													<div class="mt-2">
														<a class="btn btn-sm btn-outline-primary"
															href="<?= url('media/details/' . (int)$l['media_id']) ?>">
															Voir le média
														</a>
														<!-- Bouton rendre (si une action existe côté contrôleur) -->
														<form method="post" action="<?= url('borrow/return') ?>" class="d-inline">
															<input type="hidden" name="loan_id" value="<?= (int)$l['id'] ?>">
															<button class="btn btn-sm btn-primary">Marquer comme rendu</button>
														</form>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<!-- Historique -->
			<div class="card shadow-sm">
				<div class="card-body">
					<h2 class="h5 mb-3">Historique</h2>

					<?php if (empty($history)): ?>
						<p class="text-muted mb-0">Aucun emprunt rendu pour le moment.</p>
					<?php else: ?>
						<div class="table-responsive">
							<table class="table align-middle">
								<thead>
									<tr>
										<th style="width:72px;"></th>
										<th>Titre</th>
										<th class="text-nowrap">Emprunté le</th>
										<th class="text-nowrap">Rendu le</th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ($history as $h): ?>
										<tr>
											<td>
												<div class="ratio ratio-3x4" style="width:48px;">
													<img src="<?= htmlspecialchars($h['cover_url'] ?? '/uploads/covers/default.jpg') ?>"
														class="rounded object-fit-cover" alt="">
												</div>
											</td>
											<td class="text-truncate">
												<a class="link-body-emphasis text-decoration-none"
													href="<?= url('media/details/' . (int)($h['media_id'] ?? 0)) ?>">
													<?= htmlspecialchars($h['titre'] ?? '') ?>
												</a>
												<?php if (!empty($h['type'])): ?>
													<div class="small text-muted"><?= htmlspecialchars($h['type']) ?></div>
												<?php endif; ?>
											</td>
											<td class="text-nowrap"><?= !empty($h['borrowed_at']) ? date('d/m/Y', strtotime($h['borrowed_at'])) : '—' ?></td>
											<td class="text-nowrap"><?= !empty($h['returned_at']) ? date('d/m/Y', strtotime($h['returned_at'])) : '—' ?></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>

						<!-- Pagination historique (optionnelle) -->
						<?php if (!empty($total_pages_hist) && $total_pages_hist > 1): ?>
							<nav aria-label="Pagination historique">
								<ul class="pagination justify-content-center">
									<li class="page-item <?= ($page_hist ?? 1) <= 1 ? 'disabled' : '' ?>">
										<a class="page-link"
											href="<?= url('profile') . '?' . http_build_query(array_merge($_GET, ['ph' => max(1, ($page_hist ?? 1) - 1)])) ?>">
											« Précédent
										</a>
									</li>
									<li class="page-item disabled">
										<span class="page-link">Page <?= (int)($page_hist ?? 1) ?> / <?= (int)$total_pages_hist ?></span>
									</li>
									<li class="page-item <?= ($page_hist ?? 1) >= $total_pages_hist ? 'disabled' : '' ?>">
										<a class="page-link"
											href="<?= url('profile') . '?' . http_build_query(array_merge($_GET, ['ph' => min($total_pages_hist, ($page_hist ?? 1) + 1)])) ?>">
											Suivant »
										</a>
									</li>
								</ul>
							</nav>
						<?php endif; ?>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	function previewAvatar(e) {
		const input = e.target;
		const wrap = document.getElementById('avatarPreview');
		const img = wrap?.querySelector('img');
		if (input.files && input.files[0] && img) {
			const reader = new FileReader();
			reader.onload = evt => {
				img.src = evt.target.result;
				wrap.classList.remove('d-none');
			};
			reader.readAsDataURL(input.files[0]);
		}
	}
</script>

<?php $content = ob_get_clean(); ?>