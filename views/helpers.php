<?php

// Helpers functions pour les vues
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Traductions
$translations = [
    'en' => [
        'dashboard' => 'Dashboard',
        'reclamations' => 'Reclamations',
        'filters' => 'FILTERS',
        'pending' => 'Pending',
        'in_progress' => 'In Progress',
        'resolved' => 'Resolved',
        'main_navigation' => 'MAIN NAVIGATION',
        'search_placeholder' => 'Enter keywords',
        'english' => 'English',
        'french' => 'French',
        'inbox' => 'Inbox',
        'account' => 'Account',
        'settings' => 'Settings',
        'logout' => 'Logout',
        'all_reclamations' => 'All Reclamations',
        'my_reclamations' => 'My Reclamations',
        'new_reclamation' => 'New Reclamation',
        'all_sections' => 'All sections',
        'all_statuses' => 'All statuses',
        'clear_filters' => 'Clear',
        'status' => 'Status',
        'title' => 'Title',
        'section' => 'Section',
        'user' => 'User',
        'date' => 'Date',
        'actions' => 'Actions',
        'no_reclamations' => 'No reclamations found.',
        'view' => 'View',
        'edit' => 'Edit',
        'delete' => 'Delete',
        'hide' => 'Hide',
        'show' => 'Show',
        'are_you_sure' => 'Are you sure?',
        'submit' => 'Submit',
        'cancel' => 'Cancel',
        'description' => 'Description',
    ],
    'fr' => [
        'dashboard' => 'Tableau de bord',
        'reclamations' => 'Réclamations',
        'filters' => 'FILTRES',
        'pending' => 'En attente',
        'in_progress' => 'En cours',
        'resolved' => 'Résolu',
        'main_navigation' => 'NAVIGATION PRINCIPALE',
        'search_placeholder' => 'Entrez des mots-clés',
        'english' => 'Anglais',
        'french' => 'Français',
        'inbox' => 'Boîte de réception',
        'account' => 'Compte',
        'settings' => 'Paramètres',
        'logout' => 'Déconnexion',
        'all_reclamations' => 'Toutes les réclamations',
        'my_reclamations' => 'Mes réclamations',
        'new_reclamation' => 'Nouvelle réclamation',
        'all_sections' => 'Toutes les sections',
        'all_statuses' => 'Tous les statuts',
        'clear_filters' => 'Effacer',
        'status' => 'Statut',
        'title' => 'Titre',
        'section' => 'Section',
        'user' => 'Utilisateur',
        'date' => 'Date',
        'actions' => 'Actions',
        'no_reclamations' => 'Aucune réclamation trouvée.',
        'view' => 'Voir',
        'edit' => 'Modifier',
        'delete' => 'Supprimer',
        'hide' => 'Cacher',
        'show' => 'Afficher',
        'are_you_sure' => 'Êtes-vous sûr ?',
        'submit' => 'Soumettre',
        'cancel' => 'Annuler',
        'description' => 'Description',
    ]
];

function base_path(): string
{
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '/prjt/index.php';
    $requestUri = $_SERVER['REQUEST_URI'] ?? '';
    
    $parsedUri = parse_url($requestUri, PHP_URL_PATH);
    
    if (strpos($parsedUri, '/prjt') === 0) {
        return '/prjt';
    }
    
    $basePath = dirname($scriptName);
    if ($basePath === '/' || $basePath === '.') {
        return '';
    }
    
    return $basePath;
}

function asset(string $path): string
{
    // Handle uploads path
    if (strpos($path, 'uploads/') === 0) {
        return base_path() . '/views/' . ltrim($path, '/');
    }
    // All assets are in views/assets/ to comply with MVC folder structure
    return base_path() . '/views/assets/' . ltrim($path, '/');
}

function url(string $path = ''): string
{
    return base_path() . '/index.php/' . ltrim($path, '/');
}

function __(string $key): string
{
    global $translations;
    $lang = $_SESSION['lang'] ?? 'en';
    
    if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'fr'])) {
        $lang = $_GET['lang'];
        $_SESSION['lang'] = $lang;
    }
    
    return $translations[$lang][$key] ?? $key;
}

/**
 * Send email using PHPMailer with Gmail SMTP
 * 
 * @param string $to Recipient email address
 * @param string $subject Email subject
 * @param string $body Email body (plain text or HTML)
 * @param bool $isHtml Whether the body is HTML (default: false)
 * @return bool Success status
 */
function send_email(string $to, string $subject, string $body, bool $isHtml = false): bool
{
    // Load PHPMailer
    require_once __DIR__ . '/../models/libraries/PHPMailer/PHPMailer.php';
    require_once __DIR__ . '/../models/libraries/PHPMailer/SMTP.php';
    require_once __DIR__ . '/../models/libraries/PHPMailer/Exception.php';
    
    // Load email configuration
    $config = require __DIR__ . '/../models/config/email.php';
    
    // Check if SMTP password is configured
    if (empty($config['smtp_password'])) {
        error_log('Email Error: SMTP password not configured in config/email.php');
        return false;
    }
    
    try {
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        
        // Server settings
        $mail->isSMTP();
        $mail->Host = $config['smtp_host'];
        $mail->SMTPAuth = true;
        $mail->Username = $config['smtp_username'];
        $mail->Password = $config['smtp_password'];
        $mail->SMTPSecure = $config['smtp_encryption'];
        $mail->Port = $config['smtp_port'];
        $mail->CharSet = 'UTF-8';
        
        // Recipients
        $mail->setFrom($config['from_email'], $config['from_name']);
        $mail->addAddress($to);
        
        // Content
        $mail->isHTML($isHtml);
        $mail->Subject = $subject;
        $mail->Body = $body;
        
        if ($isHtml) {
            // Generate plain text version from HTML
            $mail->AltBody = strip_tags($body);
        }
        
        // Send email
        $mail->send();
        return true;
        
    } catch (Exception $e) {
        error_log("Email Error: {$mail->ErrorInfo}");
        return false;
    }
}

