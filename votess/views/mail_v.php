<?php
// Le traitement de l'envoi se fait dans controllers/mail_c.php.
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
        <div class="container">
    <form action="" class="form" method="POST" enctype= "multipart/form-data">
          <div class="about">
            <h2>envoyer un email avec php</h2>
            <p>remplisser les champs ci_dessous pour envoyer un email</p>
          </div>
          <div>
            <label for="email">adresse email</label>
            <input type="email" name="email" id="email" required value="<?= htmlspecialchars($emailValue ?? '', ENT_QUOTES, 'UTF-8'); ?>">
          </div><br><br>
          <div>
            <label for="subject">sujet</label>
            <input type="text" name="subject" id="subject" required value="<?= htmlspecialchars($subjectValue ?? '', ENT_QUOTES, 'UTF-8'); ?>">
          </div><br><br>
          <div>
            <label for="message">message</label>
            <textarea name="message" id="message" rows="6" required><?= htmlspecialchars($messageValue ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
          </div><br><br>
        <?php if(isset($info)): ?>
        <p class="alert <?= $class; ?>">
            <?= $info; ?>
        </p>
        <?php endif; ?>

          <button type="submit" name="send">envoyer</button>
    </form>
</body>
</html>
