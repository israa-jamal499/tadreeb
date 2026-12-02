<?php

namespace App\Providers;

use App\Models\Message;
use App\Models\Notice;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);

        // عدّادات الإشعارات والرسائل غير المقروءة لكل الصفحات
        View::composer('layouts.app', function ($view) {
            $u = auth()->user();
            $view->with('unreadNotices', $u ? Notice::where('user_id', $u->id)->whereNull('read_at')->count() : 0);
            $view->with('unreadMessages', $u ? Message::where('receiver_id', $u->id)->whereNull('read_at')->count() : 0);
        });
    }
}