<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ApiTokenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Vérifier si un utilisateur de test existe déjà
        $user = User::where('email', 'test@example.com')->first();

        if (!$user) {
            // Créer un utilisateur de test
            $user = User::create([
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => Hash::make('password123'),
            ]);
        }

        // Supprimer les anciens tokens
        $user->tokens()->delete();

        // Créer un nouveau token API
        $token = $user->createToken('api-test-token')->plainTextToken;

        $this->command->info('===========================================');
        $this->command->info('✅ Token API généré avec succès!');
        $this->command->info('===========================================');
        $this->command->info('');
        $this->command->info('📧 Email: test@example.com');
        $this->command->info('🔑 Mot de passe: password123');
        $this->command->info('');
        $this->command->info('🔐 TOKEN API:');
        $this->command->info($token);
        $this->command->info('');
        $this->command->info('===========================================');
        $this->command->info('💡 Utilise ce token dans tes requêtes API:');
        $this->command->info('   Authorization: Bearer ' . $token);
        $this->command->info('===========================================');
    }
}
