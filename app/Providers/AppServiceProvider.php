<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // 👈 2. 加入这段代码
        // 如果配置文件里设置了 URL，就强制使用它作为根路径
//        if (config('app.url')) {
//            URL::forceRootUrl(config('app.url'));
//        }

        // 如果你的资源文件（js/css）也还是错的，可以把 scheme 也强制了
        // URL::forceScheme('http');

        // 强制根 URL 为纯 IP，防止 Laravel 识别错乱
        \URL::forceRootUrl('http://8.152.222.173');
    }
}
