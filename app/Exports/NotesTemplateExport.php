<?php


// app/Exports/NotesTemplateExport.php
namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class NotesTemplateExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function __construct(
        protected Collection $rows
    ) {}

    public function collection()
    {
        return $this->rows;
    }

    public function headings(): array
    {
        return [
           
            'niveau',
            'niveau_id',
            'session',
            'semestre',
            'module',
            'module_id',
            'element',
            'element_id',
            'filiere',
            'filiere_id',
            'etudiant_id',
            'codeMassar',
            'cni',
            'nom',
            'prenom',
            'note', 
        ];
    }
}
