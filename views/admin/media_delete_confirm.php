
<div class="confirm-delete">
    <h1>Confirmer la suppression</h1>

    <p>Voulez-vous vraiment supprimer le média <strong><?= esc($media['title']) ?></strong> ?</p>

    <form action="<?= url('admin/delete_media', true) ?>" method="POST">
        <input type="hidden" name="csrf_token" value="<?= esc($csrf) ?>">
        <input type="hidden" name="media_id" value="<?= $media['id'] ?>">
        
        <button type="submit" class="btn-action danger">Oui, supprimer</button>
        <a href="<?= url('admin/medias', true) ?>" class="btn-action">Annuler</a>
    </form>
</div>
