<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        throw_unless(config('mercury.demo') && DB::getDefaultConnection() === 'demo', 'Base démo requise');
        if (User::exists()) {
            throw_unless(User::count() === 1, 'Base démo non vide');

            return;
        }
        DB::transaction(function () {
            $user = User::create(['name' => 'Lina Saïdi', 'email' => 'crm@example.invalid', 'password' => Str::random(45)]);
            $owner = ['user_id' => $user->id];
            $groups = collect(['Partenaires', 'Clients', 'Prospects', 'Prestataires'])->map(fn ($name) => Group::create($owner + compact('name')));
            foreach (explode(',', 'Inès Fassi,Adam Naji,Omar Belkadi,Farah Amri,Nadia Saad,Karim Ziani,Rayan Sami,Imane Bennis,Hana Tazi,Anas Badr,Malika Nouri,Mehdi Karim,Nora Kadiri,Amine Alami,Sara El Mansouri,Yasmine Amrani') as $i => $name) {
                $contact = Contact::create($owner + [
                    'name' => $name, 'email' => Str::slug($name, '.').'@example.invalid',
                    'company' => ['Atlas Conseil', 'Studio Safi', 'Arche Média', 'Cap Digital', 'Ocre Design'][$i % 5],
                    'group_id' => $groups[$i % 4]->id, 'favorite' => $i % 3 === 0,
                ]);
                foreach (['Appel' => 'Premier échange sur les objectifs du trimestre.', 'Message' => 'Envoi du dossier de présentation et proposition de deux dates.'] as $kind => $body) {
                    DB::table('interactions')->insert(compact('kind', 'body') + ['contact_id' => $contact->id, 'created_at' => today()->subDays($i + ($kind === 'Appel' ? 6 : 1)), 'updated_at' => now()]);
                }
            }
        });
    }
}
