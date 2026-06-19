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
// AQUI ES DONDE SE PUEDE MODIFICAR EL HEADER
$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? '']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? '']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);
/* AGREGADOS PARA MEJOR RENDIMIENTO */
$this->registerLinkTag(['rel' => 'preconnect', 'href' => 'https://fonts.googleapis.com']);
$this->registerLinkTag(['rel' => 'preconnect', 'href' => 'https://fonts.gstatic.com', 'crossorigin' => true]);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
    
</head>
<!-- <body class="d-flex flex-column h-100"> SE LO CAMBIE POR QUE SE LO QUITO EL PROFE -->
<body>
<?php $this->beginBody() ?>

<!-- QUITARIAMOS EL HEADER Y PONDRIERAMOS  Y ARIAMOS IGUAL LO MISMO CON EL FOOTER-->
<?php require_once('lyt_header.php') ?>


	<?= $content ?> <!-- Aquí se inyecta lo que está en views/site/index.php -->

<!-- Aqui va ir el footer y quitamos el que trae por defecto -->
<?php require_once('lyt_footer.php') ?>


<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
