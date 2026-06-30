<?php
session_start();
require 'db.php';

$message = "";

if (isset($_POST['add_bookmark'])) {

    if (!isset($_SESSION['user'])) {
        die("Сначала войдите в аккаунт!");
    }

    $login = $conn->real_escape_string($_SESSION['user']);

    // Ищем пользователя
    $userResult = $conn->query("
        SELECT ID_Users
        FROM Users
        WHERE Login='$login'
        LIMIT 1
    ");

    if (!$userResult) {
        die($conn->error);
    }

    $user = $userResult->fetch_assoc();

    if (!$user) {
        die("Пользователь не найден");
    }

    $userId = (int)$user['ID_Users'];

    // Ищем личный кабинет
    $accountResult = $conn->query("
        SELECT *
        FROM Personal_account
        WHERE ID_Users=$userId
        LIMIT 1
    ");

    if (!$accountResult) {
        die($conn->error);
    }

    $account = $accountResult->fetch_assoc();

    if (!$account) {
        die("Личный кабинет не найден");
    }

    $bookmarks = $account['Bookmarks'] ?? "";

    $personName = "Аруэ Франсуа-Мари (Вольтер)";
    $personLink = "personalities3.php";
    $person = $personName . "|" . $personLink;

    // Проверяем, нет ли уже такой закладки
    $bookmarkArray = [];

    if (!empty($bookmarks)) {
        $bookmarkArray = explode(';', $bookmarks);
    }

    if (!in_array($person, $bookmarkArray)) {

        $bookmarkArray[] = $person;

        $newBookmarks = implode(';', $bookmarkArray);

        $update = $conn->query("
            UPDATE Personal_account
            SET Bookmarks='$newBookmarks'
            WHERE ID_Users=$userId
        ");

        if (!$update) {
            die($conn->error);
        }

        $message = "Добавлено в закладки!";
    }
    else {
        $message = "Уже находится в закладках.";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width" initial-scale="1.0">
        <link rel="stylesheet" href="css/style.css">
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
        <section class="persona">
            <h1>ЛИЧНОСТИ</h1>
            <div class="block-about-the-person">
                <div class="img">
                    <img src="img/personalities3.png">
                </div>
                <div class="opisanie">
                    <h3>Вольтер (настоящее имя Франсуа-Мари Аруэ)</h3>
                    <p>1694 - 1778 гг.</p>
                    <p class="who">Вольтер - это, пожалуй, главное имя эпохи Просвещения. Он был не просто писателем, а настоящим властителем дум всей Европы, чьё острое перо и непоколебимая вера в разум и свободу расшатали устои Старого порядка.</p>
                    <form method="POST">
                        <button type="submit" name="add_bookmark" class="btn-light">Добавить в закладки</button>
                        <?php if(!empty($message)): ?>
                                <p><?= $message ?></p>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </section>

        <section class="block-opisanie1">
            <div class="ops">
                <h3>Жизнь-борьба: от Бастилии до Ферне</h3>
                <p class="text">Вольтер родился в Париже в 1694 году в семье нотариуса, но очень быстро его путь из буржуазной среды свернул в богемную и рискованную литературную жизнь. Его острый язык и сатирические стишки о власть имущих привели его в печально знаменитую Бастилию уже в 1717 году. Там он сидел почти год — за насмешки над регентом Франции.</p>
                <p class="text">После выхода он взял псевдоним Вольтер и начал свою карьеру драматурга. Но главным переломным моментом стала ссора с аристократом де Роганом. В ответ на насмешку о его плебейском происхождении Вольтер дерзко парировал, и вскоре был избит слугами Рогана, а затем, по жалобе обидчика, вновь отправлен в Бастилию.</p>
                <p class="text">Унизительный исход был для него благом: его выслали в Англию (1726–1729). Именно там он набрался идей, которые сделали его борцом: изучил труды Локка и Ньютона, увидел, как работает конституционная монархия и что такое свобода слова.</p>
                <p class="text">Вернувшись во Францию, он пишет «Философские письма», где в восторженных тонах сравнивает свободную Англию с закостенелой Францией. Книгу тут же сожгли, а за Вольтером начали охоту.</p>
                <p class="text">Долгие годы он искал убежища: жил в замке своей возлюбленной — блестящей ученой маркизы дю Шатле, потом пытался стать царедворцем у Людовика XV, затем служил у прусского короля Фридриха II. Но везде его независимый немилостив. Наконец, он поселяется в поместье Ферне на границе Франции и Швейцарии. «Фернейский отшельник» стал центром притяжения для всех прогрессивных умов Европы. С ним считались монархи, он переписывался с Екатериной II, а его девиз «Раздавите гадину!» (под «гадиной» он подразумевал церковный фанатизм и догматизм) был подхвачен современниками</p>
                <p class="text">В 1778 году 83-летний Вольтер триумфально вернулся в Париж, где его встречали как живого бога. Через несколько месяцев он скончался</p>
            </div>
        </section>

        <section class="block-opisanie2">
            <div class="ops">
                <h3>Главные идеи: разум против предрассудков</h3>
                <p class="text">Вольтер был не атеистом, а деистом. Он верил, что Бог существует как великий часовщик, создавший мир, но не вмешивающийся в его дела. Свою главную войну он вел не против веры как таковой, а против религиозного фанатизма, церковной нетерпимости и клерикального мракобесия.</p>
                <p class="text">Он кричал о необходимости свободы слова: «Я не согласен с тем, что вы говорите, но буду защищать ваше право высказываться». (Хотя эта точная формулировка принадлежит его биографам, суть его борьбы передана верно). Он добивался пересмотра судебных процессов над невинными жертвами религиозной нетерпимости (дела Каласа и Сирвена), и это стало его настоящим гражданским подвигом.</p>
            </div>
        </section>

        <section class="block-opisanie3">
            <div class="ops">
                <h3>Главные труды: «Кандид» и «Философский словарь»</h3>
                <div class="o-dostijenii">
                    <h4>«Кандид, или Оптимизм» (1759)</h4>
                    <p class="text">Это его шедевр. Герой путешествует по миру, сталкиваясь с чудовищными катастрофами (войны, Лиссабонское землетрясение). Он высмеивает философию Лейбница («всё к лучшему в этом лучшем из миров») и в финале приходит к простому выводу: «Надо возделывать наш сад» — то есть заниматься реальным делом, а не пустыми надеждами на предопределенную гармонию. </p>
                </div>
                <div class="o-dostijenii">
                    <h4>«Философский словарь»</h4>
                    <p class="text">Это остроумная энциклопедия, где в алфавитном порядке разбираются понятия, которые он ненавидел за их догматичность.</p>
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