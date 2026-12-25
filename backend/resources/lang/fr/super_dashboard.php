<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Super Dashboard — Traductions françaises
    |--------------------------------------------------------------------------
    */

    // ── Page ──────────────────────────────────────────────────────────────
    'title'                  => 'Tableau de bord principal',

    // ── Top bar ───────────────────────────────────────────────────────────
    'brand_subtitle'         => 'Centre de commandement',
    'live'                   => 'Temps réel',

    // ── Hero ──────────────────────────────────────────────────────────────
    'hero_eyebrow'           => 'Tableau de bord exécutif',
    'hero_title'             => 'Vue <em>globale</em> des opérations',
    'hero_subtitle'          => 'Supervision en temps réel — contrats, flotte, finances et équipes en un seul regard.',

    // ── Strip labels ──────────────────────────────────────────────────────
    'strip_contracts'        => 'Contrats',
    'strip_vehicles'         => 'Véhicules',
    'strip_users'            => 'Utilisateurs',
    'strip_occupancy'        => 'Occupation',

    // ── Section eyebrows ──────────────────────────────────────────────────
    'section_kpi'            => 'Indicateurs clés',
    'section_stats'          => 'Statistiques visiteurs',
    'section_finance'        => 'Évolution financière',
    'section_activity'       => 'Activité récente',

    // ── Visitor stats ─────────────────────────────────────────────────────
    'stats_visitors_total_tag'   => 'Audience',
    'stats_visitors_total_label' => 'Visiteurs cumulés',
    'stats_visitors_total_note'  => 'visites publiques suivies',
    'stats_visitors_total_trend' => ':count sur 7 jours',
    'stats_visitors_today_tag'   => 'Aujourd’hui',
    'stats_visitors_today_label' => 'Visiteurs du jour',
    'stats_visitors_today_note'  => 'sessions publiques uniques',
    'stats_visitors_today_trend' => 'moy. 7j : :count / jour',
    'stats_quotes_tag'           => 'Devis',
    'stats_quotes_label'         => 'Demandes reçues',
    'stats_quotes_note'          => ':count sur les 7 derniers jours',
    'stats_quotes_trend'         => 'conversion : :rate%',
    'stats_contacts_tag'         => 'Contact',
    'stats_contacts_label'       => 'Messages reçus',
    'stats_contacts_note'        => 'boîte publique',
    'stats_contacts_trend'       => ':count sur les 7 derniers jours',
    'visitors_chart_tag'         => 'Trafic',
    'visitors_chart_title'       => 'Évolution des visiteurs',
    'visitors_chart_subtitle'    => '7 derniers jours',
    'visitors_chart_note'        => 'volume journalier observé',
    'visitors_chart_total'       => ':count visiteurs cumulés',

    // ── KPI : Contrats ────────────────────────────────────────────────────
    'kpi_contracts_tag'      => 'Contrats',
    'kpi_contracts_label'    => 'Total des contrats de location',
    'kpi_contracts_active'   => 'Actifs',
    'kpi_contracts_done'     => 'Terminés',
    'kpi_contracts_pending'  => 'En attente',

    // ── KPI : Flotte ──────────────────────────────────────────────────────
    'kpi_fleet_tag'          => 'Flotte',
    'kpi_fleet_label'        => 'Véhicules dans le parc',
    'kpi_fleet_free'         => 'Libres',
    'kpi_fleet_rented'       => 'Loués',
    'kpi_fleet_rate'         => 'Taux',

    // ── KPI : Équipes ─────────────────────────────────────────────────────
    'kpi_teams_tag'          => 'Équipes',
    'kpi_teams_label'        => 'Utilisateurs inscrits',

    // ── KPI : Revenus ─────────────────────────────────────────────────────
    'kpi_revenue_tag'        => 'Revenus',
    'kpi_revenue_label'      => "Chiffre d'affaires total",
    'kpi_revenue_collected'  => 'Encaissé',
    'kpi_revenue_forecast'   => 'Prévu',

    // ── Metric tiles ──────────────────────────────────────────────────────
    'metric_occupancy_title'    => "Taux d'occupation",
    'metric_occupancy_note'     => 'véhicules en cours de location',
    'metric_avg_abbr'           => 'Moy.',
    'metric_avg_title'          => 'Revenu moyen / contrat',
    'metric_avg_note'           => 'sur :count contrats',
    'metric_collection_title'   => "Taux d'encaissement",
    'metric_collection_note'    => 'sur :total F total',

    // ── Chart ─────────────────────────────────────────────────────────────
    'chart_title'            => 'Performance sur 6 mois',
    'chart_subtitle'         => 'Encaissé vs prévisionnel — FCFA',
    'chart_legend_collected' => 'Encaissé',
    'chart_legend_forecast'  => 'Prévisionnel',

    // ── Side panels ───────────────────────────────────────────────────────
    'top_admins_title'       => 'Top admins — Contrats',
    'top_admins_empty'       => 'Aucune donnée',
    'roles_title'            => 'Répartition des rôles',

    // ── Table ─────────────────────────────────────────────────────────────
    'table_title'            => 'Derniers contrats',
    'see_all'                => 'Tout voir →',
    'col_client'             => 'Client',
    'col_vehicle'            => 'Véhicule',
    'col_start'              => 'Début',
    'col_end'                => 'Fin',
    'col_amount'             => 'Montant',
    'col_status'             => 'Statut',
    'status_active'          => 'Actif',
    'status_done'            => 'Terminé',
    'status_pending'         => 'À venir',
    'no_contracts'           => 'Aucun contrat enregistré',

    // ── Admin panel ───────────────────────────────────────────────────────
    'admins_title'           => 'Administrateurs actifs',
    'admins_subtitle'        => 'Classement par volume de contrats',
    'admins_active_count'    => ':count actifs',
    'no_admins'              => 'Aucun administrateur',
    'back_to_dashboard'       => 'Retour au tableau de bord',  

];
