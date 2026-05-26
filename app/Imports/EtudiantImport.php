<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Etudiant;
use App\Models\Inscription;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class EtudiantImport implements ToModel, WithHeadingRow
{
    protected $extraData;

    public function __construct(array $extraData)
    {
        $this->extraData = $extraData;
    }

    public function model(array $row)
    {
        $user = User::firstOrCreate(
            ['email' => $row['email']],
            [
                'nom' => $row['nom'],
                'prenom' => $row['prenom'],
                'telephone' => $row['telephone'] ?? '',
                'password' => bcrypt($row['password'] ?? Str::random(8)),
                'role_id' => 3,
                'etablissement_id' => $this->extraData['etablissement_id'] ?? 1,
            ]
        );

        $etudiant = Etudiant::firstOrCreate(
            ['user_id' => $user->id],
            [
                'nom' => $row['nom'] ?? '',
                'prenom' => $row['prenom'] ?? '',
                'nomArab' => $row['nomarab'] ?? '',
                'prenomArab' => $row['prenomarab'] ?? '',
                'dateNaissance' => $row['datenaissance'] ?? null,
                'villeNaissanceArb' => $row['villenaissancearb'] ?? '',
                'villeNaissanceFR' => $row['villenaissancefr'] ?? '',
                'cni' => $row['cni'] ?? '',
                'codeMassar' => $row['codemassar'] ?? '',
                'adress' => $row['adress'] ?? '',
                'paysArab' => $row['paysarab'] ?? '',
                'paysFr' => $row['paysfr'] ?? '',
                'handicap' => $row['handicap'] ?? false,
                'sexe' => $row['sexe'] ?? '',
                'bac' => $row['bac'] ?? '',
                'bac_2' => $row['bac_2'] ?? '',
                'bac_3' => $row['bac_3'] ?? '',
                'image_profile' => $row['image_profile'] ?? null,
                'niveau_id' => $this->extraData['niveau_id'],
                'filiere_id' => $this->extraData['filiere_id'],

            ]
        );

        Inscription::create([
            'date' => $row['date'] ?? now(),
            'etudiant_id' => $etudiant->id,
            'niveau_id' => $this->extraData['niveau_id'],
            'filiere_id' => $this->extraData['filiere_id'],
        ]);
    }
}
