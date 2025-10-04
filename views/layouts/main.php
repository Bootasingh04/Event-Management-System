<?php
/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? '']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? '']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<header id="header">
<?php
NavBar::begin([
    'brandLabel' => Yii::$app->name,
    'brandUrl' => Yii::$app->homeUrl,
    'options' => ['class' => 'navbar-expand-md navbar-dark bg-dark fixed-top']
]);

$menuItems = [
    ['label' => 'Home', 'url' => ['/site/index']],
    ['label' => 'Events', 'url' => ['/event/index']],
];

// User dropdown
if (Yii::$app->user->isGuest) {
    $menuItems[] = [
        'label' => 'User',
        'items' => [
            ['label' => 'Login', 'url' => ['/site/login']],
            ['label' => 'Signup', 'url' => ['/site/signup']],
        ],
    ];
} else {
    $menuItems[] = [
        'label' => 'User',
        'items' => [
            ['label' => 'My Tickets', 'url' => ['/booking/index']],
        ],
    ];
}

// Admin dropdown
if (Yii::$app->admin->isGuest) {
    $menuItems[] = [
        'label' => 'Admin',
        'items' => [
            ['label' => 'Login', 'url' => ['/admin/login']],
            ['label' => 'Signup', 'url' => ['/admin/signup']],
        ],
    ];
} else {
    $menuItems[] = [
        'label' => 'Admin',
        'items' => [
            ['label' => 'Manage Events', 'url' => ['/admin/manage-events']], // ✅ now filtered
            ['label' => 'View Bookings', 'url' => ['/admin/view-bookings']],
        ],
    ];
}

// Left menu
echo Nav::widget([
    'options' => ['class' => 'navbar-nav me-auto'],
    'items' => $menuItems,
]);

// Right-aligned username + logout badge
$rightItems = [];

if (!Yii::$app->user->isGuest) {
    $rightItems[] = '<li class="nav-item me-2">'
        . '<span class="badge bg-primary fs-6 px-3 py-2">' . Yii::$app->user->identity->username . '</span>'
        . '</li>';
    $rightItems[] = '<li class="nav-item">'
        . Html::beginForm(['/site/logout'], 'post', ['class'=>'d-inline'])
        . Html::submitButton('Logout', ['class'=>'btn btn-sm btn-danger ms-1'])
        . Html::endForm()
        . '</li>';
}

if (!Yii::$app->admin->isGuest) {
    $rightItems[] = '<li class="nav-item me-2">'
        . '<span class="badge bg-warning text-dark fs-6 px-3 py-2">' . Yii::$app->admin->identity->username . '</span>'
        . '</li>';
    $rightItems[] = '<li class="nav-item">'
        . Html::beginForm(['/admin/logout'], 'post', ['class'=>'d-inline'])
        . Html::submitButton('Logout', ['class'=>'btn btn-sm btn-danger ms-1'])
        . Html::endForm()
        . '</li>';
}

echo Nav::widget([
    'options' => ['class' => 'navbar-nav ms-auto align-items-center'],
    'items' => $rightItems,
    'encodeLabels' => false,
]);

NavBar::end();
?>
</header>

<main id="main" class="flex-shrink-0" role="main">
    <div class="container">
        <?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs'] ?? []]) ?>
        <?= Alert::widget() ?>
        <?= $content ?>
    </div>
</main>

<footer id="footer" class="mt-auto py-3 bg-light">
    <div class="container">
        <div class="row text-muted">
            <div class="col-md-6 text-center text-md-start">&copy; My Company <?= date('Y') ?></div>
            <div class="col-md-6 text-center text-md-end"><?= Yii::powered() ?></div>
        </div>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
