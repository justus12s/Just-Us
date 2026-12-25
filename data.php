<?php
// Données structurées du site (issues de la présentation)

$valeurs = [
    ['titre' => 'Utilité',        'texte' => "Chaque fonctionnalité répond à un besoin identifié sur le terrain."],
    ['titre' => 'Interopérabilité','texte' => "Nos solutions s'interfacent avec les systèmes existants (santé, administration, finance, éducation)."],
    ['titre' => 'Sécurité',        'texte' => "Chiffrement, contrôle d'accès, journalisation, conformité réglementaire."],
    ['titre' => 'Inclusion',       'texte' => "Interfaces simplifiées, mode hors ligne, accès assisté, pictogrammes."],
    ['titre' => 'Durabilité',      'texte' => "Documentation, transfert de compétences, maintenance locale."],
];

$domaines = [
    [
        'titre' => "Développement d'applications",
        'items' => [
            "Applications web et mobiles (Android, hors ligne, synchronisation différée).",
            "Plateformes métier sur mesure.",
            "Portails citoyens et espaces usagers.",
        ],
    ],
    [
        'titre' => "Intégration de systèmes",
        'items' => [
            "Interopérabilité via API, FHIR, HL7, connecteurs DHIS2.",
            "Synchronisation bidirectionnelle avec gestion des conflits.",
            "Migration et consolidation de données.",
        ],
    ],
    [
        'titre' => "Infrastructure et cybersécurité",
        'items' => [
            "Architectures cloud, hybrides et on-premise.",
            "Chiffrement, authentification multifacteur, gestion des identités.",
            "Audit de sécurité et conformité (APDP, Code du numérique).",
        ],
    ],
    [
        'titre' => "Conseil et accompagnement",
        'items' => [
            "Cadrage fonctionnel et technique.",
            "Assistance à maîtrise d'ouvrage (AMOA).",
            "Formation des utilisateurs et gestion du changement.",
        ],
    ],
];

$methodologie = [
    ['num' => '1', 'titre' => 'Cadrage',      'desc' => "Ateliers, analyse des besoins, cartographie de l'existant, dossier de cadrage."],
    ['num' => '2', 'titre' => 'Conception',   'desc' => "Maquettes, modèle de données, architecture technique, plan de sécurité."],
    ['num' => '3', 'titre' => 'Développement','desc' => "Itérations courtes, démonstrations régulières, revue de code."],
    ['num' => '4', 'titre' => 'Intégration',  'desc' => "Connexion aux systèmes existants, tests d'interopérabilité, recette."],
    ['num' => '5', 'titre' => 'Déploiement',  'desc' => "Mise en production, supervision, support de proximité."],
    ['num' => '6', 'titre' => 'Formation',    'desc' => "Formation des utilisateurs, documentation, transfert de compétences."],
];

$offres = [
    ['titre' => 'Solution clé en main', 'desc' => "Développement complet, déploiement et maintenance d'une plateforme."],
    ['titre' => 'Intégration',           'desc' => "Connexion de vos systèmes existants, synchronisation, consolidation."],
    ['titre' => 'Assistance technique',  'desc' => "Renfort d'équipes, expertise ponctuelle, audit technique."],
    ['titre' => 'Conseil',               'desc' => "Cadrage, AMOA, étude de faisabilité, conformité réglementaire."],
    ['titre' => 'Formation',             'desc' => "Sessions sur site, supports pédagogiques, accompagnement post-formation."],
];

$chiffres = [
    ['valeur' => '10+',  'label' => 'projets livrés'],
    ['valeur' => '5+',   'label' => 'secteurs couverts'],
    ['valeur' => '3+',   'label' => "ans d'expérience"],
    ['valeur' => '24h',  'label' => 'délai de réponse'],
];

$engagements = [
    ['titre' => 'Qualité',     'texte' => "Revue de code, tests automatisés, documentation à jour."],
    ['titre' => 'Sécurité',    'texte' => "Chiffrement, MFA, journalisation, audit régulier."],
    ['titre' => 'Conformité',  'texte' => "Respect du Code du numérique et de la loi sur les données personnelles."],
    ['titre' => 'Transfert',   'texte' => "Documentation et formation pour que nos clients restent autonomes."],
    ['titre' => 'Proximité',   'texte' => "Support en français, sur site et à distance."],
];

$etudeCas = [
    'contexte' => "Au Bénin, les données de santé des citoyens sont fragmentées entre hôpitaux, centres de santé, pharmacies et archives papier. Il n'existe pas de couche d'identité unifiée permettant de relier les enregistrements d'un même citoyen entre établissements.",
    'solution' => [
        "Noyau de données : serveur HAPI FHIR R4, architecture append-only.",
        "Moteur d'autorisation : règles « relation de soin » + exception urgence vitale tracée.",
        "Traçabilité : journal d'accès consultable par le citoyen.",
        "Interopérabilité : connecteurs AlafiaComm et DHIS2.",
        "Inclusion : mode hors ligne, accès assisté, interfaces par pictogrammes.",
    ],
    'resultats' => [
        "Réduction de la perte d'information entre établissements.",
        "Amélioration de la prise en charge grâce à l'historique médical disponible.",
        "Conformité réglementaire (APDP, Code du numérique).",
        "Contribution à la stratégie nationale de santé numérique (PDSN 2027–2031).",
    ],
];
?>