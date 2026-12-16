<?php
declare(strict_types=1);

require __DIR__ . '/../includes/init.php';
require __DIR__ . '/../includes/public_page.php';

if (buyer_id() > 0) {
    header('Location: ' . site_url('cuenta/compras'));
    exit;
}

$error = '';
$sent = false;
$next = safe_next((string) ($_GET['next'] ?? $_POST['next'] ?? 'cuenta/compras'));
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();
    $password = (string) ($_POST['password'] ?? '');
    if (trim((string) ($_POST['fax_number'] ?? '')) !== '') {
        $ip = client_ip();
        if (signup_is_blocked($ip)) {
            $error = 'Demasiados intentos. Probá de nuevo en una hora.';
        } else {
            record_signup_attempt($ip);
            $sent = true;
        }
    } elseif ($password !== (string) ($_POST['password_again'] ?? '')) {
        $ip = client_ip();
        if (signup_is_blocked($ip)) {
            $error = 'Demasiados intentos. Probá de nuevo en una hora.';
        } else {
            record_signup_attempt($ip);
            $error = 'Las claves no coinciden.';
        }
    } else {
        $error = register_buyer(
            trim((string) ($_POST['name'] ?? '')),
            trim((string) ($_POST['email'] ?? '')),
            $password
        );
        $sent = $error === '';
    }
}

public_head('Crear cuenta', 1);
if ($error !== '') {
    public_note($error, true);
}
if ($sent) {
    public_note('Te enviamos un enlace para activar la cuenta. Revisá el correo. Vence en 24 horas.');
} else {
?>
<form class="stack account" method="post">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="next" value="<?= e($next) ?>">
    <h1 class="account__title">Crear cuenta</h1>
    <div class="account__trap" aria-hidden="true">
        <label>Fax <input type="text" name="fax_number" tabindex="-1" autocomplete="off" value=""></label>
    </div>
    <label>Nombre <input type="text" name="name" required value="<?= e((string) ($_POST['name'] ?? '')) ?>"></label>
    <label>Email <input type="email" name="email" required autocomplete="username" value="<?= e((string) ($_POST['email'] ?? '')) ?>"></label>
    <label>Clave <input type="password" name="password" required minlength="8" autocomplete="new-password"></label>
    <label>Repetir clave <input type="password" name="password_again" required minlength="8" autocomplete="new-password"></label>
    <button class="btn" type="submit">Crear cuenta</button>
</form>
<?php
}
?>
<p><a href="login?next=<?= e(rawurlencode($next)) ?>">Ya tengo cuenta</a></p>
<?php public_foot();
