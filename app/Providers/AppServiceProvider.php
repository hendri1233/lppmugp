<?php

namespace App\Providers;

use App\Models\Notifikasi;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale('id');
        setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'Indonesian');

        if (app()->isProduction()) {
            URL::forceScheme('https');
        }

        Paginator::defaultView('components.paginasi');

        // Kata sandi minimal 8 karakter dengan kombinasi huruf dan angka
        Password::defaults(fn () => Password::min(8)->letters()->numbers());

        // Batas laju permintaan atur ulang kata sandi
        RateLimiter::for('reset-sandi', fn (Request $r) => Limit::perMinute(3)->by($r->ip()));

        // Jumlah notifikasi belum dibaca untuk lonceng di header
        View::composer('components.layouts.app', function ($view) {
            $user = auth()->user();
            if (! $user) {
                return;
            }
            $view->with('notifBelumDibaca', Notifikasi::query()->where('id_user', $user->id)->belumDibaca()->count());
            $view->with('notifTerbaru', Notifikasi::query()->where('id_user', $user->id)->latest('created_at')->latest('id')->limit(6)->get());
        });
    }
}
