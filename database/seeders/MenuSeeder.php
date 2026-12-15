<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Dish;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->menu() as $position => $data) {
            $category = Category::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'position' => $position + 1,
                    'is_active' => true,
                ],
            );

            foreach ($data['dishes'] as $index => [$name, $description, $price, $image, $featured]) {
                Dish::updateOrCreate(
                    ['name' => $name, 'category_id' => $category->id],
                    [
                        'description' => $description,
                        'price' => $price,
                        'image' => "images/dishes/{$image}.jpg",
                        'is_featured' => $featured,
                        'is_available' => true,
                        'position' => $index + 1,
                    ],
                );
            }
        }
    }

    /**
     * @return array<int, array{name: string, slug: string, description: string, dishes: array<int, array{0: string, 1: string, 2: int, 3: string, 4: bool}>}>
     */
    private function menu(): array
    {
        return [
            [
                'name' => 'Entrées',
                'slug' => 'entrees',
                'description' => 'Pour éveiller les papilles',
                'dishes' => [
                    ['Burrata & tomates anciennes', 'Burrata crémeuse des Pouilles, tomates anciennes du Souss, huile d\'olive de l\'Atlas et basilic frais.', 145, 'burrata-tomates', false],
                    ['Salade de crevettes royales', 'Crevettes sautées à l\'ail, avocat, agrumes confits et vinaigrette au citron beldi.', 165, 'salade-crevettes', true],
                    ['Velouté de potiron & ras el hanout', 'Velouté onctueux de potiron rôti, crème fouettée au ras el hanout et graines torréfiées.', 95, 'veloute-potiron', false],
                    ['Briouates dorées', 'Feuilles de brick croustillantes farcies au fromage frais, herbes et une touche de harissa douce.', 85, 'briouates', false],
                    ['Saumon gravlax aux grenades', 'Saumon mariné maison, grenade, oignon rouge pickles et crème citronnée à l\'aneth.', 155, 'saumon-gravlax', false],
                    ['Salade Royale du jardin', 'Jeunes pousses, feta, olives de Meknès, concombre croquant et vinaigrette à l\'origan.', 110, 'salade-royale', false],
                ],
            ],
            [
                'name' => 'Plats principaux',
                'slug' => 'plats-principaux',
                'description' => 'L\'art de la table française',
                'dishes' => [
                    ['Filet de bar, beurre blanc', 'Filet de bar de ligne poêlé, légumes glacés, beurre blanc au safran de Taliouine.', 265, 'filet-de-bar', true],
                    ['Pavé de saumon rôti', 'Saumon rôti à l\'unilatéral, linguine de légumes et sauce vierge aux agrumes.', 245, 'saumon-roti', false],
                    ['Linguine aux crevettes', 'Linguine al dente, crevettes de Dakhla, tomates confites, ail et piment d\'Espelette.', 215, 'linguine-crevettes', false],
                    ['Tagliatelles à la truffe', 'Tagliatelles fraîches, crème de parmesan affiné 24 mois et copeaux de truffe noire.', 285, 'tagliatelles-truffe', true],
                    ['Côte de veau rôtie', 'Côte de veau fermier rôtie, pommes grenaille, jus corsé au thym et légumes croquants.', 340, 'cote-de-veau', false],
                    ['Penne all\'arrabbiata', 'Penne rigate, sauce tomate pimentée mijotée, basilic et parmesan.', 160, 'penne-arrabbiata', false],
                ],
            ],
            [
                'name' => 'Grillades',
                'slug' => 'grillades',
                'description' => 'Saisies au feu de bois',
                'dishes' => [
                    ['Entrecôte maturée & frites maison', 'Entrecôte maturée 30 jours, frites fraîches à la fleur de sel et sauce béarnaise.', 320, 'entrecote-frites', true],
                    ['Filet de bœuf Rossini', 'Filet de bœuf tendre tranché, réduction au porto et poivre noir de Kampot.', 380, 'filet-de-boeuf', false],
                    ['Brochettes mixtes du chef', 'Assortiment de brochettes de bœuf, poulet et légumes grillés, sauces maison.', 230, 'brochettes-mixtes', false],
                    ['Brochettes de kefta', 'Kefta d\'agneau aux épices douces, frites, tomates grillées et oignons au sumac.', 175, 'brochettes-kefta', false],
                    ['Carré d\'agneau en croûte d\'herbes', 'Carré d\'agneau de l\'Atlas, croûte d\'herbes fraîches, jus au romarin.', 360, 'carre-agneau', true],
                    ['Short ribs fumés', 'Travers de bœuf fumés 12 heures, glaçage miel-épices et salade de chou.', 295, 'short-ribs', false],
                ],
            ],
            [
                'name' => 'Spécialités marocaines',
                'slug' => 'specialites-marocaines',
                'description' => 'Les trésors de Marrakech',
                'dishes' => [
                    ['Tajine d\'agneau aux pruneaux', 'Épaule d\'agneau confite, pruneaux caramélisés, amandes grillées et sésame.', 260, 'tajine-agneau', true],
                    ['Harira royale', 'La soupe traditionnelle aux tomates, lentilles, pois chiches et herbes fraîches, servie avec dattes.', 75, 'harira', false],
                    ['Couscous royal aux sept légumes', 'Semoule roulée à la main, agneau, poulet, merguez maison et bouillon parfumé.', 240, 'couscous-royal', true],
                    ['Tajine de poulet au citron confit', 'Poulet fermier, citrons confits maison, olives violettes et safran.', 210, 'tajine-poulet-citron', false],
                    ['Tajine de kefta aux œufs', 'Boulettes de kefta mijotées dans une sauce tomate épicée, œufs pochés et coriandre.', 180, 'tajine-kefta', false],
                    ['Poulet m\'hammer & riz safrané', 'Poulet fondant aux épices, riz parfumé au safran et sauce chermoula.', 220, 'poulet-mhammer', false],
                ],
            ],
            [
                'name' => 'Desserts',
                'slug' => 'desserts',
                'description' => 'Une douce conclusion',
                'dishes' => [
                    ['Tiramisu à la fleur d\'oranger', 'Mascarpone léger, biscuit imbibé de café, cacao et une touche de fleur d\'oranger.', 85, 'tiramisu', false],
                    ['Fraisier royal', 'Génoise moelleuse, crème mousseline vanille et fraises fraîches de saison.', 95, 'fraisier', true],
                    ['Fondant au chocolat grand cru', 'Chocolat noir 70 %, cœur coulant, crème glacée vanille de Madagascar.', 90, 'fondant-chocolat', false],
                    ['Assortiment de macarons', 'Six macarons maison : pistache, rose, framboise, vanille, chocolat et caramel.', 80, 'macarons', false],
                    ['Panna cotta aux fruits rouges', 'Panna cotta onctueuse, coulis de fruits rouges et fraises fraîches.', 75, 'panna-cotta', false],
                    ['Crêpes fraises & chantilly', 'Crêpes fines, fraises fraîches, chantilly maison et miel d\'acacia.', 70, 'crepes-fraises', false],
                ],
            ],
            [
                'name' => 'Boissons',
                'slug' => 'boissons',
                'description' => 'Rafraîchissements & signatures',
                'dishes' => [
                    ['Thé glacé à la menthe', 'Thé vert infusé à la menthe fraîche, servi glacé avec citron et fleur d\'oranger.', 45, 'the-menthe-glace', true],
                    ['Jus d\'orange pressé', 'Oranges de Berkane pressées minute.', 40, 'jus-orange', false],
                    ['Cocktail Royal (sans alcool)', 'Création signature : agrumes, romarin fumé, sirop de miel et eau pétillante.', 75, 'cocktail-royal', false],
                    ['Mocktail fraise & basilic', 'Fraises fraîches, basilic, citron vert et soda artisanal.', 65, 'mocktail-fraise', false],
                    ['Café latte', 'Espresso de torréfaction artisanale et lait velouté.', 35, 'cafe-latte', false],
                    ['Thé glacé citron', 'Thé noir infusé à froid, citron vert et sucre de canne.', 45, 'the-glace-citron', false],
                ],
            ],
        ];
    }
}
