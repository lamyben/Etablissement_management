<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Examen;
use Carbon\Carbon;

class UpdateExamStatus extends Command
{
    protected $signature = 'examens:update-status';
    protected $description = 'Met à jour l\'état des examens selon la date de fin';

    public function handle()
    {
        $examens = Examen::where('etat', true)->get();

        foreach ($examens as $examen) {
            if (Carbon::now()->gt(Carbon::parse($examen->date_fin))) {
                $examen->etat = false;
                $examen->save();
            }
        }

        $this->info('Statuts des examens mis à jour avec succès.');
    }
}
