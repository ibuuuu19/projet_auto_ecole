<?php

namespace App\Http\Controllers;

use App\Exports\AnalysisWorkbookExport;
use App\Exports\ContractsAnalysisExport;
use App\Exports\DevisAnalysisExport;
use App\Imports\ContratsHistoriqueImport;
use App\Jobs\ExportForMLJob;
use App\Models\Contrat;
use App\Models\Devis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;

class ImportHistoriqueController extends Controller
{
    // ─────────────────────────────────────────────────────────────────
    // CHEMINS
    // ─────────────────────────────────────────────────────────────────

    /**
     * Chemin du CSV dans Laravel storage.
     */
    private function laravelCsvPath(): string
    {
        return Storage::disk('local')->path('ml/contrats_features.csv');
    }

    /**
     * Chemin du CSV dans le dossier Python.
     * Configurable via .env : ML_DATA_PATH=/home/ibrahima/projet_auto_ecole/python_app/app/data
     */
    private function pythonDataPath(): string
    {
        return rtrim(
            env('ML_DATA_PATH', base_path('/home/ibrahima/projet_auto_ecole/python_app/app/data')),
            '/'
        );
    }

    /**
     * URL de l'API ML Python.
     */
    private function mlApiUrl(): string
    {
        return rtrim(env('ML_API_URL', 'http://localhost:8001'), '/');
    }

    // ─────────────────────────────────────────────────────────────────
    // PAGE IMPORT
    // ─────────────────────────────────────────────────────────────────

    public function index()
    {
        $stats    = cache('import_last_stats.' . auth()->id());
        $mlStatus = $this->getMlStatus();
        $analysisStats = null;

        if (auth()->user()?->isSuperAdmin()) {
            $analysisStats = [
                'contrats_total' => Contrat::count(),
                'contrats_historiques' => Contrat::where('is_historique', true)->count(),
                'devis_total' => Devis::count(),
                'volume_contrats' => (float) Contrat::sum('montant_total'),
            ];
        }

        return view('import.historique', compact('stats', 'mlStatus', 'analysisStats'));
    }

    // ─────────────────────────────────────────────────────────────────
    // EXPORTS ANALYSE SUPER ADMIN
    // ─────────────────────────────────────────────────────────────────

    public function downloadAnalysisWorkbook()
    {
        $this->ensureSuperAdminAccess();

        $workbook = new AnalysisWorkbookExport();

        return $this->downloadWorkbookXlsx(
            'aefagaru_dataset_analyse_' . now()->format('Ymd_His'),
            $workbook->sheets()
        );
    }

    public function downloadContractsDatasetCsv()
    {
        $this->ensureSuperAdminAccess();

        return $this->downloadCsvDataset(
            'aefagaru_contrats_historique_' . now()->format('Ymd_His'),
            new ContractsAnalysisExport()
        );
    }

    public function downloadDevisDatasetCsv()
    {
        $this->ensureSuperAdminAccess();

        return $this->downloadCsvDataset(
            'aefagaru_devis_historique_' . now()->format('Ymd_His'),
            new DevisAnalysisExport()
        );
    }

    // ─────────────────────────────────────────────────────────────────
    // IMPORT EXCEL
    // ─────────────────────────────────────────────────────────────────

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fichier' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:10240'],
        ], [
            'fichier.required' => 'Veuillez sélectionner un fichier Excel.',
            'fichier.mimes'    => 'Le fichier doit être au format .xlsx, .xls ou .csv.',
            'fichier.max'      => 'Le fichier ne peut pas dépasser 10 Mo.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $file = $request->file('fichier');
        $path = $file->storeAs(
            'imports/historique',
            'import_' . auth()->id() . '_' . now()->format('Ymd_His') . '.' . $file->extension(),
            'local'
        );

        try {
            $importer = new ContratsHistoriqueImport(auth()->id());
            Excel::import($importer, Storage::disk('local')->path($path));
            $stats = $importer->getStats();

            cache(['import_last_stats.' . auth()->id() => $stats], now()->addMinutes(30));

            // Lance l'export ML si données importées
            if ($stats['created'] + $stats['updated'] > 0) {
                ExportForMLJob::dispatch(auth()->id());
            }

            $message = sprintf('%d créés, %d mis à jour, %d ignorés.', $stats['created'], $stats['updated'], $stats['skipped']);
            return redirect()->route('import.historique.index')->with('success', "Import terminé — {$message}");

        } catch (\Exception $e) {
            \Log::error('Import historique échec : ' . $e->getMessage());
            return back()->with('error', 'Erreur lors de l\'import : ' . $e->getMessage());
        } finally {
            Storage::disk('local')->delete($path);
        }
    }

    // ─────────────────────────────────────────────────────────────────
    // EXPORT CSV → PYTHON (appelé depuis index contrats ET import page)
    // ─────────────────────────────────────────────────────────────────

    /**
     * Exporte SYNCHRONEMENT les contrats vers CSV + copie dans Python.
     * Pour les petits volumes (< 5000 contrats), c'est assez rapide.
     */
    public function exportAndSync(Request $request)
    {
        try {
            // 1. Lance l'export (synchrone pour avoir le CSV tout de suite)
            $job = new ExportForMLJob(auth()->id());
            $job->handle();

            // 2. Copie le CSV vers le dossier Python
            $syncResult = $this->syncCsvToPython();

            $response = [
                'status'    => 'success',
                'message'   => 'CSV exporté et synchronisé avec l\'API Python.',
                'csv_synced'=> $syncResult['success'],
                'csv_path'  => $syncResult['path'] ?? null,
            ];

            // Récupère les métadonnées de l'export
            $metaPath = storage_path('app/local/ml/export_meta.json');
            if (file_exists($metaPath)) {
                $meta = json_decode(file_get_contents($metaPath), true);
                $response['nb_contrats']     = $meta['nb_lignes']      ?? 0;
                $response['nb_normaux']      = $meta['nb_normaux']     ?? 0;
                $response['nb_historiques']  = $meta['nb_historiques'] ?? 0;
                $response['montant_moyen']   = $meta['montant_moyen']  ?? 0;
            }

            if ($request->expectsJson()) {
                return response()->json($response);
            }

            return redirect()->route('contrats.index')
                ->with('success', "CSV ML prêt — {$response['nb_contrats']} contrats exportés.");

        } catch (\Exception $e) {
            \Log::error('ExportAndSync ML : ' . $e->getMessage());
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
            return back()->with('error', 'Erreur export ML : ' . $e->getMessage());
        }
    }

    /**
     * Copie le CSV Laravel → dossier Python.
     * Retourne ['success' => bool, 'path' => string]
     */
    private function syncCsvToPython(): array
    {
        $src  = $this->laravelCsvPath();
        $dest = $this->pythonDataPath() . '/contrats_features.csv';

        if (!file_exists($src)) {
            return ['success' => false, 'error' => 'CSV source introuvable : ' . $src];
        }

        // Crée le dossier Python/data si nécessaire
        $dir = dirname($dest);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $ok = copy($src, $dest);
        \Log::info("SyncCsvToPython : " . ($ok ? "OK → {$dest}" : "ÉCHEC"));

        return ['success' => $ok, 'path' => $dest];
    }

    // ─────────────────────────────────────────────────────────────────
    // ENTRAÎNEMENT ML
    // ─────────────────────────────────────────────────────────────────

    /**
     * 1. Exporte + sync CSV, 2. Appelle POST /train sur l'API Python.
     */
    public function trainModel(Request $request)
    {
        try {
            // Étape 1 : export + sync
            $job = new ExportForMLJob(auth()->id());
            $job->handle();
            $syncResult = $this->syncCsvToPython();

            if (!$syncResult['success']) {
                return response()->json([
                    'error' => 'Impossible de copier le CSV vers Python : ' . ($syncResult['error'] ?? 'inconnu')
                ], 500);
            }

            // Étape 2 : entraînement via API Python
            $response = Http::timeout(120)->post($this->mlApiUrl() . '/train');

            if ($response->failed()) {
                return response()->json([
                    'error' => 'API ML retourne une erreur : ' . $response->status() . ' — ' . $response->body()
                ], 503);
            }

            $data = $response->json();

            return response()->json([
                'status'      => 'success',
                'message'     => sprintf(
                    'Modèle entraîné — MAE: %s FCFA · R²: %s · %s échantillons',
                    number_format($data['mae'] ?? 0, 0, ',', ' '),
                    number_format($data['r2']  ?? 0, 3),
                    number_format($data['nb_samples'] ?? 0, 0, ',', ' ')
                ),
                'mae'         => $data['mae']        ?? null,
                'r2'          => $data['r2']         ?? null,
                'cv_mae'      => $data['cv_mae']     ?? null,
                'nb_samples'  => $data['nb_samples'] ?? null,
                'trained_at'  => $data['trained_at'] ?? null,
            ]);

        } catch (\Exception $e) {
            \Log::error('TrainModel ML : ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // ─────────────────────────────────────────────────────────────────
    // PRÉDICTIONS
    // ─────────────────────────────────────────────────────────────────

    public function getPredictions(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'client_id'  => 'required|exists:clients,id',
            'voiture_id' => 'nullable|exists:voitures,id',
            'mois'       => 'nullable|integer|min:1|max:12',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        try {
            $client = \App\Models\Client::with('contrats.voiture')->findOrFail($request->client_id);
            $voiture = $request->voiture_id
                ? \App\Models\Voiture::find($request->voiture_id)
                : null;

            $payload = [
                'client_id'                    => $client->id,
                'nombre_contrats'              => $client->contrats->count(),
                'montant_moyen'                => round($client->contrats->avg('montant_total') ?? 0, 2),
                'duree_moyenne_jours'          => round($client->contrats->avg('jours') ?? 7, 2),
                'dernier_contrat_il_y_a_jours' => (int) (optional(
                    $client->contrats->sortByDesc('date_fin')->first()?->date_fin
                )?->diffInDays(now()) ?? 999),
                'mois_cible'                   => $request->mois ?? now()->month,
                'nb_jours_prevu'               => $request->nb_jours ?? 7,
                'type_contrat_enc'             => $request->type_contrat_enc ?? 0,
                'voiture_id'                   => $request->voiture_id,
                'voiture_age'                  => $voiture
                    ? max(0, now()->year - (int) ($voiture->annee ?? now()->year))
                    : 3,
                'voiture_tarif_journalier'     => (float) ($voiture?->tarif_journalier ?? 0),
                'voiture_km'                   => (int)   ($voiture?->kilometrage ?? 0),
                'voiture_carburant_enc'        => ['essence'=>0,'diesel'=>1,'hybride'=>2,'electrique'=>3][$voiture?->carburant ?? ''] ?? 0,
                'voiture_transmission_enc'     => ['manuelle'=>0,'automatique'=>1][$voiture?->transmission ?? ''] ?? 0,
            ];

            $response = Http::timeout(15)->post($this->mlApiUrl() . '/predict', $payload);

            if ($response->failed()) {
                return response()->json(['error' => 'Service ML indisponible. ' . $response->body()], 503);
            }

            return response()->json($response->json());

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // ─────────────────────────────────────────────────────────────────
    // STATUTS
    // ─────────────────────────────────────────────────────────────────

    /**
     * Statut du dernier export (polling AJAX).
     */
    public function exportStatus()
    {
            // ✅
        $metaPath = Storage::disk('local')->path('ml/export_meta.json');
        $csvPath  = $this->laravelCsvPath();

        if (!file_exists($metaPath)) {
            return response()->json(['status' => 'no_export']);
        }

        $meta = json_decode(file_get_contents($metaPath), true);
        $meta['csv_exists']      = file_exists($csvPath);
        $meta['csv_size_kb']     = $meta['csv_exists'] ? round(filesize($csvPath) / 1024, 1) : 0;
        $meta['python_synced']   = file_exists($this->pythonDataPath() . '/contrats_features.csv');
        $meta['ml_api_url']      = $this->mlApiUrl();

        return response()->json(['status' => 'ready', ...$meta]);
    }

    /**
     * Statut du modèle ML (via API Python).
     */
    public function getMlStatus(): array
    {
        try {
            $response = Http::timeout(3)->get($this->mlApiUrl() . '/');
            if ($response->ok()) {
                return $response->json() + ['api_online' => true];
            }
        } catch (\Exception $e) {}
        return ['api_online' => false, 'model_ready' => false];
    }

    /**
     * Déclenche l'export depuis contrats/index (async via queue).
     */
    public function exportFromIndex(Request $request)
    {
        ExportForMLJob::dispatch(auth()->id());

        $msg = 'Export ML lancé en arrière-plan.';

        if ($request->expectsJson()) {
            return response()->json(['status' => 'dispatched', 'message' => $msg]);
        }
        return redirect()->route('contrats.index')->with('success', $msg);
    }

    /**
     * Télécharge le template Excel vierge.
     */
    public function downloadTemplate()
    {
        $path = public_path('templates/import_contrats_template.xlsx');
        if (!file_exists($path)) {
            return back()->with('error', 'Template non disponible. Contactez l\'administrateur.');
        }
        return response()->download($path, 'template_import_historique_aefagaru.xlsx');
    }

    private function ensureSuperAdminAccess(): void
    {
        abort_unless(
            auth()->user()?->isSuperAdmin(),
            403,
            'Fonction réservée aux super admins.'
        );
    }

    private function downloadWorkbookXlsx(string $filename, array $exports)
    {
        $tempDir = storage_path('app/tmp');

        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $tempPath = $tempDir . '/' . $filename . '.xlsx';
        $zip = new \ZipArchive();

        if ($zip->open($tempPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            abort(500, 'Impossible de générer le fichier Excel.');
        }

        $sheetDefinitions = [];
        $sheetRelationshipXml = '';
        $sheetWorkbookXml = '';
        $contentTypeOverrides = '';

        foreach (array_values($exports) as $index => $export) {
            $sheetId = $index + 1;
            $sheetName = $this->sanitizeWorksheetTitle($export->title(), $sheetId);
            $sheetDefinitions[] = [
                'id' => $sheetId,
                'name' => $sheetName,
                'rows' => $export->toArray(),
            ];

            $sheetRelationshipXml .= '<Relationship Id="rId' . $sheetId . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . $sheetId . '.xml"/>';
            $sheetWorkbookXml .= '<sheet name="' . $this->escapeXml($sheetName) . '" sheetId="' . $sheetId . '" r:id="rId' . $sheetId . '"/>';
            $contentTypeOverrides .= '<Override PartName="/xl/worksheets/sheet' . $sheetId . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
        }

        $zip->addFromString('[Content_Types].xml', $this->buildContentTypesXml($contentTypeOverrides));
        $zip->addFromString('_rels/.rels', $this->buildRootRelationshipsXml());
        $zip->addFromString('docProps/app.xml', $this->buildAppPropertiesXml($sheetDefinitions));
        $zip->addFromString('docProps/core.xml', $this->buildCorePropertiesXml());
        $zip->addFromString('xl/workbook.xml', $this->buildWorkbookXml($sheetWorkbookXml));
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->buildWorkbookRelationshipsXml($sheetRelationshipXml));
        $zip->addFromString('xl/styles.xml', $this->buildStylesXml());

        foreach ($sheetDefinitions as $sheetDefinition) {
            $zip->addFromString(
                'xl/worksheets/sheet' . $sheetDefinition['id'] . '.xml',
                $this->buildWorksheetXml($sheetDefinition['rows'])
            );
        }

        $zip->close();

        return response()->download(
            $tempPath,
            $filename . '.xlsx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        )->deleteFileAfterSend(true);
    }

    private function downloadCsvDataset(string $filename, object $export)
    {
        return response()->streamDownload(function () use ($export) {
            $handle = fopen('php://output', 'w');

            fwrite($handle, "\xEF\xBB\xBF");

            foreach ($export->toArray() as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);
        }, $filename . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
            'Pragma' => 'public',
            'Expires' => '0',
        ]);
    }

    private function buildWorksheetXml(array $rows): string
    {
        $rowXml = '';

        foreach ($rows as $rowIndex => $row) {
            $cellsXml = '';

            foreach (array_values($row) as $columnIndex => $value) {
                $cellRef = $this->excelColumnName($columnIndex) . ($rowIndex + 1);

                if (is_null($value) || $value === '') {
                    $cellsXml .= '<c r="' . $cellRef . '" t="inlineStr"><is><t></t></is></c>';
                    continue;
                }

                if (is_int($value) || is_float($value)) {
                    $cellsXml .= '<c r="' . $cellRef . '"><v>' . $value . '</v></c>';
                    continue;
                }

                $text = $this->escapeXml((string) $value);
                $cellsXml .= '<c r="' . $cellRef . '" t="inlineStr"><is><t xml:space="preserve">' . $text . '</t></is></c>';
            }

            $rowXml .= '<row r="' . ($rowIndex + 1) . '">' . $cellsXml . '</row>';
        }

        $lastColumn = $this->excelColumnName(max(count($rows[0] ?? [0]) - 1, 0));
        $lastRow = max(count($rows), 1);
        $autoFilter = 'A1:' . $lastColumn . $lastRow;

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            . '<sheetFormatPr defaultRowHeight="15"/>'
            . '<sheetData>' . $rowXml . '</sheetData>'
            . '<autoFilter ref="' . $autoFilter . '"/>'
            . '</worksheet>';
    }

    private function buildWorkbookXml(string $sheetWorkbookXml): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<fileVersion appName="AE-Fagaru"/>'
            . '<workbookPr date1904="false"/>'
            . '<bookViews><workbookView xWindow="0" yWindow="0" windowWidth="24000" windowHeight="14000"/></bookViews>'
            . '<sheets>' . $sheetWorkbookXml . '</sheets>'
            . '</workbook>';
    }

    private function buildWorkbookRelationshipsXml(string $sheetRelationshipXml): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . $sheetRelationshipXml
            . '<Relationship Id="rId' . (substr_count($sheetRelationshipXml, '<Relationship') + 1) . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';
    }

    private function buildContentTypesXml(string $contentTypeOverrides): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '<Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>'
            . '<Override PartName="/docProps/app.xml" ContentType="application/vnd.openxmlformats-officedocument.extended-properties+xml"/>'
            . $contentTypeOverrides
            . '</Types>';
    }

    private function buildRootRelationshipsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/package/2006/relationships/metadata/core-properties" Target="docProps/core.xml"/>'
            . '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/extended-properties" Target="docProps/app.xml"/>'
            . '</Relationships>';
    }

    private function buildAppPropertiesXml(array $sheetDefinitions): string
    {
        $titles = '';

        foreach ($sheetDefinitions as $sheetDefinition) {
            $titles .= '<vt:lpstr>' . $this->escapeXml($sheetDefinition['name']) . '</vt:lpstr>';
        }

        $sheetCount = count($sheetDefinitions);

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Properties xmlns="http://schemas.openxmlformats.org/officeDocument/2006/extended-properties" xmlns:vt="http://schemas.openxmlformats.org/officeDocument/2006/docPropsVTypes">'
            . '<Application>AE-Fagaru</Application>'
            . '<HeadingPairs><vt:vector size="2" baseType="variant"><vt:variant><vt:lpstr>Worksheets</vt:lpstr></vt:variant><vt:variant><vt:i4>' . $sheetCount . '</vt:i4></vt:variant></vt:vector></HeadingPairs>'
            . '<TitlesOfParts><vt:vector size="' . $sheetCount . '" baseType="lpstr">' . $titles . '</vt:vector></TitlesOfParts>'
            . '</Properties>';
    }

    private function buildCorePropertiesXml(): string
    {
        $timestamp = now()->utc()->format('Y-m-d\TH:i:s\Z');

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:dcterms="http://purl.org/dc/terms/" xmlns:dcmitype="http://purl.org/dc/dcmitype/" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">'
            . '<dc:creator>AE-Fagaru</dc:creator>'
            . '<cp:lastModifiedBy>AE-Fagaru</cp:lastModifiedBy>'
            . '<dc:title>Dataset analytique AE-Fagaru</dc:title>'
            . '<dc:description>Historique des contrats et devis pour analyses et prédictions.</dc:description>'
            . '<dcterms:created xsi:type="dcterms:W3CDTF">' . $timestamp . '</dcterms:created>'
            . '<dcterms:modified xsi:type="dcterms:W3CDTF">' . $timestamp . '</dcterms:modified>'
            . '</cp:coreProperties>';
    }

    private function buildStylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="1"><font><sz val="11"/><name val="Calibri"/></font></fonts>'
            . '<fills count="1"><fill><patternFill patternType="none"/></fill></fills>'
            . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/></cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            . '</styleSheet>';
    }

    private function sanitizeWorksheetTitle(string $title, int $sheetId): string
    {
        $sanitized = preg_replace('/[\\\\\\/*\\?:\\[\\]]/', ' ', $title);
        $sanitized = trim(preg_replace('/\s+/', ' ', $sanitized ?? ''));

        if ($sanitized === '') {
            $sanitized = 'Feuille ' . $sheetId;
        }

        return mb_substr($sanitized, 0, 31);
    }

    private function escapeXml(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private function excelColumnName(int $index): string
    {
        $name = '';
        $index = max(0, $index);

        do {
            $name = chr(($index % 26) + 65) . $name;
            $index = intdiv($index, 26) - 1;
        } while ($index >= 0);

        return $name;
    }
}
