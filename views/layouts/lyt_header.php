<?php
use yii\bootstrap5\Html;
?>
<!-- AQUI VAMOS A PONER TODA LA NAVEGACION el NAV-->
<div class="site-mobile-menu site-navbar-target">
		<div class="site-mobile-menu-header">
			<div class="site-mobile-menu-close">
				<span class="icofont-close js-menu-toggle"></span>
			</div>
		</div>
		<div class="site-mobile-menu-body"></div>
	</div>
<nav class="site-nav">
		<div class="container">
			<div class="menu-bg-wrap">
				<div class="site-navigation">
					<div class="row g-0 align-items-center">
						<div class="col-2">
							<!-- <a href="index.php" class="logo m-0 float-start">Blogy<span class="text-primary">.</span>
						
						</a> -->
						<?=
                                      Html::a('Blogy' , ['/site/index'] , ['class'=>'logo m-0 float-start']);
                                     ?>

						</div>
						<div class="col-8 text-center">
							<form action="#" class="search-form d-inline-block d-lg-none">
								<input type="text" class="form-control" placeholder="Search...">
								<span class="bi-search"></span>
							</form>

							<ul class="js-clone-nav d-none d-lg-inline-block text-start site-menu mx-auto">
								<li class="active">
									<!-- <a href="index.php">Inicio</a> -->

									<?=
                                      Html::a('Inicio' , ['/site/index'] , ['class'=>'']);
                                     ?>

							</li>
<!-- 								<li class="has-children">
									 <a href="category.html">Pages</a>
									<ul class="dropdown">
										<li><a href="search-result.html">Search Result</a></li>
										<li><a href="blog.html">Blog</a></li>
										<li><a href="single.html">Blog Single</a></li>
										<li><a href="category.html">Noticias</a></li>
										<li><a href="about.html">Acerca</a></li>
										<li><a href="contact.html">Cuenta</a></li>
										<li><a href="#">Menu One</a></li>
										<li><a href="#">Menu Two</a></li>
										<li class="has-children">
											<a href="#">Dropdown</a>
											<ul class="dropdown">
												<li><a href="#">Sub Menu One</a></li>
												<li><a href="#">Sub Menu Two</a></li>
												<li><a href="#">Sub Menu Three</a></li>
											</ul>
										</li>
									</ul>
								</li> -->
								<!-- <li><a href="category.html">Noticias</a></li> -->
								<li>
									<!-- <a href="category.html">Noticias</a> -->

									 <?=
                                      Html::a('Noticias' , ['/site/noticia'] , ['class'=>'read-more']);
                                     ?>

							    </li>
								<li>
									<!-- <a href="category.html">Noticias</a> -->

									 <?=
                                      Html::a('Todas Las Noticias' , ['/site/all_news'] , ['class'=>'read-more']);
                                     ?>

							    </li>
								<!-- <li><a href="category.html">Acerca</a></li> -->
								<li>	<?=
                                      Html::a('Acerca' , ['/site/contact'] , ['class'=>'']);
                                     ?></li>
									 <!-- <li><a href="category.html">Cuenta</a></li> -->


									  <!-- EL QUE TENIA ANTES -->
<!-- 								<li>
                                 
								<?php if(!Yii::$app->user->isGuest)  { ?>  
									<li> <?= Html::a('Cerrar Sesión' , '/user-management/auth/logout' )  ?> (<?= Yii::$app->user->identity->username ?>)  </a></li>
								<?php }else{ ?>
									<li> <?= Html::a('Iniciar Sesion' , '/user-management/auth/login' )  ?>   </a></li>
								<?php } ?>
							</li> -->

							<li>
                                 
								<?php if(Yii::$app->user->isGuest)  { ?>  
									<li> <?= Html::a('Iniciar Sesion' , '/user-management/auth/login' )  ?>   </a></li>
								<?php } ?>
									
							
							</li>

							<!-- NUEVO AGREGADO PARA EL MENU DESPLEGABLE DE OPCIONES -->

<!-- 							<li class="has-children">
									<a href="category.html">Pages</a>
									<ul class="dropdown">
										<li><a href="search-result.html">Search Result</a></li>
										<li><a href="blog.html">Blog</a></li>
										<li><a href="single.html">Blog Single</a></li>
										<li><a href="category.html">Category</a></li>
										<li><a href="about.html">About</a></li>
										<li><a href="contact.html">Contact Us</a></li>
										<li><a href="#">Menu One</a></li>
										<li><a href="#">Menu Two</a></li>
										<li class="has-children">
											<a href="#">Dropdown</a>
											<ul class="dropdown">
												<li><a href="#">Sub Menu One</a></li>
												<li><a href="#">Sub Menu Two</a></li>
												<li><a href="#">Sub Menu Three</a></li>
											</ul>
										</li>
									</ul>
								</li> -->

								<?php if(!Yii::$app->user->isGuest)  { ?>
									<li class="has-children">
									<a href="category.html">Cuenta</a>
									<ul class="dropdown">
									<!-- <li><a href="search-result.html">Perfil</a></li> -->
									<li><?= Html::a('Panel', '/site/panel')?></li>
											<li><?= Html::a('Usuarios', '/user-management/user/index')?></li>
											<li><?= Html::a('Permisos', '/user-management/permission/index')?></li>
											<li><?= Html::a('Roles', '/user-management/role/index')?></li>
											<li><?= Html::a('Visitas', '/user-management/user-visit-log/index')?></li>
											<li><?= Html::a('Cambiar Contraseña', '/user-management/auth/change-own-password')?></li>
											<li><?= Html::a('Cerrar Sesión', '/user-management/auth/logout')?></li>
											<li>(<?php echo Yii::$app->user->identity->username ?>)</li>
								</ul>
								</li>
								<?php }?>
								
							</ul>
						</div>
						<div class="col-2 text-end">
							<a href="#" class="burger ms-auto float-end site-menu-toggle js-menu-toggle d-inline-block d-lg-none light">
								<span></span>
							</a>
<!-- 							<form action="#" class="search-form d-none d-lg-inline-block">
								<input type="text" class="form-control" placeholder="Search...">
								<span class="bi-search"></span>
							</form> -->
							<form action="<?= \yii\helpers\Url::to(['/site/search']) ?>" method="get" class="search-form d-none d-lg-inline-block"> 
	<div class="input-group">
		<input type="text" class="form-control" name="q" placeholder="Buscar...">
			<button type="submit" class="btn btn-link p-0 m-0">
				<span class="bi-search"></span>
			</button>
	</div>
</form>				
						</div>
					</div>
				</div>
			</div>
		</div>
	</nav>