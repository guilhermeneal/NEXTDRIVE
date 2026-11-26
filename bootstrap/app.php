<?php

use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\UseCanonicalProductionUrl;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', commands: __DIR__.'/../routes/console.php', health: '/up')
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->append(UseCanonicalProductionUrl::class);
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('conta'));
        $middleware->alias(['admin' => EnsureUserIsAdmin::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (TokenMismatchException $exception, Request $request) {
            if ($request->routeIs('registo.store')) {
                return redirect()->route('registo')
                    ->withErrors(['sessao' => 'A sessão do formulário expirou. Confirme os seus dados e tente criar a conta novamente.'])
                    ->withInput($request->except(['_token', 'password', 'password_confirmation']));
            }

            return null;
        });
    })
    ->create();
