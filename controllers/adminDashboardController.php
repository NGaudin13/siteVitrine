<?php
// ===================== CONTROLEUR : controllers/AdminDashboardController.php =====================

require_once PATH_ENTITY  . 'User.php';
require_once PATH_MODELS  . 'UserModel.php';

class AdminDashboardController
{
    private UserModel $userModel;

    public function __construct(PDO $pdo)
    {
        $this->userModel = new UserModel($pdo);
    }

    /**
     * Dashboard admin – paramètres généraux du site
     * Prépare les données et les RETOURNE (aucun affichage ici)
     */
    public function index(): array
    {
        // ⚠️ MVP : admin hardcodé
        // plus tard => $_SESSION['user_id']
        $adminId = 1;

        $errors       = [];
        $flashSuccess = null;

        // =========================
        // 1) Charger l'admin
        // =========================
        $admin = $this->userModel->find($adminId);

        if (!$admin) {
            http_response_code(404);
            echo 'Utilisateur admin introuvable';
            return [];
        }

        // =========================
        // 2) Traitement POST
        // =========================
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Hydratation via setters
            $admin
                ->setCompanyName(trim($_POST['company_name'] ?? ''))
                ->setEmail(trim($_POST['email'] ?? ''))
                ->setPhone(trim($_POST['phone'] ?? ''))
                ->setOpeningHours(trim($_POST['opening_hours'] ?? ''))
                ->setResponseDelay(trim($_POST['response_delay'] ?? ''))
                ->setLinkedinUrl($_POST['linkedin_url'] ?? '')
                ->setAddress(trim($_POST['address'] ?? ''));

            // =========================
            // 3) Validation minimale
            // =========================
            if ($admin->getCompanyName() === '') {
                $errors['company_name'] = "Le nom de l’entreprise est obligatoire.";
            } elseif (mb_strlen($admin->getCompanyName()) > 150) {
                $errors['company_name'] = "Nom trop long (150 caractères max).";
            }

            if (
                $admin->getEmail() === '' ||
                !filter_var($admin->getEmail(), FILTER_VALIDATE_EMAIL)
            ) {
                $errors['email'] = "Adresse email invalide.";
            }

            // Lien LinkedIn : vide (= pas d'icône) OU lien https://...linkedin.com
            $linkedin = $admin->getLinkedinUrl();

            if ($linkedin !== null) {
                $host = strtolower((string) parse_url($linkedin, PHP_URL_HOST));

                if (mb_strlen($linkedin) > 255) {
                    $errors['linkedin_url'] = "Lien trop long (255 caractères max).";
                } elseif (!str_starts_with($linkedin, 'https://') || !filter_var($linkedin, FILTER_VALIDATE_URL)) {
                    $errors['linkedin_url'] = "Le lien doit être une adresse complète commençant par https://";
                } elseif ($host !== 'linkedin.com' && !str_ends_with($host, '.linkedin.com')) {
                    $errors['linkedin_url'] = "Le lien doit pointer vers linkedin.com.";
                }
            }

            // =========================
            // 4) Sauvegarde
            // =========================
            if (empty($errors)) {
                $this->userModel->save($admin);
                $flashSuccess = "Modifications enregistrées avec succès.";
            }
        }

        // =========================
        // 5) Données envoyées à la vue
        // =========================
        return [
            'admin'        => $admin,
            'errors'       => $errors,
            'flashSuccess' => $flashSuccess,
        ];
    }
}