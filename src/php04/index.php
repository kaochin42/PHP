<?php
require_once('config/status_codes.php');

$random_indexes = array_rand($baseball_codes, 4);

foreach ($random_indexes as $index) {
    $options[] = $baseball_codes[$index];
}
$question = $options[mt_rand(0, 3)];

?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baseball Quiz</title>
    <link rel="stylesheet" href="css/sanitize.css">
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/index.css">
</head>

<body>
    <!-- ヘッダー -->
    <header class="header">
        <div class="header__inner">
            <a class="header__logo" href="/php04">Baseball Quiz</a>
        </div>
    </header>

    <!-- メイン -->
    <main class="quiz__content">
        <div class="question">
            <p class="question__text">Q.以下の単語の説明文として正しいものを以下の4つから選んでください</p>
            <p class="question__text">
                <?php echo $question['description'] ?>
            </p>
        </div>
        <form class="quiz-form" action="result.php" method="post">
            <input type="hidden" name="answer_code" value="<?php echo $question['term'] ?>">
            <div class="quiz-form__item">
                <?php foreach ($options as $option): ?>
                    <div class="quiz-form__group">
                        <input class="quiz-form__radio" id="<?php echo $option['term'] ?>" type="radio" name="option" value="<?php echo $option['term'] ?>">
                        <label class="quiz-form__label" for="<?php echo $option['term'] ?>"><?php echo $option['term'] ?></label>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="quiz-form__button">
                <button class="quiz-form__button-submit" type="submit">回答</button>
            </div>
        </form>
    </main>
</body>

</html>