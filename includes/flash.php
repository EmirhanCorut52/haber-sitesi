<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function set_flash(string $type, string $message): void
{
    if (!isset($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        $_SESSION['flash'] = [];
    }
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function get_flash(): array
{
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

function render_flash(): void
{
    $items = get_flash();
    foreach ($items as $it) {
        $type = $it['type'] ?? 'info';
        $msg = $it['message'] ?? '';
        $class = match ($type) {
            'success' => 'alert-success',
            'error', 'danger' => 'alert-danger',
            'warning' => 'alert-warning',
            default => 'alert-info',
        };
        echo '<div class="container my-3"><div class="alert ' . $class . '" role="alert">' . htmlspecialchars($msg) . '</div></div>';
    }
}

?>
