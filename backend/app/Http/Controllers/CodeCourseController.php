<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CodeCourseController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        abort_unless($user && $user->canAccessCodeCoursePage(), 403, 'Accès réservé aux administrateurs et aux clients autorisés après paiement.');

        $lessons = collect($this->buildLessons());

        $sections = $lessons
            ->groupBy('section')
            ->map(function ($items, $section) {
                $first = $items->first();

                return [
                    'id' => Str::slug((string) $section),
                    'title' => $section,
                    'intro' => $first['section_intro'] ?? '',
                    'count' => $items->count(),
                    'lessons' => $items->values(),
                ];
            })
            ->values();

        [$pendingClients, $grantedClients] = $user->canManageCodeCourse()
            ? $this->buildAccessLists()
            : [collect(), collect()];

        return view('code-course.index', [
            'user' => $user,
            'sections' => $sections,
            'lessons' => $lessons,
            'pendingClients' => $pendingClients,
            'grantedClients' => $grantedClients,
        ]);
    }

    public function media(Request $request, int $index): BinaryFileResponse
    {
        $user = $request->user();

        abort_unless($user && $user->canAccessCodeCoursePage(), 403, 'Accès non autorisé à la ressource.');

        $lessons = $this->buildLessons();
        $lesson = $lessons[$index - 1] ?? null;

        abort_unless($lesson && is_file($lesson['path']), 404, 'Image de cours introuvable.');

        return response()->file($lesson['path'], [
            'Cache-Control' => 'private, max-age=3600, must-revalidate',
        ]);
    }

    public function grant(Request $request, User $user)
    {
        $admin = $request->user();
        $this->abortUnlessManager($admin);

        abort_if($user->canManageCodeCourse(), 422, 'Cette autorisation est réservée aux comptes clients.');
        abort_unless($user->hasPaidCodeCourseEligibility(), 422, 'Le client doit avoir un paiement encaissé avant d’accéder au cours.');

        $user->forceFill([
            'code_course_access_granted_at' => now(),
            'code_course_access_granted_by' => $admin->id,
        ])->save();

        return back()->with('success', "L'accès au cours de code a été accordé à {$user->name}.");
    }

    public function revoke(Request $request, User $user)
    {
        $this->abortUnlessManager($request->user());

        abort_if($user->canManageCodeCourse(), 422, 'Impossible de retirer cet accès à un compte administrateur.');

        $user->forceFill([
            'code_course_access_granted_at' => null,
            'code_course_access_granted_by' => null,
        ])->save();

        return back()->with('success', "L'accès au cours de code a été retiré pour {$user->name}.");
    }

    private function abortUnlessManager(?User $user): void
    {
        abort_unless($user && $user->canManageCodeCourse(), 403, 'Seuls les administrateurs peuvent gérer cet accès.');
    }

    private function buildAccessLists(): array
    {
        $eligibleClients = Client::query()
            ->with([
                'user:id,name,email,code_course_access_granted_at,code_course_access_granted_by',
                'user.codeCourseGrantor:id,name',
            ])
            ->whereNotNull('user_id')
            ->whereHas('contrats', function ($query) {
                $query->whereNotNull('montant_encaisse')
                    ->where('montant_encaisse', '>', 0);
            })
            ->withCount([
                'contrats as paid_contracts_count' => function ($query) {
                    $query->whereNotNull('montant_encaisse')
                        ->where('montant_encaisse', '>', 0);
                },
            ])
            ->withSum([
                'contrats as total_paid_amount' => function ($query) {
                    $query->whereNotNull('montant_encaisse')
                        ->where('montant_encaisse', '>', 0);
                },
            ], 'montant_encaisse')
            ->orderBy('nom')
            ->get()
            ->filter(fn (Client $client) => $client->user !== null)
            ->values();

        $pendingClients = $eligibleClients
            ->filter(fn (Client $client) => blank($client->user->code_course_access_granted_at))
            ->values();

        $grantedClients = $eligibleClients
            ->filter(fn (Client $client) => filled($client->user->code_course_access_granted_at))
            ->values();

        return [$pendingClients, $grantedClients];
    }

    private function buildLessons(): array
    {
        $directory = $this->courseDirectory();
        $files = glob($directory . DIRECTORY_SEPARATOR . '*.jpeg') ?: [];

        $files = array_values(array_filter($files, function (string $path) {
            return is_file($path) && basename($path) !== '_contact_sheet.jpg';
        }));

        natcasesort($files);
        $files = array_values($files);

        $metadata = $this->lessonMetadata();
        $lessons = [];

        foreach ($files as $index => $path) {
            $meta = $metadata[$index] ?? [
                'section' => 'Révisions',
                'section_intro' => 'Planche complémentaire du dossier de cours.',
                'title' => 'Planche de révision',
                'subtitle' => 'Support visuel à commenter avec le moniteur.',
                'summary' => 'Cette image complète les rappels essentiels du cours de code.',
                'details' => [
                    'Identifier le type de signal ou de marquage présenté.',
                    'Relier chaque symbole à la bonne règle de conduite.',
                    'S’entraîner à reformuler la consigne avec ses propres mots.',
                ],
                'highlight' => 'Toujours vérifier le contexte exact du panneau avant d’appliquer la règle.',
            ];

            $lessons[] = array_merge($meta, [
                'index' => $index + 1,
                'filename' => basename($path),
                'path' => $path,
                'image_url' => route('code-course.media', ['index' => $index + 1]),
            ]);
        }

        return $lessons;
    }

    private function courseDirectory(): string
    {
        return dirname(base_path()) . DIRECTORY_SEPARATOR . 'cours_code_AE_fagaru';
    }

    private function lessonMetadata(): array
    {
        return [
            [
                'section' => 'Priorités et circulation',
                'section_intro' => 'Comprendre qui passe en premier est indispensable pour éviter les conflits et les accidents.',
                'title' => 'Cas de priorité absolue',
                'subtitle' => 'Agent, feu vert, priorité ponctuelle et route prioritaire.',
                'summary' => 'Cette planche montre les situations où votre passage est prioritaire sans ambiguïté, à condition de rester attentif aux autres usagers.',
                'details' => [
                    'Un agent de circulation qui autorise le passage prime sur les autres signaux.',
                    'Le feu vert vous autorise à avancer, mais sans oublier les piétons et les changements de voie.',
                    'Les panneaux de priorité ponctuelle et de route prioritaire vous donnent l’avantage à l’intersection.',
                ],
                'highlight' => 'Même avec la priorité, on garde une allure de contrôle et on vérifie que les autres usagers ont compris.',
            ],
            [
                'section' => 'Priorités et circulation',
                'section_intro' => 'Comprendre qui passe en premier est indispensable pour éviter les conflits et les accidents.',
                'title' => 'Priorité à droite et cas d’effacement',
                'subtitle' => 'Dos de l’agent, feu rouge, stop, cédez-le-passage, véhicules prioritaires et tramway.',
                'summary' => 'L’image explique les cas où vous devez céder le passage malgré votre envie d’avancer.',
                'details' => [
                    'Quand l’agent vous tourne le dos ou vous fait face, vous devez vous arrêter.',
                    'Au feu rouge, au stop et au cédez-le-passage, la règle d’arrêt ou de cession s’applique strictement.',
                    'Les véhicules prioritaires en intervention et les tramways imposent une vigilance particulière.',
                ],
                'highlight' => 'Retenez qu’un usager prioritaire en intervention se laisse toujours passer, même si vous pensez être engagé.',
            ],
            [
                'section' => 'Obligations et prescriptions',
                'section_intro' => 'Les panneaux bleus ronds imposent une conduite ou un comportement précis.',
                'title' => 'Panneaux d’obligation',
                'subtitle' => 'Sens imposés, contournements, minimums, pistes réservées et équipements requis.',
                'summary' => 'Cette planche regroupe les obligations de direction et les prescriptions de circulation que le conducteur doit appliquer immédiatement.',
                'details' => [
                    'Les flèches blanches imposent la direction à suivre ou le côté par lequel contourner un obstacle.',
                    'Certains panneaux imposent une vitesse minimale ou réservent une voie à des catégories précises d’usagers.',
                    'D’autres obligent l’équipement du véhicule, comme les chaînes en montagne ou l’allumage des feux.',
                ],
                'highlight' => 'Un panneau d’obligation ne suggère pas: il impose une action ou une trajectoire.',
            ],
            [
                'section' => 'Indication, services et repérage',
                'section_intro' => 'Les panneaux bleus carrés ou rectangulaires informent, orientent ou signalent un service.',
                'title' => 'Panneaux d’indication',
                'subtitle' => 'Sens unique, voies réservées, stationnement, autoroute, impasse et priorités particulières.',
                'summary' => 'L’image regroupe des panneaux d’indication utiles pour comprendre l’organisation de la route et les services disponibles.',
                'details' => [
                    'Ils renseignent sur la structure de circulation: sens unique, voie de détresse, voie réservée ou arrêt d’urgence.',
                    'Ils signalent aussi les services et emplacements: taxis, arrêt de bus, parking, télépéage ou passage piéton.',
                    'On y voit enfin des indications de statut de route comme l’entrée ou la sortie d’autoroute.',
                ],
                'highlight' => 'Un panneau d’indication informe le conducteur pour mieux anticiper, même s’il n’interdit pas toujours.',
            ],
            [
                'section' => 'Indication, services et repérage',
                'section_intro' => 'Les panneaux bleus carrés ou rectangulaires informent, orientent ou signalent un service.',
                'title' => 'Signaux de direction et de localisation',
                'subtitle' => 'Pré-signalisation, agglomération, repères de route et destinations.',
                'summary' => 'Cette planche aide à lire les panneaux d’orientation et à comprendre comment se repérer sur le réseau.',
                'details' => [
                    'Les panneaux directionnels annoncent les destinations, bifurcations et changements d’itinéraire.',
                    'Les panneaux d’agglomération indiquent l’entrée ou la sortie d’une zone bâtie et influencent les vitesses.',
                    'Les repères de route et de localisation permettent de se situer précisément sur un axe ou un échangeur.',
                ],
                'highlight' => 'Bien lire la couleur, la forme et la position des panneaux évite les changements de file tardifs.',
            ],
            [
                'section' => 'Indication, services et repérage',
                'section_intro' => 'Les panneaux bleus carrés ou rectangulaires informent, orientent ou signalent un service.',
                'title' => 'Services, itinéraires et zones repérées',
                'subtitle' => 'Aires de services, secours, santé, itinéraires et localisation urbaine.',
                'summary' => 'L’image rassemble des panneaux utiles pour identifier les services à proximité et mieux comprendre l’environnement routier.',
                'details' => [
                    'Les pictogrammes bleus indiquent les services disponibles: soins, repas, hébergement, carburant ou accessibilité.',
                    'Les panneaux d’itinéraire proposent des parcours conseillés ou de délestage.',
                    'Les panneaux de localisation situent une commune, une zone, une barrière ou un point stratégique.',
                ],
                'highlight' => 'Ces panneaux sont précieux pour anticiper une pause, un besoin ou une sortie sans stress.',
            ],
            [
                'section' => 'Interdictions, limitations et fins de prescription',
                'section_intro' => 'Les panneaux bordés de rouge limitent, interdisent ou signalent la fin d’une prescription.',
                'title' => 'Restrictions particulières et fins de prescription',
                'subtitle' => 'Matières dangereuses, vitesse, tonnage, sens inverse, postes de contrôle et fin d’interdiction.',
                'summary' => 'Cette planche montre plusieurs interdictions spécifiques ainsi que les panneaux qui mettent fin à une règle précédente.',
                'details' => [
                    'On y voit des interdictions liées à la nature du véhicule, au tonnage ou au transport de matières dangereuses.',
                    'Les vitesses limitées peuvent être permanentes, temporaires ou appliquées sur une distance précise.',
                    'Les panneaux barrés de noir indiquent la fin d’une limitation, d’une interdiction de dépasser ou d’un signal sonore interdit.',
                ],
                'highlight' => 'Le panonceau ou la barre de fin modifie beaucoup le sens du panneau: il faut toujours le lire en entier.',
            ],
            [
                'section' => 'Marquages au sol et lecture de chaussée',
                'section_intro' => 'Le marquage au sol complète les panneaux et organise concrètement la circulation sur la chaussée.',
                'title' => 'Lignes et marquages de la chaussée',
                'subtitle' => 'Ligne continue, discontinue, axes, zébras et guidage dans l’intersection.',
                'summary' => 'Cette fiche montre comment les lignes au sol orientent les trajectoires, les dépassements et les zones à ne pas franchir.',
                'details' => [
                    'La ligne continue interdit le franchissement alors que la ligne discontinue l’autorise sous conditions.',
                    'Les flèches au sol préparent les mouvements à venir: tourner, continuer ou se rabattre.',
                    'Les zébras et zones hachurées matérialisent des espaces à ne pas occuper ou à contourner.',
                ],
                'highlight' => 'Avant de tourner ou dépasser, on lit toujours les lignes au sol autant que les panneaux.',
            ],
            [
                'section' => 'Dangers et signaux d’alerte',
                'section_intro' => 'Les triangles de danger préviennent d’un risque proche et exigent une adaptation immédiate.',
                'title' => 'Dangers, balises et premiers repères visuels',
                'subtitle' => 'Animaux, passage à niveau, travaux, chaussée glissante, rétrécissement et balisage.',
                'summary' => 'Cette image rassemble plusieurs panneaux de danger ainsi que quelques repères de chantier ou de signalisation temporaire.',
                'details' => [
                    'Les triangles annoncent un risque précis: animaux, route glissante, travaux, dos-d’âne ou rétrécissement.',
                    'Les balises et cônes complètent la signalisation en cas de chantier ou de modification provisoire.',
                    'Le conducteur doit réduire l’allure et chercher le danger réel représenté par le pictogramme.',
                ],
                'highlight' => 'Un panneau de danger n’interdit pas, mais il annonce un risque qui impose d’anticiper.',
            ],
            [
                'section' => 'Interdictions, limitations et fins de prescription',
                'section_intro' => 'Les panneaux bordés de rouge limitent, interdisent ou signalent la fin d’une prescription.',
                'title' => 'Arrêt et stationnement interdits',
                'subtitle' => 'Différence entre arrêt interdit, stationnement interdit et fin de zone d’interdiction.',
                'summary' => 'La fiche permet de distinguer ce qu’on a le droit de faire ou non lorsqu’on s’arrête sur la voie publique.',
                'details' => [
                    'Le stationnement interdit autorise en principe un arrêt très bref sans quitter le véhicule.',
                    'L’arrêt interdit est plus strict: on ne doit ni immobiliser ni déposer des passagers hors exception.',
                    'Les zones et fins de zone prolongent ou terminent l’effet des interdictions sur un périmètre donné.',
                ],
                'highlight' => 'Confondre arrêt et stationnement est une erreur fréquente à l’examen comme sur la route.',
            ],
            [
                'section' => 'Dangers et signaux d’alerte',
                'section_intro' => 'Les triangles de danger préviennent d’un risque proche et exigent une adaptation immédiate.',
                'title' => 'Triangles de danger du code de la route',
                'subtitle' => 'Virages, cassis, rétrécissements, carrefours, traversées et risques d’environnement.',
                'summary' => 'Cette planche constitue un panorama classique des principaux panneaux de danger à connaître.',
                'details' => [
                    'Chaque triangle annonce un type de risque différent: géométrie de route, croisement, usagers vulnérables ou conditions de sol.',
                    'Le conducteur doit identifier rapidement le symbole pour choisir la bonne réaction.',
                    'Ces panneaux servent surtout à préparer sa vitesse, sa trajectoire et son niveau d’attention.',
                ],
                'highlight' => 'À l’examen, savoir nommer le danger et expliquer la réaction attendue fait la différence.',
            ],
            [
                'section' => 'Obligations et prescriptions',
                'section_intro' => 'Les panneaux bleus ronds imposent une conduite ou un comportement précis.',
                'title' => 'Obligations: fiche de synthèse',
                'subtitle' => 'Rappel visuel des obligations de circulation et des restrictions de voie.',
                'summary' => 'Cette planche reprend les obligations essentielles pour faciliter la mémorisation par répétition.',
                'details' => [
                    'On y retrouve les directions imposées et les contournements à respecter.',
                    'Les symboles sur fond bleu rappellent aussi les catégories d’usagers autorisées ou obligées.',
                    'La fiche sert de support de révision rapide avant un test ou une séance de code.',
                ],
                'highlight' => 'La répétition des séries d’obligations aide à ne pas les confondre avec les indications bleues.',
            ],
            [
                'section' => 'Interdictions, limitations et fins de prescription',
                'section_intro' => 'Les panneaux bordés de rouge limitent, interdisent ou signalent la fin d’une prescription.',
                'title' => 'Distances d’arrêt selon la vitesse',
                'subtitle' => 'Temps de réaction, distance de freinage et distance totale d’arrêt.',
                'summary' => 'L’image montre comment la distance d’arrêt augmente fortement quand la vitesse monte.',
                'details' => [
                    'La distance d’arrêt additionne la distance parcourue pendant la réaction et celle du freinage.',
                    'Plus la vitesse augmente, plus la distance totale croît rapidement.',
                    'Cette notion est essentielle pour respecter les distances de sécurité et adapter son allure.',
                ],
                'highlight' => 'Garder ses distances n’est pas un conseil abstrait: c’est une conséquence directe de la physique.',
            ],
            [
                'section' => 'Priorités et circulation',
                'section_intro' => 'Comprendre qui passe en premier est indispensable pour éviter les conflits et les accidents.',
                'title' => 'Priorité absolue: fiche de rappel',
                'subtitle' => 'Retour sur les priorités liées aux agents, feux et routes prioritaires.',
                'summary' => 'Cette image reprend les cas de priorité absolue pour ancrer les réflexes de lecture aux intersections.',
                'details' => [
                    'On révise l’ordre de priorité entre agent, feu et panneau.',
                    'La fiche aide à reconnaître visuellement les situations où l’on peut s’engager.',
                    'Elle insiste sur la nécessité de vérifier l’environnement malgré la priorité.',
                ],
                'highlight' => 'La priorité ne dispense jamais du contrôle visuel avant d’entrer dans le carrefour.',
            ],
            [
                'section' => 'Indication, services et repérage',
                'section_intro' => 'Les panneaux bleus carrés ou rectangulaires informent, orientent ou signalent un service.',
                'title' => 'Direction et localisation: rappel ciblé',
                'subtitle' => 'Lecture rapide des destinations, axes et panneaux de repérage.',
                'summary' => 'Cette planche sert de révision sur les panneaux qui guident le conducteur dans son itinéraire.',
                'details' => [
                    'Elle montre comment lire les destinations avant une bifurcation.',
                    'Elle rappelle la logique des panneaux d’agglomération et de localisation.',
                    'Elle entraîne à anticiper la bonne file bien avant l’intersection.',
                ],
                'highlight' => 'Plus un panneau de direction est lu tôt, moins la manœuvre sera brusque ensuite.',
            ],
            [
                'section' => 'Priorités et circulation',
                'section_intro' => 'Comprendre qui passe en premier est indispensable pour éviter les conflits et les accidents.',
                'title' => 'Priorité à droite et cas d’arrêt: rappel',
                'subtitle' => 'Nouvelle série de situations où il faut céder le passage.',
                'summary' => 'Cette fiche renforce la reconnaissance des situations d’effacement et des priorités particulières.',
                'details' => [
                    'On revoit la logique du stop, du cédez-le-passage et du feu rouge.',
                    'Les véhicules prioritaires et les tramways restent des cas sensibles à bien mémoriser.',
                    'L’objectif est de réagir vite à l’image sans hésitation.',
                ],
                'highlight' => 'Quand plusieurs règles semblent se superposer, la hiérarchie des priorités doit rester claire dans votre tête.',
            ],
            [
                'section' => 'Indication, services et repérage',
                'section_intro' => 'Les panneaux bleus carrés ou rectangulaires informent, orientent ou signalent un service.',
                'title' => 'Services et itinéraires: fiche de consolidation',
                'subtitle' => 'Révision des pictogrammes utiles au confort, à la sécurité et au guidage.',
                'summary' => 'L’image rassemble les panneaux qui aident le conducteur à identifier un service, un itinéraire ou une zone.',
                'details' => [
                    'On retrouve les symboles liés aux services aux usagers et aux installations utiles.',
                    'Les indications d’itinéraire aident à suivre un parcours de manière fluide.',
                    'La fiche sert à éviter les confusions entre service, localisation et interdiction.',
                ],
                'highlight' => 'Les panneaux de services rassurent le conducteur et facilitent l’organisation du trajet.',
            ],
            [
                'section' => 'Dangers et signaux d’alerte',
                'section_intro' => 'Les triangles de danger préviennent d’un risque proche et exigent une adaptation immédiate.',
                'title' => 'Dangers et balisage: révision visuelle',
                'subtitle' => 'Nouvelle série de panneaux de danger et d’éléments de chantier.',
                'summary' => 'Cette planche remet l’accent sur les dangers ponctuels et les signes d’alerte qui accompagnent souvent les zones difficiles.',
                'details' => [
                    'Elle réunit des symboles qu’il faut reconnaître en une fraction de seconde.',
                    'Les éléments de balisage montrent comment la route peut être réorganisée temporairement.',
                    'Le conducteur doit toujours adapter sa vitesse avant d’arriver sur le danger.',
                ],
                'highlight' => 'Voir un danger tôt permet d’éviter les freinages violents et les changements de direction tardifs.',
            ],
            [
                'section' => 'Indication, services et repérage',
                'section_intro' => 'Les panneaux bleus carrés ou rectangulaires informent, orientent ou signalent un service.',
                'title' => 'Indications routières: grande planche de synthèse',
                'subtitle' => 'Circulation, stationnement, autoroute et emplacements particuliers.',
                'summary' => 'Cette fiche de synthèse reprend les panneaux d’indication les plus utiles dans la lecture quotidienne de la route.',
                'details' => [
                    'Elle couvre les sens de circulation, voies dédiées et priorités dans certaines configurations.',
                    'Elle rappelle les emplacements de stationnement, d’arrêt et les statuts de route.',
                    'Elle permet de distinguer plus nettement indication, obligation et interdiction.',
                ],
                'highlight' => 'Les panneaux bleus n’ont pas tous la même fonction: il faut apprendre à les classer mentalement.',
            ],
            [
                'section' => 'Interdictions, limitations et fins de prescription',
                'section_intro' => 'Les panneaux bordés de rouge limitent, interdisent ou signalent la fin d’une prescription.',
                'title' => 'Limitations, zones et fins de limitation',
                'subtitle' => 'Vitesses, tonnages, sens de priorité et contrôles de circulation.',
                'summary' => 'Cette planche insiste sur les restrictions numérotées et les signaux qui ferment ou lèvent une prescription.',
                'details' => [
                    'Les limites de vitesse peuvent changer selon la zone ou la distance annoncée.',
                    'Les restrictions de tonnage, largeur, matières ou contrôle obligent certains véhicules à s’écarter.',
                    'Les panneaux de fin de zone clarifient à partir de quand la règle cesse de s’appliquer.',
                ],
                'highlight' => 'Savoir quand une interdiction commence et quand elle finit évite beaucoup d’erreurs de lecture.',
            ],
            [
                'section' => 'Interdictions, limitations et fins de prescription',
                'section_intro' => 'Les panneaux bordés de rouge limitent, interdisent ou signalent la fin d’une prescription.',
                'title' => 'Interdictions: ronds rouges',
                'subtitle' => 'Accès interdit, sens interdit, interdictions de tourner, catégories de véhicules et gabarits.',
                'summary' => 'Cette grande planche réunit les principaux panneaux d’interdiction absolue à connaître.',
                'details' => [
                    'Les ronds rouges peuvent interdire une direction, un type de véhicule, un gabarit ou une manœuvre.',
                    'Leur effet commence au panneau sauf si un panonceau précise une distance différente.',
                    'La fin d’interdiction apparaît au prochain carrefour ou à un panneau de fin adapté.',
                ],
                'highlight' => 'C’est une des familles de panneaux les plus demandées: elle doit être maîtrisée sans hésiter.',
            ],
            [
                'section' => 'Interdictions, limitations et fins de prescription',
                'section_intro' => 'Les panneaux bordés de rouge limitent, interdisent ou signalent la fin d’une prescription.',
                'title' => 'Arrêt et stationnement: rappel complet',
                'subtitle' => 'Lecture comparative des panneaux d’interdiction et des zones associées.',
                'summary' => 'Cette image reprend le thème de l’arrêt et du stationnement pour consolider les nuances entre les interdictions.',
                'details' => [
                    'Elle aide à différencier ce qui est interdit immédiatement de ce qui s’étend à une zone.',
                    'Elle montre aussi les panneaux de fin d’interdiction à repérer rapidement.',
                    'Elle invite à réfléchir au comportement du véhicule: immobilisation, durée, présence du conducteur.',
                ],
                'highlight' => 'En pratique, mal lire ces panneaux expose vite à une verbalisation ou à une gêne de circulation.',
            ],
            [
                'section' => 'Marquages au sol et lecture de chaussée',
                'section_intro' => 'Le marquage au sol complète les panneaux et organise concrètement la circulation sur la chaussée.',
                'title' => 'Marquages au sol: approfondissement',
                'subtitle' => 'Bandes axiales, lignes mixtes, rives, zébras et fiches de direction.',
                'summary' => 'Cette planche détaille davantage les marquages qui organisent les voies et sécurisent les mouvements.',
                'details' => [
                    'Les différentes lignes séparent, interdisent ou autorisent certains franchissements.',
                    'Les rives et guides latéraux encadrent la chaussée et aident à se positionner correctement.',
                    'Les zébras et hachures matérialisent des zones de séparation ou de neutralisation.',
                ],
                'highlight' => 'Beaucoup de décisions de conduite se prennent au sol avant même de lever les yeux vers les panneaux.',
            ],
            [
                'section' => 'Dangers et signaux d’alerte',
                'section_intro' => 'Les triangles de danger préviennent d’un risque proche et exigent une adaptation immédiate.',
                'title' => 'Triangles de danger: récapitulatif',
                'subtitle' => 'Lecture finale des grands pictogrammes d’alerte du programme.',
                'summary' => 'Cette fiche sert de révision globale sur les familles de dangers les plus importantes du code de la route.',
                'details' => [
                    'Elle entraîne à reconnaître immédiatement la nature du danger annoncé.',
                    'Elle permet aussi de réviser les réactions attendues: ralentir, observer, garder ses distances.',
                    'Le support est utile pour des quiz rapides en autonomie ou avec un formateur.',
                ],
                'highlight' => 'L’objectif n’est pas seulement d’identifier le panneau, mais d’adopter la bonne attitude de conduite.',
            ],
            [
                'section' => 'Interdictions, limitations et fins de prescription',
                'section_intro' => 'Les panneaux bordés de rouge limitent, interdisent ou signalent la fin d’une prescription.',
                'title' => 'Vitesses maximales selon la route et la météo',
                'subtitle' => 'Ville, route à double sens, créneau de dépassement, route séparée, autoroute et visibilité réduite.',
                'summary' => 'Cette planche synthétise les vitesses maximales en fonction du type de route, des précipitations et de la visibilité.',
                'details' => [
                    'En ville, la vitesse de base reste 50 km/h, même en conditions dégradées.',
                    'Hors agglomération, les vitesses changent selon la configuration de la route et baissent sous la pluie.',
                    'Lorsque la visibilité tombe sous 50 mètres, la vitesse maximale descend à 50 km/h dans tous les cas.',
                ],
                'highlight' => 'Ces vitesses sont des plafonds légaux: elles peuvent devoir être abaissées encore si la situation l’exige.',
            ],
        ];
    }
}
