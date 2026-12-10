<?php
// =========================================================
// FICHIER : siteVitrine/views/mentions.php
// Mentions légales (minimum légal : loi n° 2004-575 du 21 juin 2004, LCEN).
// Nom, adresse, email et téléphone viennent de l'admin (Paramètres généraux).
// Infos société : fiche societe.com d'OFLABIM (SIREN 989 065 263), 10/12/2026.
// =========================================================

/** @var User|null $siteUser */

$e = fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$entreprise = $siteUser?->getCompanyName() ?: 'OFLABIM';
$realisation = 'NBsolutions – Baptiste BERTRAND & Nicolas GAUDIN';
?>
<section class="py-5">
    <div class="container">

        <h1 class="display-6 fw-bold mb-4">Mentions légales</h1>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="p-4 p-lg-5 bg-white border rounded-4 shadow-sm">

                    <h2 class="h4 fw-bold mb-3">Éditeur du site</h2>
                    <ul class="list-unstyled text-muted mb-0">
                        <li class="mb-1"><strong>Raison sociale :</strong> <?= $e($entreprise) ?></li>
                        <li class="mb-1"><strong>Siège social :</strong> <?= $e($siteUser?->getAddress() ?? '') ?></li>
                        <li class="mb-1"><strong>SIRET :</strong> 989 065 263 00026 – RCS Paris</li>
                        <li class="mb-1"><strong>TVA intracommunautaire :</strong> FR42989065263</li>
                        <li class="mb-1"><strong>Téléphone :</strong> <?= $e($siteUser?->getPhone() ?? '') ?></li>
                        <li class="mb-1"><strong>Email :</strong> <?= $e($siteUser?->getEmail() ?? '') ?></li>
                        <li class="mb-1"><strong>Directeur de la publication :</strong> Smail SALMI, Président</li>
                    </ul>

                    <hr class="my-4">

                    <h2 class="h4 fw-bold mb-3">Hébergement</h2>
                    <ul class="list-unstyled text-muted mb-0">
                        <li class="mb-1"><strong>Hébergeur :</strong> LWS (Ligne Web Services), SAS – RCS Épinal 851 993 683</li>
                        <li class="mb-1"><strong>Adresse :</strong> 2 rue Jules Ferry, 88190 Golbey, France</li>
                        <li class="mb-1"><strong>Contact :</strong> www.lws.fr – +33 1 77 62 30 03</li>
                    </ul>

                </div>
            </div>

            <div class="col-lg-4">
                <div class="p-4 bg-light border rounded-4 h-100">
                    <h2 class="h5 fw-bold mb-3">Réalisation du site</h2>
                    <p class="text-muted mb-4"><?= $e($realisation) ?></p>

                    <h2 class="h5 fw-bold mb-3">Voir aussi</h2>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2"><a href="index.php?page=conditions">Conditions générales d’utilisation</a></li>
                        <li class="mb-2"><a href="index.php?page=confidentialite">Politique de confidentialité</a></li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</section>