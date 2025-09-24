

<?php

 require_once 'searchVector.php';

// База данных - массив текстовых строк
$dbWord = [
    "Привет, мир! Это пример текста на русском языке.",
    "Программирование на PHP - это интересно и увлекательно.",
    "Сегодня прекрасный день для изучения новых технологий.",
    "Русский язык богат и выразителен, с множеством оттенков.",
    "База данных хранит важную информацию для приложения.",
    "Разработка веб-приложений требует внимания к деталям.",
    "Москва - столица России, крупный культурный центр.",
    "Обучение искусственного интеллекта - перспективное направление.",
    "Природа России разнообразна и прекрасна в любое время года.",
    "Технологии постоянно развиваются, важно быть в курсе новинок."
];

// Инициализация поискового движка
$search = new searchVector($dbWord);

// Обработка поискового запроса
$results = [];
$query = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['query'])) {
    $query = trim($_POST['query']);
    if (!empty($query)) {
        $results = $search->search($query);
    }
}


?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">


                <div class="card search-card mb-4">
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="input-group">
                                <input type="text"
                                    name="query"
                                    class="form-control form-control-lg"
                                    placeholder="Введите поисковый запрос..."
                                    value="<?= htmlspecialchars($query) ?>"
                                    required>
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-search"></i> Найти
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <?php if (!empty($results)): ?>
                    <div class="card search-card">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">Результаты поиска</h5>
                            <small class="text-muted">Найдено <?= count($results) ?> совпадений</small>
                        </div>
                        <div class="card-body">
                            <?php foreach ($results as $result): ?>
                                <div class="result-item card mb-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="card-title mb-0">Документ №<?= $result['index'] + 1 ?></h6>

                                        </div>
                                        <p class="card-text"><?= htmlspecialchars($result['text']) ?></p>
                                        <span><b>Степень сходства</b>&nbsp;<span class="badge bg-success"><?= $result['similarity'] ?>%</span></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
                    <div class="alert alert-warning text-center">
                        <i class="bi bi-exclamation-triangle"></i>
                        Нет совпадений
                    </div>
                <?php endif; ?>



            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>