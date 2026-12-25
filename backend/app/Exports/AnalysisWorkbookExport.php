<?php

namespace App\Exports;

class AnalysisWorkbookExport
{
    public function sheets(): array
    {
        return [
            new ContractsAnalysisExport('Contrats'),
            new DevisAnalysisExport('Devis'),
        ];
    }
}
