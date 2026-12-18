<?php
require_once 'db.php';

$success_msg = "";
$error_msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $course_id = intval($_POST['course_id'] ?? 0);

    if (!empty($full_name) && !empty($phone) && !empty($email) && $course_id > 0) {
        $stmt = $conn->prepare("INSERT INTO applications (full_name, phone, email, course_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $full_name, $phone, $email, $course_id);
        if ($stmt->execute()) {
            $success_msg = "Вы успешно записались на бесплатный урок! Менеджер скоро свяжется с вами.";
        } else {
            $error_msg = "Ошибка при сохранении заявки: " . $conn->error;
        }
        $stmt->close();
    } else {
        $error_msg = "Пожалуйста, заполните все поля корректно.";
    }
}

$courses_res = $conn->query("SELECT id, title FROM courses");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Языковой портал — Запись на бесплатный урок</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <div class="container header-inner">
        <a href="index.html" class="logo">
            <img src="media/preview_image20210302-28802-ynigrm.png" alt="Логотип">
            <span>Языковой портал</span>
        </a>
        <nav class="nav">
            <a href="index.html">Главная</a>
            <a href="courses.html">Курсы</a>
            <a href="signup.php" class="active">Записаться на урок</a>
        </nav>
    </div>
</header>

<section class="signup-section">
    <div class="container">
        <div class="form-wrapper">
            <h1>Запись на бесплатный урок</h1>
            <p class="subtitle">Оставьте свои контакты, и наш методист подберет удобное время для вводного занятия.</p>

            <?php if ($success_msg): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success_msg) ?></div>
            <?php endif; ?>
            <?php if ($error_msg): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error_msg) ?></div>
            <?php endif; ?>

            <form id="signupForm" method="POST" action="signup.php" novalidate>
                <div class="form-group">
                    <label for="full_name">ФИО (только кириллица и пробелы) *</label>
                    <input type="text" id="full_name" name="full_name" placeholder="Иванов Иван Иванович">
                    <span class="error-text" id="nameError"></span>
                </div>

                <div class="form-group">
                    <label for="phone">Телефон (в формате +7(XXX)-XXX-XX-XX) *</label>
                    <input type="text" id="phone" name="phone" placeholder="+7(999)-123-45-67">
                    <span class="error-text" id="phoneError"></span>
                </div>

                <div class="form-group">
                    <label for="email">Адрес электронной почты *</label>
                    <input type="email" id="email" name="email" placeholder="example@mail.ru">
                    <span class="error-text" id="emailError"></span>
                </div>

                <div class="form-group">
                    <label for="course_id">Выберите курс *</label>
                    <select id="course_id" name="course_id">
                        <option value="">-- Выберите язык --</option>
                        <?php while ($row = $courses_res->fetch_assoc()): ?>
                            <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['title']) ?></option>
                        <?php endwhile; ?>
                    </select>
                    <span class="error-text" id="courseError"></span>
                </div>

                <div class="form-group checkbox-group">
                    <label>
                        <input type="checkbox" id="agree" name="agree">
                        Я даю согласие на обработку персональных данных *
                    </label>
                    <span class="error-text" id="agreeError"></span>
                </div>

                <button type="submit" class="btn btn-full">Записаться</button>
            </form>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="container footer-inner">
        <div>
            <strong>Школа «Языковой портал»</strong>
            <p>Адрес: г. Москва, ул. Образования, д. 15, офис 302</p>
        </div>
        <div>
            <p>Телефон: +7 (495) 123-45-67</p>
            <p>Email: info@langportal.ru</p>
        </div>
    </div>
</footer>

<script src="script.js"></script>
</body>
</html>
