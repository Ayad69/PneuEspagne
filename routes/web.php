<?php

use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/*
|--------------------------------------------------------------------------
| Landing Google Ads — route publique sans session
|--------------------------------------------------------------------------
|
| Google Ads envoie AdsBot-Google / Googlebot pour valider la landing page.
| Sur o2switch (ModSecurity + anti-bot), une page Laravel avec Livewire
| provoque souvent un 403 car le bot :
|   - n'a pas de cookie de session Laravel
|   - ne peut pas valider le token CSRF
|   - déclenche ModSecurity (requête GET "anormale")
|
| Cette route répond en GET statique (Alpine.js côté client, pas de POST).
| Vérifier après déploiement : https://search.google.com/test/rich-results
| ou Google Ads → Outils de diagnostic des landing pages.
|
*/
Route::get('/', function () {
    return view('welcome');
})->name('home')->withoutMiddleware([
    StartSession::class,
    ShareErrorsFromSession::class,
    ValidateCsrfToken::class,
    SetLocale::class,
]);

Route::get('/locale/{locale}', function (string $locale) {
    abort_unless(in_array($locale, ['fr', 'en', 'es'], true), 404);

    session(['locale' => $locale]);

    return redirect()->back();
})->name('locale.switch');
