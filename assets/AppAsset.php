<?php
/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

/* namespace app\assets;

use yii\web\AssetBundle;


 // Main application asset bundle.
 
 //@author Qiang Xue <qiang.xue@gmail.com>
 // @since 2.0
 
class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/site.css', // Se recomienda comentar para que no afecte los nuevos templae 
        'ccs/fonts/icomoon/style.css',
        'ccs/fonts/flaticon/font/flaticon.css',
        'https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;600;700&display=swap'
        
    ];
    public $js = [
    ];
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap5\BootstrapAsset'
    ];
} */
/* 
namespace app\assets;

use yii\web\AssetBundle;

class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    
    public $css = [
        'css/site.css',
        'css/fonts/icomoon/style.css',
        'css/fonts/flaticon/font/flaticon.css',
        'css/tiny-slider.css',
        'css/aos.css',
        'css/glightbox.min.css',
        'css/flatpickr.min.css',
        'css/fonts/flaticon/font/flaticon.css',
        'https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;600;700&display=swap',
        'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css',
        'https://fonts.googleapis.com',
        'https://fonts.gstatic.com',
        'favicon.png',

    ];
    
    public $js = [
        'js/bootstrap.bundle.min.js',
        'js/tiny-slider.js',
        'js/flatpickr.min.js',
        'js/aos.js',
        'js/glightbox.min.js',
        'js/navbar.js',
        'js/counter.js',
        'js/custom.js',
    ];
    
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap5\BootstrapAsset',
    ];
}

 */

 namespace app\assets;

use yii\web\AssetBundle;

class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';

    public $css = [
        'css/site.css',
        'css/fonts/icomoon/style.css',
        'css/fonts/flaticon/font/flaticon.css',
        'css/tiny-slider.css',
        'css/aos.css',
        'css/glightbox.min.css',
        'css/flatpickr.min.css',
        'css/style.css',
        'https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;600;700&display=swap',
        'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css',
        /* SON DEL PANEL */
        /* 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css', */
        'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css',
        
    ];

    public $js = [
        'js/bootstrap.bundle.min.js',
        'js/tiny-slider.js',
        'js/flatpickr.min.js',
        'js/aos.js',
        'js/glightbox.min.js',
        'js/navbar.js',
        'js/counter.js',
        'js/custom.js',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
    ];

    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap5\BootstrapAsset',
    ];
}
