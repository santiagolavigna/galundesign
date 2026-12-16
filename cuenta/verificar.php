<?php
declare(strict_types=1);

require __DIR__ . '/../includes/init.php';
require __DIR__ . '/../includes/public_page.php';

$error = '';
$done = false;
$resent = false;
$token = (string) ($_GET['token'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();
    $error = resend_buyer_verification(trim((string) ($_POST['email'] ?? '')));
    $resent = $error === '';
} elseif ($token !== '') {
    $error = confirm_buyer_token($token);
    $done = $error === '';
}

public_head('Activar cuenta', 1);
if ($error !== '') {
    public_note($error, true);
}
if ($done) {
    public_note('La cuenta quedó activada. Ya podés iniciar sesión.');
    echo '<p><a class="btn" href="login">Iniciar sesión</a></p>';
} elseif ($resent) {
    public_note('Si hay una cuenta sin activar con ese correo, te enviamos otro enlace.');
} else {
?>
<form class="stack account" method="post">
    <h1 class="account__title">Activar cuenta</h1>
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <label>Email <input type="email" name="email" required autocomplete="username" value="<?= e((string) ($_POST['email'] ?? '')) ?>"></label>
    <button class="btn" type="submit">Reenviar enlace</button>
</form>
<?php
}
public_foot();
