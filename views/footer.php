<?php
// =========================================================
// FICHIER : siteVitrine/views/footer.php
// =========================================================

// Variables fournies par le contrôleur qui inclut cette vue
// (déclarées ici pour VS Code / Intelephense).
/** @var User|null $siteUser */

    // Footer
?>

</main>
<!-- ================= FOOTER ================= -->
<div class="container-fluid bg-dark text-body footer mt-5 pt-3 px-0">
    <div class="container py-5">
        <div class="row g-5">

            <!-- Adresse / Contact -->
            <div class="col-lg-3 col-md-6">
                <h3 class="text-light mb-4">Adresse</h3>

                <p class="mb-2 d-flex align-items-start">
                    <i class="fa fa-map-marker-alt text-primary fa-fw flex-shrink-0 me-3"></i>
                    <span><?= nl2br(htmlspecialchars($siteUser->getAddress() ?? '')) ?></span>
                </p>

                <?php if (!empty($siteUser?->getPhone())): ?>
                    <p class="mb-2">
                        <i class="fa fa-phone-alt text-primary fa-fw flex-shrink-0 me-3"></i>
                        <a class="text-reset"
                        href="tel:<?= preg_replace('/\s+/', '', $siteUser->getPhone()) ?>">
                            <?= htmlspecialchars($siteUser->getPhone()) ?>
                        </a>
                    </p>
                <?php endif; ?>

                <?php if (!empty($siteUser?->getEmail())): ?>
                    <p class="mb-2">
                        <i class="fa fa-envelope text-primary fa-fw flex-shrink-0 me-3"></i>
                        <a class="text-reset"
                        href="mailto:<?= htmlspecialchars($siteUser->getEmail()) ?>">
                            <?= htmlspecialchars($siteUser->getEmail()) ?>
                        </a>
                    </p>
                <?php endif; ?>

                <?php if ($siteUser?->hasLinkedin()): ?>
                    <div class="d-flex pt-2">
                        <a class="btn btn-square btn-outline-body me-0"
                           href="<?= htmlspecialchars($siteUser->getLinkedinUrl()) ?>"
                           target="_blank" rel="noopener noreferrer"
                           aria-label="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Services -->
            <div class="col-lg-3 col-md-6">
                <h3 class="text-light mb-4">Services</h3>

                <a class="btn btn-link" href="index.php?page=service#service_1">
                    Modélisation de maquette numérique
                </a>

                <a class="btn btn-link" href="index.php?page=service#service_2">
                    Production de pièces graphiques
                </a>

                <a class="btn btn-link" href="index.php?page=service#service_3">
                    Processus BIM collaboratifs
                </a>

                <a class="btn btn-link" href="index.php?page=service#service_4">
                    Optimisation & DOE BIM
                </a>
            </div>

            <!-- Liens utiles -->
            <div class="col-lg-3 col-md-6">
                <h3 class="text-light mb-4">Liens utiles</h3>

                <a class="btn btn-link" href="index.php?page=presentation">À propos</a>
                <a class="btn btn-link" href="index.php?page=contact">Contact</a>
                <a class="btn btn-link" href="index.php?page=service">Nos services</a>
                <a class="btn btn-link" href="index.php?page=conditions">Conditions générales</a>
                <a class="btn btn-link" href="index.php?page=confidentialite">Confidentialité</a>
                <a class="btn btn-link" href="index.php?page=mentions">Mentions légales</a>
            </div>

            <!-- Call To Action -->
            <div class="col-lg-3 col-md-6">
                <h3 class="text-light mb-4">Contactez-nous</h3>

                <p class="mb-3">
                    Vous pouvez nous contacter directement par téléphone.
                </p>

                <?php if (!empty($siteUser?->getPhone())): ?>
                    <a
                        href="tel:<?= preg_replace('/\s+/', '', $siteUser->getPhone()) ?>"
                        class="btn btn-success py-2 px-4"
                        aria-label="Appeler <?= htmlspecialchars($siteUser->getCompanyName() ?? 'nous joindre') ?>"
                    >
                        <i class="fa fa-phone-alt me-2"></i>
                        Nous joindre
                    </a>
                <?php endif; ?>

            </div>

        </div>
    </div>

    <!-- Copyright -->
    <div class="container-fluid copyright">
        <div class="container">
            <div class="row">
                <div class="text-center text-md-center mb-3">
                    © <?= date('Y') ?> <?= htmlspecialchars($siteUser?->getCompanyName() ?: 'OFLABIM', ENT_QUOTES, 'UTF-8') ?> —
                    <a href="index.php?page=mentions" class="text-decoration-none text-light">Mentions légales</a>
                    — Site réalisé par NBsolutions
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================= JS ================= -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="assets/scripts/services-swiper.js"></script>

</body>
</html>