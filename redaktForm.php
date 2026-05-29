<?php
header('Content-Type: text/html; charset=UTF-8');


// Проверка авторизации
if (empty($_SESSION['uLogin'])) {
    header('Location: autorization.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактирование профиля</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="auth-container">
    <h1>Редактирование профиля</h1>
    
    <p style="text-align: center; color: #666; font-size: 14px; margin-bottom: 25px;">
        Оставьте поле пустым, если не хотите его менять
    </p>
    
    <?php if (isset($_GET['save']) && $_GET['save'] == 1): ?>
        <div class="success">Данные успешно обновлены!</div>
    <?php endif; ?>
    
    <form method="POST" action="redakt.php">
        <div class="field-group">
            <label>ФИО</label>
            <input type="text" name="fio" placeholder="Новое ФИО">
        </div>
        
        <div class="field-group">
            <label>Телефон</label>
            <input type="tel" name="phone" placeholder="+7 (999) 123-45-67">
        </div>
        
        <div class="field-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="new@email.com">
        </div>
        
        <div class="field-group">
            <label>Дата рождения</label>
            <input type="date" name="brithDate">
        </div>
        
        <div class="field-group">
            <label>Пол</label>
            <div class="radio-group">
                <label><input type="radio" name="gender" value="male"> Мужской</label>
                <label><input type="radio" name="gender" value="female"> Женский</label>
            </div>
        </div>
        
        <div class="field-group">
            <label>Языки программирования</label>
            <select name="lang_id[]" multiple size="6">
                <option value="1">Pascal</option>
                <option value="2">C</option>
                <option value="3">C++</option>
                <option value="4">JavaScript</option>
                <option value="5">PHP</option>
                <option value="6">Python</option>
                <option value="7">Java</option>
                <option value="8">Haskel</option>
                <option value="9">Clojure</option>
                <option value="10">Prolog</option>
                <option value="11">Scala</option>
                <option value="12">Go</option>
            </select>
            <small>Зажмите Ctrl (Cmd) для выбора нескольких языков</small>
        </div>
        
        <div class="field-group">
            <label>Биография</label>
            <textarea name="bio" placeholder="Расскажите о себе..."></textarea>
        </div>
        
        <button type="submit">Сохранить изменения</button>
    </form>
    
    <hr>
    
    <div class="links">
        <a href="index.php">На главную</a>
    </div>
</div>

</body>
</html>