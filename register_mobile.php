<?php
session_start();
require_once 'db.php';
require_once 'User.php';

$database = new Database(); $db = $database->getConnection(); $user = new User($db);

$errors = ['login' => '', 'password' => '', 'general' => ''];
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fio = trim($_POST['fio']); $phone = trim($_POST['phone']); $email = trim($_POST['email']);
    $login = trim($_POST['login']); $password = $_POST['password'];

    // Валидация по ТЗ прямо перед регистрацией для вывода точных подсказок
    if (!preg_match('/^[a-zA-Z0-9]{6,}$/', $login)) {
        $errors['login'] = "Минимум 6 символов, только латиница и цифры!";
    }
    if (strlen($password) < 8) {
        $errors['password'] = "Пароль должен быть не менее 8 символов!";
    }

    if (empty($errors['login']) && empty($errors['password'])) {
        $result = $user->register($fio, $phone, $email, $login, $password);
        if ($result === true) { $success = "Регистрация успешна! Войдите."; }
        else { $errors['general'] = $result; }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация — Мобильная версия</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .phone-wrapper { width: 390px; height: 844px; background: #fff; border-radius: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); border: 8px solid #222; overflow-y: auto; p-4; }
        .form-control-mobile { border-radius: 12px; padding: 10px 14px; background-color: #f8f9fa; }
    </style>
</head>
<body>

<div class="phone-wrapper p-4">
    <h3 class="fw-bold mb-3 text-center">Регистрация</h3>
    
    <?php if($success): ?> <div class="alert alert-success py-2 small"><?=$success?> <a href="login_mobile.php">Войти</a></div> <?php endif; ?>
    <?php if($errors['general']): ?> <div class="alert alert-danger py-2 small"><?=$errors['general']?></div> <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-2">
            <label class="form-label small fw-bold text-secondary mb-1">ФИО</label>
            <input type="text" name="fio" class="form-control form-control-mobile" required>
        </div>
        <div class="mb-2">
            <label class="form-label small fw-bold text-secondary mb-1">Телефон</label>
            <input type="text" name="phone" class="form-control form-control-mobile" required>
        </div>
        <div class="mb-2">
            <label class="form-label small fw-bold text-secondary mb-1">E-mail</label>
            <input type="email" name="email" class="form-control form-control-mobile" required>
        </div>
        
        <!-- Поле логина с подсказкой рядом -->
        <div class="mb-2">
            <label class="form-label small fw-bold text-secondary mb-1">Логин</label>
            <input type="text" name="login" class="form-control form-control-mobile <?=!empty($errors['login'])?'is-invalid':''?>" required>
            <?php if(!empty($errors['login'])): ?>
                <div class="invalid-feedback d-block small fw-medium mt-1"><?=$errors['login']?></div>
            <?php endif; ?>
        </div>

        <!-- Поле пароля с подсказкой рядом -->
        <div class="mb-3">
            <label class="form-label small fw-bold text-secondary mb-1">Пароль</label>
            <input type="password" name="password" class="form-control form-control-mobile <?=!empty($errors['password'])?'is-invalid':''?>" required>
            <?php if(!empty($errors['password'])): ?>
                <div class="invalid-feedback d-block small fw-medium mt-1"><?=$errors['password']?></div>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2" style="border-radius: 12px; font-weight:600;">Зарегистрироваться</button>
    </form>
    <div class="text-center mt-3"><a href="login_mobile.php" class="text-muted small">Уже есть аккаунт? Войти</a></div>
</div>

</body>
</html>
