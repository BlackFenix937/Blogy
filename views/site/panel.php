<?php
// Este archivo solo debe contener el contenido del panel.
// Asegúrate de que tu layout principal incluya el bloque <svg> con los símbolos de Bootstrap Icons (como en index.html)
// y el CSS sidebars.css para que el sidebar funcione y se vea igual.
?>
<?php
/** @var yii\web\View $this */
use yii\bootstrap5\Html;
use yii\helpers\Url;
?>
<!-- Bootstrap 5 CSS -->
<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> --> <!-- Este lo comente en  assets/AppAsset.php-->
<!-- Bootstrap Icons -->
<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"> -->
<!-- Opcional: tu CSS personalizado para el sidebar -->
<link href="/css/sidebars.css" rel="stylesheet"> <!-- ESTE ARCHIVO NO SE ENCUENTRA -->

<!-- Bootstrap 5 JS Bundle (incluye Popper) -->
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> -->

<style>
/* Cambia el color de fondo del item activo en el sidebar */
.nav-pills .nav-link.active {
    background-color: #214252 !important;
    color: #fff !important;
}
</style>

<div class="d-flex" style="min-height: 100vh;">
  <!-- Sidebar -->
  <div class="d-flex flex-column flex-shrink-0 bg-light" style="width: 12rem;">
    <ul class="nav nav-pills nav-flush flex-column mb-auto text-start">
      <li class="nav-item">
        <a href="<?= Url::to(['/site/panel']) ?>" class="nav-link active py-3 border-bottom d-flex align-items-center" aria-current="page" title="Home" data-bs-toggle="tooltip" data-bs-placement="right">
          <svg class="bi me-2" width="24" height="24" role="img" aria-label="Home"><use xlink:href="#home"/></svg>
          <span>Mi Perfil</span>
        </a>
      </li>
      <?php if(!Yii::$app->user->isGuest) { ?>
        <?php if (Yii::$app->user->identity->hasRole('superadmin') || Yii::$app->user->identity->hasRole('editor') || Yii::$app->user->identity->hasRole('supervisor')) { ?>
      <li>
        <a href="<?= Url::to(['/noticias/index']) ?>" class="nav-link py-3 border-bottom d-flex align-items-center" title="Dashboard" data-bs-toggle="tooltip" data-bs-placement="right">
          <svg class="bi me-2" width="24" height="24" role="img" aria-label="Dashboard"><use xlink:href="#newspaper"/></svg>
          <span>Noticias</span>
        </a>
      </li>
    <?php } ?>
    <?php if (Yii::$app->user->identity->hasRole('superadmin') || Yii::$app->user->identity->hasRole('editor') || Yii::$app->user->identity->hasRole('lector')) { ?>
      <li>
        <a href="<?= Url::to(['/comentarios/index']) ?>" class="nav-link py-3 border-bottom d-flex align-items-center" title="Dashboard" data-bs-toggle="tooltip" data-bs-placement="right">
          <svg class="bi me-2" width="24" height="24" role="img" aria-label="Dashboard"><use xlink:href="#chat"/></svg>
          <span>Comentarios</span>
        </a>
      </li>
      <?php } ?>
      <?php if (Yii::$app->user->identity->hasRole('superadmin') || Yii::$app->user->identity->hasRole('editor') ) { ?>
      <li>
        <a href="<?= Url::to(['/archivos/index']) ?>" class="nav-link py-3 border-bottom d-flex align-items-center" title="Dashboard" data-bs-toggle="tooltip" data-bs-placement="right">
          <svg class="bi me-2" width="24" height="24" role="img" aria-label="Dashboard"><use xlink:href="#file-earmark"/></svg>
          <span>Archivos</span>
        </a>
      </li>
      <?php } ?>
      <?php if (Yii::$app->user->identity->hasRole('superadmin')) { ?>
      <li>
        <a href="<?= Url::to(['/user-management/user/index']) ?>" class="nav-link py-3 border-bottom d-flex align-items-center" title="Usuarios" data-bs-toggle="tooltip" data-bs-placement="right">
          <svg class="bi me-2" width="24" height="24" role="img" aria-label="Usuarios"><use xlink:href="#person-badge"/></svg>
          <span>Usuarios</span>
        </a>
      </li>
      <?php } ?>
      <?php if (Yii::$app->user->identity->hasRole('superadmin')) { ?>
      <li>
        <a href="<?= Url::to(['/user-management/permission/index']) ?>" class="nav-link py-3 border-bottom d-flex align-items-center" title="Permisos" data-bs-toggle="tooltip" data-bs-placement="right">
          <svg class="bi me-2" width="24" height="24" role="img" aria-label="Permisos"><use xlink:href="#key"/></svg>
          <span>Permisos</span>
        </a>
      </li>
      <?php } ?>
      <?php if (Yii::$app->user->identity->hasRole('superadmin')) { ?>
      <li>
        <a href="<?= Url::to(['/user-management/user-visit-log/index']) ?>" class="nav-link py-3 border-bottom d-flex align-items-center" title="Visitas" data-bs-toggle="tooltip" data-bs-placement="right">
          <svg class="bi me-2" width="24" height="24" role="img" aria-label="Visitas"><use xlink:href="#eye"/></svg>
          <span>Visitas</span>
        </a>
      </li>
      <?php } ?>
      <?php if (Yii::$app->user->identity->hasRole('superadmin') || Yii::$app->user->identity->hasRole('editor')) { ?>
      <li>
        <a href="<?= Url::to(['/user-management/auth/change-own-password']) ?>" class="nav-link py-3 border-bottom d-flex align-items-center" title="Cambiar contraseña" data-bs-toggle="tooltip" data-bs-placement="right">
          <svg class="bi me-2" width="24" height="24" role="img" aria-label="Cambiar contraseña"><use xlink:href="#lock"/></svg>
          <span>Cambiar contraseña</span>
        </a>
      </li>
        <?php } ?>
      <?php } ?> <!--  FIN DEL if(!Yii::$app->user->isGuest) { -->
    </ul>
    <div class="dropdown border-top">
      <a href="#" class="d-flex align-items-center justify-content-start p-3 link-dark text-decoration-none dropdown-toggle" id="dropdownUser3" data-bs-toggle="dropdown" aria-expanded="false">
        <img src="https://github.com/mdo.png" alt="mdo" width="24" height="24" class="rounded-circle me-2">
        <span>Usuario</span>
      </a>
      <ul class="dropdown-menu text-small shadow" aria-labelledby="dropdownUser3">
        <li><a class="dropdown-item" href="#">Nuevo proyecto...</a></li>
        <li><a class="dropdown-item" href="#">Configuración</a></li>
        <li><a class="dropdown-item" href="#">Perfil</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item" href="#">Cerrar sesión</a></li>
      </ul>
    </div>
  </div>
  <!-- /Sidebar -->

  <!-- Contenido principal a la derecha del sidebar -->
  <div class="flex-grow-1 p-4">
    <div class="card mb-3">
      <div class="card-header">
        Featured
      </div>
      <div class="card-body">
        <!-- Contenido de la tarjeta-->


      </div>
    </div>
    <!-- Puedes agregar más cards aquí -->
  </div>
</div>

<!-- Ejemplo de sprite SVG, solo algunos íconos -->
<svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
    <!-- icono home -->
  <symbol id="home" viewBox="0 0 16 16">
    <path d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 2 7.5V14a1 1 0 0 0 1 1h3.5a.5.5 0 0 0 .5-.5V11a1 1 0 0 1 1-1h1a1 1 0 0 1 1 1v3.5a.5.5 0 0 0 .5.5H13a1 1 0 0 0 1-1V7.5a.5.5 0 0 0-.146-.354l-6-6z"/>
  </symbol>
  <!-- icono Roles -->
  <symbol id="speedometer2" viewBox="0 0 16 16">
    <path d="M8 4a.5.5 0 0 1 .5.5v4.707l2.146 2.147a.5.5 0 0 1-.708.708l-2.5-2.5A.5.5 0 0 1 7.5 9V4.5A.5.5 0 0 1 8 4z"/>
    <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm0-1A7 7 0 1 1 8 1a7 7 0 0 1 0 14z"/>
  </symbol>
    <!-- icono Usuarios -->
  <symbol id="person-badge" viewBox="0 0 16 16">
  <path d="M6.5 2a3 3 0 1 1 3 3 3 3 0 0 1-3-3zm3 4a4 4 0 1 0-4-4 4 4 0 0 0 4 4zm-3 2a5 5 0 0 0-5 5v1a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-1a5 5 0 0 0-5-5z"/>
  <path d="M11 14v-1a4 4 0 0 0-8 0v1z"/></symbol>
  <!-- icono Permisos -->
  <symbol id="key" viewBox="0 0 16 16">
    <path d="M3 8a5 5 0 1 1 9.584 2.062l2.122 2.122a1 1 0 0 1-1.415 1.415l-2.122-2.122A5 5 0 0 1 3 8zm5-3a3 3 0 1 0 0 6 3 3 0 0 0 0-6z"/>
    <path d="M7 10.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 0 1h-1a.5.5 0 0 1-.5-.5z"/>
  </symbol>
  <!-- icono Visitas -->
  <symbol id="eye" viewBox="0 0 16 16">
    <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zm-8 4.5c-2.485 0-4.5-2.239-4.5-4.5S5.515 3.5 8 3.5s4.5 2.239 4.5 4.5-2.015 4.5-4.5 4.5zm0-7a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z"/>
  </symbol>
  <!-- icono Cambiar contraseña -->
  <symbol id="lock" viewBox="0 0 16 16">
    <path d="M8 1a4 4 0 0 0-4 4v3H3a2 2 0 0 0-2 2v4a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-4a2 2 0 0 0-2-2h-1V5a4 4 0 0 0-4-4zm3 7V5a3 3 0 0 0-6 0v3h6zm-7 2a1 1 0 0 1 1-1h8a1 1 0 0 1 1 1v4a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1v-4z"/>
  </symbol>
  <!-- icono Noticias -->
<symbol id="newspaper" viewBox="0 0 16 16">
    <path d="M0 3a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3zm2-1a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1H2zm2 2h6v2H4V4zm0 3h6v1H4V7zm0 2h4v1H4V9z"/>
  </symbol>
  <!-- icono Comentarios -->
  <symbol id="chat" viewBox="0 0 16 16">
    <path d="M2 2a2 2 0 0 0-2 2v7a2 2 0 0 0 2 2h2v2.586A1 1 0 0 0 5.707 15.293l2.853-2.853A1 1 0 0 1 9.414 12H14a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H2zm0 1h12a1 1 0 0 1 1 1v6a1 1 0 0 1-1 1H9.414a2 2 0 0 0-1.414.586l-2.853 2.853V12H2a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1z"/>
  </symbol>
  <!-- icono Archivos -->
  <symbol id="file-earmark" viewBox="0 0 16 16">
    <path d="M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h6.5L14 4.5zm-3-.5V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V5h-3a1 1 0 0 1-1-1zm1 .5V1.5L13.5 5H12a.5.5 0 0 1-.5-.5z"/>
  </symbol>
</svg>
