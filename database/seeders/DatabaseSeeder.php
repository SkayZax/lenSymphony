<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Instrument;
use App\Models\Partition;
use App\Models\Arrangement;
use App\Models\Comment;
use App\Models\Contact;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Création des Utilisateurs Clés
        $admin = User::factory()->create([
            'username' => 'Robert Manitou',
            'email' => 'Robert.Manitou@domain.fr',
            'role' => 'admin',
            'password' => Hash::make('GrosSecret25'),
        ]);

        $arranger = User::factory()->create([
            'username' => 'Gerard Getta',
            'email' => 'Gerard.Getta@domain.fr',
            'role' => 'arrangeur',
            'password' => Hash::make('GrosSecret25'),
        ]);

        $pianist = User::factory()->create([
            'username' => 'Jean Lepetit',
            'email' => 'Jean.Lepetit@domain.fr',
            'role' => 'user',
            'password' => Hash::make('GrosSecret25'),
        ]);

        // Création de 10 autres utilisateurs aléatoires
        $users = User::factory(10)->create();

        // On fusionne tous les users dans une collection pour les réutiliser plus tard
        $allUsers = $users->push($admin, $arranger, $pianist);

        // Création des Instruments (via Factory avec noms uniques)
        $instruments = Instrument::factory(10)->create();


        // On crée 20 partitions, en les attribuant aléatoirement aux utilisateurs existants
        $partitions = Partition::factory(20)
            ->recycle($allUsers)
            ->create();

        // On crée 40 arrangements, liés aux partitions et users existants
        $arrangements = Arrangement::factory(40)
            ->recycle($allUsers)
            ->recycle($partitions)
            ->create();

        // Création des Commentaires
        Comment::factory(100)
            ->recycle($allUsers)
            ->recycle($arrangements)
            ->create();

        //Création des Contacts
        Contact::factory(5)->create();


        foreach ($arrangements as $arrangement) {
            // Attacher 2 à 4 instruments (Tracks)
            $randomInstruments = $instruments->random(rand(2, 4));
            foreach ($randomInstruments as $instrument) {
                DB::table('tracks')->insertOrIgnore([
                    'arrangement_id' => $arrangement->id,
                    'instrument_id' => $instrument->id,
                    'track_name' => 'Piste ' . $instrument->name,
                    'created_at' => now(),
                ]);
            }

            // Ajouter des Votes (Likes/Dislikes)
            $voters = $allUsers->random(rand(0, 5));
            foreach ($voters as $voter) {
                DB::table('votes')->insertOrIgnore([
                    'user_id' => $voter->id,
                    'arrangement_id' => $arrangement->id,
                    'type' => rand(0, 1) ? 'like' : 'dislike',
                    'created_at' => now(),
                ]);
            }
        }
    }
}
