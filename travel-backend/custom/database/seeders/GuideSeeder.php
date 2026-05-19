<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\Guide;
use Illuminate\Database\Seeder;

class GuideSeeder extends Seeder
{
    // ── Langues proposées par destination ────────────────────────────
    // Format : 'NomDestination' => 'Langue1,Langue2,...'
    private const LANGUAGES_BY_DESTINATION = [
        'Oran'        => 'Arabe,Français,Tamazight',
        'Constantine' => 'Arabe,Français',
        'Annaba'      => 'Arabe,Français',
        'Tlemcen'     => 'Arabe,Français,Espagnol',
        'Béjaïa'      => 'Arabe,Français,Tamazight',
        'Sétif'       => 'Arabe,Français',
        'Ghardaïa'    => 'Arabe,Français,Mozabite',
        'Tamanrasset' => 'Arabe,Français,Tamasheq',
        'Paris'       => 'Français,Arabe,Anglais,Espagnol',
        'Marseille'   => 'Français,Arabe,Anglais',
        'Lyon'        => 'Français,Arabe,Anglais',
        'Londres'     => 'Anglais,Français,Arabe',
        'Madrid'      => 'Espagnol,Français,Arabe,Anglais',
        'Rome'        => 'Italien,Français,Arabe,Anglais',
        'Dubaï'       => 'Arabe,Anglais,Français',
        'Istanbul'    => 'Turc,Arabe,Français,Anglais',
        'Le Caire'    => 'Arabe,Français,Anglais',
        'Tunis'       => 'Arabe,Français,Anglais',
        'Casablanca'  => 'Arabe,Français,Espagnol,Anglais',
        'New York'    => 'Anglais,Français,Arabe,Espagnol',
    ];

    // ── Guides définis par destination ───────────────────────────────
    // [nom, specialite, prix_jour, note (×10 pour int), nb_avis, description]
    private const GUIDES_BY_DESTINATION = [

        // ── Algérie ──────────────────────────────────────────────────
        'Oran' => [
            ['Karim Benali',    'Histoire & Patrimoine',   3_800,  88, 312, 'Guide certifié passionné par l\'histoire ottomane et espagnole d\'Oran, avec 10 ans d\'expérience.'],
            ['Yasmine Boudiaf', 'Gastronomie & Culture',   3_200,  91, 205, 'Spécialiste de la culture oranaise, elle vous emmène à la découverte des saveurs et traditions locales.'],
            ['Mourad Fekhar',   'Art & Architecture',      4_000,  85, 178, 'Architecte de formation, il dévoile l\'âme méditerranéenne d\'Oran à travers ses bâtiments emblématiques.'],
        ],
        'Constantine' => [
            ['Nabil Laïb',      'Histoire & Patrimoine',   3_500,  90, 289, 'Expert des ponts et de l\'histoire numide de Constantine, auteur de plusieurs guides touristiques locaux.'],
            ['Sonia Mekideche', 'Art & Architecture',      3_200,  87, 143, 'Guide polyglotte spécialisée dans le patrimoine architectural et les traditions artisanales constantinoises.'],
            ['Hocine Amrani',   'Randonnée & Nature',      2_800,  83, 97,  'Connaisseur du plateau rocheux et des gorges du Rhummel, idéal pour les amateurs de paysages grandioses.'],
        ],
        'Annaba' => [
            ['Amel Daoudi',     'Histoire & Patrimoine',   3_000,  89, 214, 'Spécialiste des vestiges romains d\'Hippone et de la basilique Saint-Augustin, guide depuis 12 ans.'],
            ['Réda Bouchama',   'Plages & Nature',         2_600,  85, 156, 'Guide nature passionné par le littoral et le parc national d\'El Kala, il organise des circuits éco-touristiques.'],
        ],
        'Tlemcen' => [
            ['Fatima Bendjama', 'Histoire Islamique',      3_600,  92, 267, 'Docteure en histoire islamique, spécialiste incontestée des mosquées et médersas de Tlemcen.'],
            ['Omar Medjber',    'Patrimoine Andalou',      3_400,  88, 189, 'Passionné par l\'héritage andalou, il retrace l\'histoire des réfugiés maures à travers la ville.'],
            ['Hanane Bensaïd',  'Art & Artisanat',         2_900,  84, 112, 'Guide et artisane, elle vous initie aux techniques traditionnelles du tapis tlemcénien et de la broderie.'],
        ],
        'Béjaïa' => [
            ['Djamel Aït Kaci', 'Randonnée & Nature',     3_200,  90, 198, 'Guide de montagne agréé, il connaît chaque sentier du Djurdjura et des gorges de la Soummam.'],
            ['Lydia Hamitouche','Histoire & Culture',      2_800,  86, 134, 'Guide francophone spécialisée dans l\'histoire berbère et phénicienne de la région de Béjaïa.'],
        ],
        'Sétif' => [
            ['Rachid Guerfi',   'Archéologie Romaine',     3_000,  87, 176, 'Archéologue passionné, guide attitré du musée et des ruines de Djemila, classées à l\'UNESCO.'],
            ['Amira Belloula',  'Gastronomie & Culture',   2_500,  83, 98,  'Native des Hauts Plateaux, elle partage les traditions culinaires et festives de la région sétifienne.'],
        ],
        'Ghardaïa' => [
            ['Slimane Baba Ammi', 'Patrimoine Mozabite',  4_200,  94, 321, 'Guide mozabite de naissance, il vous plonge dans les secrets de l\'architecture et de la société ibadite.'],
            ['Naïma Benhaddou',   'Culture & Artisanat',  3_600,  90, 243, 'Spécialiste des souks et de l\'artisanat de la vallée du M\'Zab, classée au patrimoine mondial UNESCO.'],
            ['Youcef Athmani',    'Désert & Oasis',       3_900,  88, 187, 'Guide saharien expérimenté, il organise des excursions dans les dunes et les palmeraies environnantes.'],
        ],
        'Tamanrasset' => [
            ['Ag Mahmoud',      'Désert & Sahara',        5_500,  95, 389, 'Touareg de souche, guide inégalé pour les treks vers l\'Assekrem et les peintures rupestres du Hoggar.'],
            ['Moussa Kel Taher','Aventure & 4×4',         5_000,  91, 274, 'Spécialiste des traversées saharienne en 4×4, il connaît chaque piste du Tassili et de l\'Ahaggar.'],
            ['Fatouma Ag Alla', 'Culture Touarègue',      4_200,  89, 198, 'Passionnée par la culture imohagh, elle partage chants, bijoux et traditions du peuple du désert.'],
        ],

        // ── France ───────────────────────────────────────────────────
        'Paris' => [
            ['Sophie Marchand', 'Art & Musées',           18_000,  93, 512, 'Guide conférencière au Louvre et à Orsay, elle rend l\'art accessible à tous les voyageurs arabophones.'],
            ['Pierre Lefèvre',  'Histoire & Monuments',   16_500,  90, 387, 'Passionné de l\'histoire de Paris, il retrace 2000 ans de capitale à travers ses rues et monuments.'],
            ['Amira Chekroun',  'Gastronomie & Shopping', 15_000,  88, 298, 'Guide bilingue franco-arabophone, spécialisée dans les bonnes adresses parisiennes et le shopping de luxe.'],
        ],
        'Marseille' => [
            ['Jean-Claude Izzo','Culture Méditerranéenne', 14_500,  89, 276, 'Guide passionné par Marseille et la Méditerranée, il vous fait découvrir les Calanques et le Vieux-Port.'],
            ['Samira Benali',   'Histoire & Patrimoine',   13_000,  86, 198, 'Franco-algérienne, elle vous guide à travers l\'histoire de la diaspora et les quartiers multiculturels.'],
        ],
        'Lyon' => [
            ['Marc Dupuis',     'Gastronomie & Bouchons',  15_500,  91, 334, 'Expert en gastronomie lyonnaise, il vous emmène dans les bouchons authentiques et les marchés gourmands.'],
            ['Céline Faure',    'Histoire & Traboules',    14_000,  88, 221, 'Spécialiste des traboules et de la soierie lyonnaise, guide officielle de la vieille ville classée UNESCO.'],
        ],
        'Londres' => [
            ['James Thornton',  'Histoire Royale',         25_000,  92, 445, 'Historien de la famille royale britannique, guide attitré de Buckingham et de la Tour de Londres.'],
            ['Fatima Al-Hassan','Culture & Shopping',      22_000,  89, 312, 'Guide arabophone spécialisée, elle facilite le séjour des visiteurs du Golfe et du Maghreb à Londres.'],
        ],
        'Madrid' => [
            ['Carlos García',   'Art & Musées',            18_500,  91, 398, 'Expert du Prado et du Reina Sofía, il dévoile les chefs-d\'œuvre espagnols en arabe et en français.'],
            ['Leila Benomar',   'Flamenco & Traditions',   17_000,  87, 256, 'Guide franco-marocaine à Madrid depuis 8 ans, passionnée de flamenco et d\'architecture mudéjare.'],
        ],
        'Rome' => [
            ['Marco Ferretti',  'Antiquité Romaine',       19_000,  94, 521, 'Archéologue et guide, il ressuscite la Rome antique depuis le Forum jusqu\'aux Catacombes.'],
            ['Nadia Esposito',  'Vatican & Art Sacré',     17_500,  90, 367, 'Guide officiellement accréditée au Vatican, elle mène les visites en arabe et en français.'],
        ],
        'Dubaï' => [
            ['Ahmed Al-Rashidi','Modernité & Gratte-ciels',28_000,  93, 487, 'Guide local natif de Dubaï, il raconte la transformation du désert en mégapole en une génération.'],
            ['Sara Al-Mansoori','Shopping & Luxe',         25_000,  90, 342, 'Spécialiste des souks d\'or, des centres commerciaux et des expériences VIP à Dubaï.'],
            ['Tariq Hussain',   'Désert & Aventure',       30_000,  88, 278, 'Guide pour les safaris en 4×4, sandboarding et nuits sous les étoiles du désert de Dubaï.'],
        ],
        'Istanbul' => [
            ['Mehmet Yilmaz',   'Histoire Ottomane',       20_000,  93, 456, 'Historien turc et guide francophone, il retrace les splendeurs ottomanes de Topkapi à Sainte-Sophie.'],
            ['Nour Kaya',       'Gastronomie & Bazars',    18_000,  89, 312, 'Passionnée de cuisine et de négoce, elle guide à travers le Grand Bazar et les saveurs du Bosphore.'],
        ],
        'Le Caire' => [
            ['Hassan Ibrahim',  'Égyptologie',             16_000,  92, 432, 'Égyptologue diplômé de l\'Université du Caire, guide officiel des pyramides et du Musée Égyptien.'],
            ['Mariam Saad',     'Histoire Islamique',      14_500,  88, 289, 'Spécialiste du Caire fatimide, elle guide à travers les mosquées, les khans et les cimetières historiques.'],
        ],
        'Tunis' => [
            ['Amine Trabelsi',  'Médina & Patrimoine',     12_000,  90, 367, 'Guide officiel de la médina de Tunis, classée UNESCO, passionné par l\'histoire aghlabide et hafside.'],
            ['Sarra Ben Amor',  'Archéologie Punique',     11_000,  87, 234, 'Archéologue guide, spécialiste de Carthage et des musées nationaux tunisiens.'],
        ],
        'Casablanca' => [
            ['Youssef El Fassi','Architecture & Modernité',13_500,  89, 298, 'Architecte et guide, il décrypte le melting-pot architectural de Casablanca, de l\'art déco à Hassan II.'],
            ['Houda Alami',     'Gastronomie & Médina',    12_000,  86, 213, 'Guide franco-marocaine, elle initie les visiteurs à la cuisine marocaine et aux artères historiques.'],
        ],
        'New York' => [
            ['Michael Carter',  'Histoire & Skyline',      38_000,  92, 534, 'New-Yorkais de naissance, il guide à travers Manhattan, Brooklyn et les grands monuments de la ville.'],
            ['Nadia Benkirane', 'Shopping & Culture',      35_000,  89, 387, 'Guide arabophone à New York depuis 10 ans, spécialisée dans le shopping et les musées incontournables.'],
            ['James Rodriguez', 'Food & Neighbourhoods',   32_000,  87, 312, 'Passionné par les quartiers ethniques et la street-food new-yorkaise, il fait vivre la ville de l\'intérieur.'],
        ],
    ];

    public function run(): void
    {
        if (Guide::count() > 0) {
            $this->command->warn('⚠️  Guides déjà présents — GuideSeeder ignoré.');
            return;
        }

        $destinations = Destination::all()->keyBy('name');
        $inserted     = 0;

        foreach (self::GUIDES_BY_DESTINATION as $destName => $guides) {
            $destination = $destinations->get($destName);

            if (! $destination) {
                $this->command->warn("⚠️  Destination introuvable : {$destName} — guides ignorés.");
                continue;
            }

            $langues = self::LANGUAGES_BY_DESTINATION[$destName] ?? 'Arabe,Français';

            foreach ($guides as [$nom, $specialite, $prixJour, $noteTimes10, $nbAvis, $description]) {
                Guide::create([
                    'nom'            => $nom,
                    'destination_id' => $destination->id,
                    'specialite'     => $specialite,
                    'langues'        => $langues,
                    'prix_jour'      => $prixJour,
                    'note'           => round($noteTimes10 / 10, 1),
                    'nb_avis'        => $nbAvis,
                    'description'    => $description,
                    'disponible'     => true,
                    'image'          => null,
                ]);

                $inserted++;
            }
        }

        $this->command->info("✅  {$inserted} guides générés avec succès.");
    }
}
