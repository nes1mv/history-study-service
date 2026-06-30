<?php
session_start();
require 'db.php';

$user = null;
$isAdmin = false;
$tests = [];

/* =========================
   1. ПОЛУЧАЕМ ПОЛЬЗОВАТЕЛЯ
========================= */
if (!empty($_SESSION['user'])) {

    $login = $conn->real_escape_string($_SESSION['user']);

    $result = $conn->query("
        SELECT Users.*, Role.Role AS UserRole
        FROM Users
        JOIN Role ON Users.ID_Role = Role.ID_Role
        WHERE Login='$login'
        LIMIT 1
    ");

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (mb_strtolower(trim($user['UserRole'])) === 'admin') {
            $isAdmin = true;
        }
    }
}

/* =========================
   2. ЕСЛИ ПОЛЬЗОВАТЕЛЬ ЕСТЬ
   - ищем его аккаунт
   - потом тесты
========================= */
$accountId = null;
$bookmarks = [];

if ($user) {

    $accountResult = $conn->query("
        SELECT *
        FROM Personal_account
        WHERE ID_Users={$user['ID_Users']}
        LIMIT 1
    ");

    if ($accountResult && $accountResult->num_rows > 0) {

        $account = $accountResult->fetch_assoc();

        if (!empty($account['Bookmarks'])) {
            $bookmarks = explode(';', $account['Bookmarks']);
        }
    }
}

if ($user) {

    $accountResult = $conn->query("
        SELECT ID_Personal_account
        FROM Personal_account
        WHERE ID_Users = {$user['ID_Users']}
        LIMIT 1
    ");

    if ($accountResult && $accountResult->num_rows > 0) {

        $account = $accountResult->fetch_assoc();
        $accountId = (int)$account['ID_Personal_account'];

        $testsResult = $conn->query("
            SELECT
                Quizzes.Title,
                Quiz_results.Score,
                Quiz_results.Pass_Date
            FROM Quiz_results
            JOIN Quizzes ON Quiz_results.ID_Quizzes = Quizzes.ID_Quizzes
            WHERE Quiz_results.ID_Personal_account = $accountId
            ORDER BY Quiz_results.Pass_Date DESC
        ");

        if ($testsResult) {
            while ($row = $testsResult->fetch_assoc()) {
                $tests[] = $row;
            }
        }
    }
}

/* =========================
   3. ДАННЫЕ ДЛЯ ВЫВОДА
========================= */
$login = $user['Login'] ?? 'Гость';
$phone = $user['Phone_number'] ?? 'Не указан';
$email = $user['Email'] ?? 'Не указан';
$dob = $user['Date_of_birth'] ?? 'Не указана';
$avatar = !empty($user['Avatar']) ? $user['Avatar'] : 'img/default-avatar.png';
?>

<!DOCTYPE html>
<html lang="ru">
<head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width" initial-scale="1.0">
        <link rel="stylesheet" href="css\style.css">
        <title>chronika</title>
</head>

<body>
    <header>
        <div class="logo">
            <img src="img/logo.png">
        </div>
        <nav class="pages">
            <ul>
                <li><a href="title.php">Главная</a></li>
                <li><a href="periods.php">Периоды</a></li>
                <li><a href="personalities.php">Личности</a></li>
                <li><a href="quizzes.php">Викторины</a></li>
                <li><a href="maps.php">Карты</a></li>
            </ul>
        </nav>
        <div class="heder-right">
            <li><a href="personal account.php">Личный кабинет</a></li>
            <div class="buttons">
                <button type="submit" class="btn-light"><a href="authorization.php">Войти</a></button>
                <button type="submit" class="btn-light"><a href="registration.php">Зарегистрироваться</a></button>
            </div>
        </div>
    </header>

    <main>
        <section class="data">
            <h3>ЛИЧНЫЙ КАБИНЕТ</h3>
            <div class="account">
                 <div class="left-column">
                    <div class="profile-card">
                        <div class="avatar">
                            <img src="<?= htmlspecialchars($avatar) ?>" >
                        </div>
                        <div class="profile-info">
                            <h4><?= htmlspecialchars($login) ?></h4>
                            <p>Номер телефона: <?= htmlspecialchars($phone) ?></p>
                            <p>Email: <?= htmlspecialchars($email) ?></p>
                            <p>Дата рождения: <?= htmlspecialchars($dob) ?></p>
                        </div>
                        <div class="profile-buttons">
                            <button class="icon-btn">
                                <a href="edit_profile.php"><img src="img/Edit.png"></a>
                            </button>
                            <button class="icon-btn">
                                <a href="logout.php"><img src="img/Logout.png"></a>
                            </button>
                        </div>
                    </div>
                    <div class="tests-card">
                        <h4>Мои тесты</h4>
                        <?php if(!empty($tests)): ?>
                            <?php foreach($tests as $test): ?>
                                <div class="test-item">
                                    <h5><?= $test["Title"] ?></h5>
                                    <p>Результат: <?= $test["Score"] ?>/10</p>
                                    <p>Дата: <?= $test["Pass_Date"] ?></p>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p>Вы ещё не проходили тесты</p>
                        <?php endif; ?>
                    </div>
                 </div>
                 <div class="right-block">
                    <?php if($isAdmin): ?>
                        <a href="admin/index.php" class="admin-panel-btn">Административная панель</a>
                    <?php endif; ?>
                    <div class="bookmarks-card">
                        <h4>Мои закладки</h4>
                        <?php if (!empty($bookmarks)): ?>
                            <?php foreach ($bookmarks as $bookmark): ?>
                                <?php
                                $data = explode('|', $bookmark);
                                $title = $data[0] ?? '';
                                $link = $data[1] ?? '#';
                                ?>
                                <a href="<?= htmlspecialchars($link) ?>" class="bookmark-item">
                                    <h5><?= htmlspecialchars($title) ?></h5>
                                </a>
                            <?php endforeach; ?>
                         <?php else: ?>
                            <p>Закладок пока нет</p>
                        <?php endif; ?>
                    </div>
                 </div>
            </div>
        </section>
    </main>

        <footer>
        <section class="footer">
            <div class="logo">
                <h3>CHRONIKA</h3>
                <img src="img/logo podval.png">
                <p>Сервис для изучения истории, исторических эпох,<br> событий и выдающихся личностей.</p>
            </div>
            <div class="our-social-networks">
                <h3>Наши социальные<br> сети:</h3>
                <p>Подписка позволяет вам узнавать о<br> сервисе и новых обновлениях до того, как<br> они появятся на сайте. Там также<br> проводятся конкурсы и тому подобное.</p>
                <img src="img/Telegram (1).png">
                <img src="img/Instagram (1).png">
                <img src="img/Twitter Circled (1).png">
            </div>
            <div class="contacts">
            <h3>Контакты:</h3>
                <p class="nomber">+7 (980) 547-93-37</p>
                <p class="nomber">+7 (969) 289-90-80</p>
                <p class="nomber">+7 (961) 662-61-96</p>
                <p class="mail">nesprow@gmail.com</p>
                <p class="address">82/2 Leninsky Prospekt, Moscow</p>
            </div>
            <div class="help">
            <h3>Помощь:</h3>
                <p class="sslka">Пользовательское соглашение</p>
                <p class="sslka">Политика конфиденциальности</p>
                <p class="sslka">Правила</p>
                <p class="sslka">Обратная связь</p>
            </div>
        </section>
    </footer>
</body>
</html>