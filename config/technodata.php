<?php

return [
    'name' => 'TECHNODATA',
    'tagline' => 'Nous sommes la solution.',
    'address' => 'Akpakpa Sodjèatinmey, lot 112 Immeuble Technodata en face de la SOBEBRA, COTONOU, BÉNIN',
    'phones' => ['+229 01 21 33 57 30', '+229 01 91 43 55 55', '+229 01 99 20 06 06'],
    'email' => 'info@technodata.africa',
    'social' => [
        'twitter' => 'https://twitter.com/TechnodataB',
        'facebook' => 'https://www.facebook.com/Tds-hosting-287580505117463/',
        'instagram' => 'https://www.instagram.com/technodatasolutions/',
        'linkedin' => 'https://www.linkedin.com/company/technodata-solutions',
    ],
    'training_url' => 'https://training.technodatasolutions.bj/',
    'hosting_url' => 'https://tdshosting.bj',

    'slides' => [
        ['img' => 'slide-1-1.jpg', 'title' => 'Bienvenue sur TECHNODATA', 'text' => 'Nous sommes la solution.'],
        ['img' => 'experience3.jpg', 'title' => 'Expérience Client', 'text' => 'Votre satisfaction est notre devise.'],
        ['img' => 'slide-3-1.jpg', 'title' => 'Service sécurisé et rapide', 'text' => 'Nous sommes disponibles 7j/7, 24h/24'],
    ],

    'about' => "Créé en 2017, <strong>TECHNODATA</strong> est une entreprise de services informatiques qui s'inscrit aujourd'hui comme un pilier du développement numérique au Bénin et dans la sous-région. Nous offrons des services dédiés aux entreprises, aux petites et moyennes entreprises ainsi qu'aux particuliers. Nos domaines d'intervention sont : <strong>la Consultance IT, le Génie Logiciel, l'Infrastructure Réseaux, la Vente de Matériels Informatiques et Télécoms, le Hosting et les Formations professionnelles en Informatique</strong>. Nos experts sauront vous conseiller dans vos besoins et vous proposer des solutions fiables et performantes.<br>Chez <strong>TECHNODATA</strong> nous vous garantissons un service après-vente efficace et réactif.",

    'mission' => "Notre mission est de vous accompagner tout au long de vos projets IT afin de trouver les solutions optimales qui répondent à vos besoins et ambitions. Que vous soyez une entreprise, une PME ou un particulier, notre objectif premier est de vous mettre au centre du développement avec nos nouvelles technologies tout en gardant une relation de partenariat et de confiance.",
    'values' => [
        'Excellence' => "La qualité est l'une de nos valeurs fondamentales et elle nous permet de fournir les solutions IT dont vous avez besoin et de garantir la continuité de nos relations.",
        'Innovation' => "Elle fait partie intégrante de notre quotidien. Nous aimons créer de nouvelles solutions et de nouveaux partenariats ainsi que nous former aux technologies récentes afin de mieux satisfaire nos clients.",
        'Intégrité' => "Nous demeurons inflexibles sur le plan de l'éthique et de l'honnêteté. Nous inspirons la confiance en agissant conformément à nos déclarations et assumons la responsabilité de nos actes.",
    ],
    'vision' => "Nous visons l'excellence et aspirons à devenir la référence en matière de développement, conception et intégration de solutions en technologies de l'information et de la communication (TIC). Nous comptons sur nos collaborateurs et nos partenaires pour atteindre notre objectif qui est la satisfaction totale de nos clients grâce à des services de haute qualité et une disponibilité totale.",

    // [titre, icône Bootstrap Icons, lien (route|url)]
    'home_services' => [
        ['Hébergement Web', 'bi-hdd-network', 'https://tdshosting.bj'],
        ['Génie Logiciel', 'bi-code-slash', 'route:services'],
        ['Infrastructure Réseaux', 'bi-diagram-3', 'route:services'],
        ['Audit et Sécurité Informatique', 'bi-shield-lock', 'route:services'],
        ['Audit des Systèmes d\'Information', 'bi-clipboard-check', 'route:services'],
        ['Matériels Informatique et Télécoms', 'bi-pc-display', 'route:services'],
        ['Intégration de Solution', 'bi-puzzle', 'route:services'],
        ['Formation et Certification', 'bi-mortarboard', 'https://training.technodatasolutions.bj'],
        ['Conseil', 'bi-chat-square-text', 'route:contact'],
    ],

    'stats' => [
        ['300+', 'Clients satisfaits'],
        ['450+', 'Projets'],
        ['50+', 'Branches'],
        ['15', "Équipes d'experts"],
    ],

    'clients' => ['soneb.jpg', 'afgc.jpg', 'assemble.png', 'boa.jpg', 'maep.png', 'fhi-360.jpg', 'sgds.jpg', 'poste.jpg', 'nsia.jpg', 'giz.png', 'sodeco.png', 'sistern.jpg', 'cmmb.png'],

    'testimonials' => [
        ['Kokouvi Yèhoué', 'Responsable des Systèmes d\'Information', "TECHNODATA a augmenté notre productivité grâce à leurs solutions de gestion de bases de données. Merci à l'équipe !"],
        ['Dossou Zossou', 'Directeur Technique', "Le service clientèle de TECHNODATA a résolu notre problème de réseau rapidement et efficacement."],
        ['Adjovi Hounguevou', 'Chargée Sécurité Informatique', "Les conseils en cybersécurité de TECHNODATA ont protégé nos données sensibles. Très compétente équipe !"],
        ['Fadéby Agonlin', 'Chef de Projet Digital', "Leur service de développement de logiciels a été essentiel pour notre nouvelle application. Résultat final impressionnant !"],
        ['Koffi Kpadonou', 'Responsable Informatique', "TECHNODATA nous a aidés à migrer vers une infrastructure cloud moderne, améliorant notre flexibilité."],
    ],

    'team' => [
        ['Fabrice DAKO', 'Directeur Général'],
        ['Roseminde FANSINOU', 'Responsable Administrative et Financière'],
        ['Steven CHEDE', 'Responsable Technique'],
        ['Sabine SATAKOUIN', 'Responsable Commercial'],
    ],

    'service_details' => [
        [
            'title' => 'Consultance IT', 'icon' => 'bi-lightbulb',
            'intro' => null,
            'items' => [
                'Le diagnostic des technologies déjà existantes au sein de votre entreprise ;',
                'La création d\'une solution personnalisée à travers un cahier des charges ;',
                'Le choix des technologies adaptées et correspondantes au cahier des charges ;',
                'L\'accompagnement des collaborateurs dans le changement de technologies via une formation ;',
                'La vérification de l\'avancement du projet, en fonction des délais et du cahier des charges ;',
                'Le suivi des travaux terminés afin d\'assurer l\'efficacité des nouvelles technologies par rapport au besoin initial de votre entreprise.',
            ],
        ],
        [
            'title' => 'Génie Logiciel', 'icon' => 'bi-code-slash',
            'intro' => "Nous offrons des services complets en génie logiciel et développement web, en utilisant les dernières technologies pour garantir des solutions innovantes et efficaces.",
            'items' => [
                'Conception et Développement : création de produits logiciels et systèmes basés sur des normes professionnelles.',
                'Tests et Assurance Qualité : validation des logiciels pour garantir leur conformité aux spécifications.',
                'Maintenance : entretien continu des logiciels pour assurer leur performance optimale.',
                'Développement Web : conception de sites web modernes et réactifs pour améliorer votre présence en ligne.',
                'Applications Mobiles : développement d\'applications mobiles intuitives et performantes.',
            ],
        ],
        [
            'title' => 'Infrastructure Réseaux', 'icon' => 'bi-diagram-3',
            'intro' => "Avec TECHNODATA, centralisez vos données d'entreprise afin de simplifier leur échange sécurisé et la communication entre les agents. La mise en place d'une infrastructure réseau vous permet d'améliorer et de sécuriser vos procédures internes afin d'obtenir des résultats plus performants. Nos qualités en infrastructure réseaux :",
            'items' => [
                'La performance des applications', 'Une infrastructure réseaux modulable', 'La continuité du système',
                'La sécurité', 'L\'uniformisation des accès', 'La capacité de stockage',
            ],
        ],
        [
            'title' => 'Matériels Informatiques et Télécoms', 'icon' => 'bi-pc-display',
            'intro' => "Nous sommes spécialisés dans la vente de matériels informatiques et télécoms. Nos références :",
            'items' => ['Hydraulique', 'Énergie électrique', 'Banque et Finances', 'Assurance', 'BTP', 'Organismes internationaux', 'Sécurité', 'Informatique et Télécommunication', 'Ministère', 'Gouvernement'],
        ],
        [
            'title' => 'Hébergement Web et Services Cloud', 'icon' => 'bi-cloud-check',
            'intro' => "Explorez nos solutions d'hébergement web adaptées à vos besoins, que vous soyez une petite entreprise ou une grande organisation. Nous offrons une gamme complète de services pour vous aider à réussir en ligne.",
            'items' => [
                'Hébergement Web : un hébergement fiable et sécurisé avec un support technique 24/7.',
                'Vente de Domaines : trouvez et enregistrez le nom de domaine parfait pour votre entreprise.',
                'Services Cloud : des solutions cloud flexibles et évolutives pour optimiser vos opérations.',
                'VPS : des serveurs privés virtuels pour un contrôle total et des performances optimales.',
                'Services Moodle : une plateforme d\'apprentissage en ligne robuste et personnalisable.',
                'Certificats SSL : sécurisez vos sites web et garantissez la confidentialité des données.',
                'Nextcloud : gérez et partagez vos fichiers en toute sécurité.',
                'Veeam Backup : protégez vos données critiques avec nos solutions de sauvegarde.',
            ],
        ],
        [
            'title' => 'Formations et Certifications', 'icon' => 'bi-mortarboard',
            'intro' => "Découvrez nos formations et certifications conçues pour vous aider à développer vos compétences professionnelles. Que vous soyez débutant ou expert, nous avons des programmes adaptés à vos besoins.",
            'items' => [
                'Formations en ligne et en présentiel : accédez à nos cours à distance et en présentiel, et apprenez à votre rythme.',
                'Certifications reconnues : obtenez des certifications qui valident vos compétences et améliorent votre CV.',
                'Ateliers pratiques : participez à des sessions interactives pour une expérience d\'apprentissage immersive.',
            ],
        ],
    ],
];
