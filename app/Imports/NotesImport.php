<?php
namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class NotesImport implements ToCollection, WithHeadingRow
{
    protected $filiere_id;
    protected array $errors = [];

    public function __construct($filiere_id)
    {
        $this->filiere_id = $filiere_id;
    }

  public function collection(Collection $rows)
{
    foreach ($rows as $index => $row) {
        $line = $index + 2; // ligne Excel (car la ligne 1 est l'en-tête)

        // Champs requis
        $required = ['etudiant_id', 'niveau_id', 'module_id', 'filiere_id', 'session', 'semestre'];
        foreach ($required as $field) {
            if (empty($row[$field])) {
                $this->errors[] = "Ligne {$line}: le champ {$field} est manquant.";
                continue 2; // passer à la ligne suivante
            }
        }

        // Vérifier la session
        if (!in_array($row['session'], ['normale', 'rattrapage'])) {
            $this->errors[] = "Ligne {$line}: session invalide (valeur : {$row['session']}).";
            continue;
        }

        // Vérifier si l'étudiant existe
        if (!\App\Models\Etudiant::find($row['etudiant_id'])) {
            $this->errors[] = "Ligne {$line}: etudiant_id {$row['etudiant_id']} introuvable.";
            continue;
        }

        // Vérifier si le module existe
        if (!\App\Models\Module::find($row['module_id'])) {
            $this->errors[] = "Ligne {$line}: module_id {$row['module_id']} introuvable.";
            continue;
        }

        // Insérer ou mettre à jour
        \App\Models\Note::updateOrCreate(
            [
                'etudiant_id' => $row['etudiant_id'],
                'niveau_id'   => $row['niveau_id'],
                'module_id'   => $row['module_id'],
                'element_id'  => $row['element_id'] ?? null,
                'filiere_id'  => $row['filiere_id'],
                'session'     => $row['session'],
                'semestre'    => $row['semestre'],
            ],
            [
                'note'        => $row['note'],
            ]
        );
    }
}


    public function getErrors()
    {
        return $this->errors;
    }
}
