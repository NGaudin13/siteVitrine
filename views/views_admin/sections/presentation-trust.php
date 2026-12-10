<?php
// =========================================================
// FICHIER : siteVitrine/views/views_admin/sections/presentation-trust.php
// Section "Ils nous font confiance" : logos ajoutables / supprimables.
// =========================================================

// Variables fournies par le contrôleur qui inclut cette vue
// (déclarées ici pour VS Code / Intelephense).
/** @var array<string, ContentBlock> $blocks */
/** @var string                      $selectedSlug */

$b   = $blocks ?? [];
$MAX = 12;

$h = fn($s): string => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');

$title = isset($b['title']) ? (string) ($b['title']->getText() ?? '') : '';
$intro = isset($b['intro']) ? (string) ($b['intro']->getText() ?? '') : '';

// Logos existants : logo_1_img, logo_2_img…
$logos = [];
for ($i = 1; $i <= $MAX; $i++) {
    $blk = $b["logo_{$i}_img"] ?? null;
    if (!$blk) {
        continue;
    }
    $src = (string) ($blk->getSrc() ?? '');
    $alt = (string) ($blk->getAlt() ?? '');
    if ($src === '' && $alt === '') {
        continue;
    }
    $logos[] = ['src' => $src, 'alt' => $alt];
}
?>

<form method="post"
      enctype="multipart/form-data"
      action="index.php?page=adminPresentation&section=<?= urlencode($selectedSlug) ?>"
      class="row g-4">

    <input type="hidden" name="section_slug" value="<?= $h($selectedSlug) ?>">

    <?= csrf_field() ?>

    <div class="col-12">
        <div class="p-3 border rounded-3 bg-white">
            <div class="row g-3">
                <div class="col-md-5">
                    <label class="form-label">Titre</label>
                    <input type="text" class="form-control" name="title" value="<?= $h($title) ?>" required>
                </div>
                <div class="col-md-7">
                    <label class="form-label">Phrase sous le titre (facultatif)</label>
                    <input type="text" class="form-control" name="intro" value="<?= $h($intro) ?>">
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="p-3 border rounded-3 bg-white">

            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap mb-2">
                <div>
                    <div class="h6 mb-1">Logos</div>
                    <div class="text-muted small">
                        Maximum <strong><?= (int) $MAX ?></strong> logos. Image JPG, PNG ou WEBP, de préférence
                        <strong>bien recadrée sur le logo</strong> (peu de blanc autour). Ordre réglable avec ↑ ↓.
                    </div>
                </div>

                <button type="button" class="btn btn-outline-primary btn-sm" id="btnAddLogo">
                    + Ajouter un logo
                </button>
            </div>

            <div class="list-group" id="logosList">
                <?php foreach ($logos as $n => $logo): $i = $n + 1; ?>
                    <div class="list-group-item logo-item" data-i="<?= $i ?>">
                        <div class="d-flex align-items-center gap-3 flex-wrap">

                            <div class="d-flex flex-column gap-1">
                                <button type="button" class="btn btn-outline-secondary btn-sm js-move-up" title="Monter">↑</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm js-move-down" title="Descendre">↓</button>
                            </div>

                            <div class="border rounded-3 bg-white d-flex align-items-center justify-content-center p-2"
                                 style="width:150px; height:80px;">
                                <?php if ($logo['src'] !== ''): ?>
                                    <img src="<?= $h($logo['src']) ?>" alt="<?= $h($logo['alt']) ?>"
                                         style="max-width:100%; max-height:100%; object-fit:contain;">
                                <?php endif; ?>
                            </div>

                            <div class="flex-grow-1" style="min-width:220px;">
                                <label class="form-label mb-1">Nom de l’entreprise</label>
                                <input type="text" class="form-control mb-2"
                                       name="logos[<?= $i ?>][alt]" value="<?= $h($logo['alt']) ?>" required>

                                <input type="hidden" name="logos[<?= $i ?>][image_src]" value="<?= $h($logo['src']) ?>">
                                <label class="form-label mb-1 small text-muted">Remplacer le logo (facultatif)</label>
                                <input type="file" class="form-control form-control-sm"
                                       name="logos[<?= $i ?>][image_file]" accept="image/jpeg,image/png,image/webp">
                            </div>

                            <button type="button" class="btn btn-outline-danger btn-sm js-remove-row">Supprimer</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="text-muted small mt-2" id="logosEmpty" <?= empty($logos) ? '' : 'hidden' ?>>
                Aucun logo. Cliquez sur « + Ajouter un logo » (si la liste reste vide, la rubrique est masquée sur le site).
            </div>

        </div>
    </div>

    <div class="col-12 pt-2">
        <button class="btn btn-primary">Enregistrer</button>
        <a href="index.php?page=presentation" class="btn btn-outline-dark ms-2" target="_blank">Voir côté site</a>
    </div>
</form>

<script>
(function () {
  const MAX = <?= (int) $MAX ?>;
  const list = document.getElementById('logosList');
  const empty = document.getElementById('logosEmpty');

  function refreshEmpty() {
    empty.hidden = list.querySelectorAll('.logo-item').length > 0;
  }

  document.addEventListener('click', function (e) {
    const up = e.target.closest('.js-move-up');
    const down = e.target.closest('.js-move-down');
    const remove = e.target.closest('.js-remove-row');

    if (remove) {
      remove.closest('.logo-item')?.remove();
      refreshEmpty();
    } else if (up) {
      const item = up.closest('.logo-item');
      const prev = item?.previousElementSibling;
      if (item && prev) list.insertBefore(item, prev);
    } else if (down) {
      const item = down.closest('.logo-item');
      const next = item?.nextElementSibling;
      if (item && next) list.insertBefore(next, item);
    }
  });

  document.getElementById('btnAddLogo')?.addEventListener('click', function () {
    if (list.querySelectorAll('.logo-item').length >= MAX) {
      alert('Limite atteinte : ' + MAX + ' logos maximum.');
      return;
    }

    // plus petit numéro libre (les numéros ne servent qu'à relier les champs d'une même ligne)
    const used = new Set(Array.from(list.querySelectorAll('.logo-item')).map(el => parseInt(el.dataset.i, 10)));
    let i = 1;
    while (used.has(i)) i++;

    const div = document.createElement('div');
    div.className = 'list-group-item logo-item';
    div.dataset.i = String(i);
    div.innerHTML = `
      <div class="d-flex align-items-center gap-3 flex-wrap">
        <div class="d-flex flex-column gap-1">
          <button type="button" class="btn btn-outline-secondary btn-sm js-move-up" title="Monter">↑</button>
          <button type="button" class="btn btn-outline-secondary btn-sm js-move-down" title="Descendre">↓</button>
        </div>
        <div class="flex-grow-1" style="min-width:220px;">
          <label class="form-label mb-1">Nom de l’entreprise</label>
          <input type="text" class="form-control mb-2" name="logos[${i}][alt]" required>
          <input type="hidden" name="logos[${i}][image_src]" value="">
          <label class="form-label mb-1 small text-muted">Logo (JPG, PNG ou WEBP)</label>
          <input type="file" class="form-control form-control-sm" name="logos[${i}][image_file]"
                 accept="image/jpeg,image/png,image/webp" required>
        </div>
        <button type="button" class="btn btn-outline-danger btn-sm js-remove-row">Supprimer</button>
      </div>`;
    list.appendChild(div);
    refreshEmpty();
  });
})();
</script>