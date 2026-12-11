<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

#[Signature('admin:create {email} {--name=} {--generate-password}')]
#[Description('Cria um administrador com senha informada com segurança ou gerada automaticamente.')]
class CreateAdmin extends Command
{
    public function handle(): int
    {
        $email = Str::lower(trim((string) $this->argument('email')));

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $this->error('Informe um e-mail válido.');

            return self::FAILURE;
        }

        if (User::query()->where('email', $email)->exists()) {
            $this->error('Já existe uma conta com esse e-mail.');

            return self::FAILURE;
        }

        $name = trim((string) $this->option('name'));
        if ($name === '') {
            $name = trim((string) $this->ask('Nome do administrador'));
        }

        if ($name === '') {
            $this->error('Informe o nome do administrador.');

            return self::FAILURE;
        }

        $generated = (bool) $this->option('generate-password');
        $password = $generated ? bin2hex(random_bytes(12)) : (string) $this->secret('Senha (mínimo 12 caracteres)');

        if (mb_strlen($password) < 12) {
            $this->error('A senha deve ter pelo menos 12 caracteres.');

            return self::FAILURE;
        }

        if (! $generated && $password !== $this->secret('Confirme a senha')) {
            $this->error('As senhas não conferem.');

            return self::FAILURE;
        }

        $user = new User(['name' => $name, 'email' => $email, 'password' => $password]);
        $user->is_admin = true;
        $user->save();

        $this->info('Administrador criado.');

        if ($generated) {
            $this->line('Senha inicial: '.$password);
        }

        return self::SUCCESS;
    }
}
