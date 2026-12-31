<?php
namespace Database\Seeders;
use App\Models\{Categorie, Langue, Mot};
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder
{

    public function run(): void
    {
        $moore = Langue::create(['nom' => 'Mooré', 'code' => 'mos']);
        $dioula = Langue::create(['nom' => 'Dioula', 'code' => 'dyu']);
        // 'mot français' => ['traduction mooré', 'traduction dioula']
        $donnees = [
            'Salutations' => ['bonjour' => ['ne y beoogo', 'i ni sɔgɔma'], 'bonsoir' => ['ne y zaabre', 'i ni wula'],
                                'merci' => ['barka', 'a ni ce'], 'au revoir' => ['wẽnd-na-taase', "k'án bƐn"]],
            'Famille' => ['père' => ['baaba', 'bangefa'], 'mère' => ['ma', 'bangeba'],
                            'enfant' => ['biiga', 'woloden'], 'aîné' => ['kasem', 'kɔrɔ']],
            'Marché' => ['marché' => ['daaga', 'lɔgɔfiyƐ'], 'argent' => ['ligdi', 'warigwƐ'],
                            'prix' => ['raasem', 'sanda'], 'acheter' => ['da', 'san']],
            'Nombres' => ['un' => ['yembre', 'kelen'], 'deux' => ['yiibu', 'fila'],
                            'trois' => ['tãabo', 'saba'], 'quatre' => ['naase', 'naani']],
        ];
        
        foreach ($donnees as $nomCategorie => $mots) {

            $categorie = Categorie::create(['nom' => $nomCategorie]);
            foreach ($mots as $francais => [$enMoore, $enDioula]) {

                foreach ([[$moore, $enMoore], [$dioula, $enDioula]] as [$langue, $trad]) {

                    Mot::create([
                        'langue_id' => $langue->id,
                        'categorie_id' => $categorie->id,
                        'mot_francais' => $francais,
                        'traduction' => $trad,
                    ]);
                }
            }
        }
    }
}