<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;

Artisan::command('usuarios:promover-admin {email}', function (string $email) {
    $user = User::where('email', $email)->first();

    if (! $user) {
        $this->error("Não foi encontrada uma conta com o email {$email}.");

        return 1;
    }

    $user->forceFill(['is_admin' => true])->save();
    $this->info("A conta {$email} agora é administradora.");

    return 0;
})->purpose('Promover uma conta existente a administradora');
