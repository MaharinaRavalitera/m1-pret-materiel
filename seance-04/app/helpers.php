<?php
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'text-bg-success',
        'Prêté'      => 'text-bg-warning',
        default      => 'text-bg-danger',
    };
}

function url(string $chemin = '/'): string
{
    return '/' . ltrim($chemin, '/');
}

// Utilisée par layout.php pour le lien actif
function chemin_courant(): string
{
    return (new App\Core\Request())->chemin();
}

function flash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function lire_flash(): ?string
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}
