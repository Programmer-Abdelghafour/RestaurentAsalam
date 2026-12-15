<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

class CreateAdminCommand extends Command
{
    protected $signature = 'admin:create
                            {--name= : Nom de l\'administrateur}
                            {--email= : Adresse e-mail}
                            {--password= : Mot de passe (8 caractères minimum)}';

    protected $description = 'Créer (ou promouvoir) un compte administrateur pour le tableau de bord';

    public function handle(): int
    {
        $data = [
            'name' => $this->option('name') ?? text('Nom', default: 'Administrateur', required: true),
            'email' => $this->option('email') ?? text('Adresse e-mail', required: true),
            'password' => $this->option('password') ?? password('Mot de passe (8 caractères min.)', required: true),
        ];

        $validator = Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', Password::min(8)],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->components->error($error);
            }

            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => $data['email']]);
        $user->fill(['name' => $data['name'], 'password' => $data['password']]);
        $user->is_admin = true;
        $user->email_verified_at ??= now();
        $user->save();

        $this->components->info("Administrateur prêt : {$user->email}");

        return self::SUCCESS;
    }
}
