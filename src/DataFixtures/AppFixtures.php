<?php

namespace App\DataFixtures;

use App\Entity\Dish;
use App\Entity\Restaurant;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $restaurants = [
            [
                'name' => 'Bella Napoli',
                'cuisine' => 'Italienne',
                'description' => 'Authentique cuisine italienne, pizzas au feu de bois et pâtes fraîches maison.',
                'address' => '12 rue de la Paix, 75002 Paris',
                'rating' => 4.5,
                'dishes' => [
                    ['name' => 'Pizza Margherita', 'description' => 'Tomate, mozzarella di bufala, basilic frais', 'price' => 12.50, 'category' => 'Pizza'],
                    ['name' => 'Pizza Quattro Formaggi', 'description' => 'Mozzarella, gorgonzola, parmesan, chèvre', 'price' => 14.00, 'category' => 'Pizza'],
                    ['name' => 'Spaghetti Carbonara', 'description' => 'Guanciale, pecorino romano, œuf, poivre noir', 'price' => 13.50, 'category' => 'Pâtes'],
                    ['name' => 'Lasagnes Bolognaise', 'description' => 'Couches de pâtes fraîches, ragù de bœuf, béchamel', 'price' => 14.50, 'category' => 'Pâtes'],
                    ['name' => 'Risotto aux Champignons', 'description' => 'Riz arborio, cèpes, parmesan, truffe noire', 'price' => 16.00, 'category' => 'Risotto'],
                    ['name' => 'Tiramisu', 'description' => 'Mascarpone, café espresso, cacao amer', 'price' => 8.00, 'category' => 'Dessert'],
                    ['name' => 'Panna Cotta', 'description' => 'Crème vanillée, coulis de fruits rouges', 'price' => 7.50, 'category' => 'Dessert'],
                ],
            ],
            [
                'name' => 'Sakura Sushi',
                'cuisine' => 'Japonaise',
                'description' => 'Restaurant japonais traditionnel, sushis préparés minute et ramen artisanaux.',
                'address' => '45 boulevard Saint-Germain, 75005 Paris',
                'rating' => 4.7,
                'dishes' => [
                    ['name' => 'Ramen Tonkotsu', 'description' => 'Bouillon de porc 12h, nouilles fraîches, œuf mollet, chashu', 'price' => 15.00, 'category' => 'Ramen'],
                    ['name' => 'Plateau Sushi Deluxe', 'description' => '12 pièces : saumon, thon, crevette, anguille', 'price' => 22.00, 'category' => 'Sushi'],
                    ['name' => 'Gyoza', 'description' => '6 raviolis grillés au porc et légumes', 'price' => 8.50, 'category' => 'Entrée'],
                    ['name' => 'Tempura de Crevettes', 'description' => '5 crevettes en beignet léger, sauce tentsuyu', 'price' => 13.00, 'category' => 'Entrée'],
                    ['name' => 'Chirashi Saumon', 'description' => 'Bol de riz vinaigré, saumon frais, avocat, sésame', 'price' => 16.50, 'category' => 'Bowl'],
                    ['name' => 'Mochi Glacé', 'description' => 'Assortiment de 3 mochis : matcha, mangue, fraise', 'price' => 7.00, 'category' => 'Dessert'],
                    ['name' => 'Edamame', 'description' => 'Fèves de soja vapeur, fleur de sel', 'price' => 5.00, 'category' => 'Entrée'],
                ],
            ],
            [
                'name' => 'Le Petit Bistrot',
                'cuisine' => 'Française',
                'description' => 'Bistrot parisien classique, cuisine française de terroir revisitée.',
                'address' => '8 rue du Faubourg Saint-Antoine, 75012 Paris',
                'rating' => 4.3,
                'dishes' => [
                    ['name' => 'Bœuf Bourguignon', 'description' => 'Bœuf mijoté au vin rouge, carottes, champignons', 'price' => 18.50, 'category' => 'Plat'],
                    ['name' => 'Confit de Canard', 'description' => 'Cuisse confite, pommes sarladaises, salade', 'price' => 19.00, 'category' => 'Plat'],
                    ['name' => 'Soupe à l\'Oignon', 'description' => 'Oignons caramélisés, bouillon, croûtons gratinés', 'price' => 9.50, 'category' => 'Entrée'],
                    ['name' => 'Tartare de Bœuf', 'description' => 'Bœuf haché au couteau, câpres, cornichons, frites', 'price' => 17.00, 'category' => 'Plat'],
                    ['name' => 'Crème Brûlée', 'description' => 'Vanille de Madagascar, caramel craquant', 'price' => 8.50, 'category' => 'Dessert'],
                    ['name' => 'Tarte Tatin', 'description' => 'Pommes caramélisées, pâte feuilletée, crème fraîche', 'price' => 9.00, 'category' => 'Dessert'],
                    ['name' => 'Salade de Chèvre Chaud', 'description' => 'Mesclun, chèvre gratiné, noix, miel', 'price' => 12.00, 'category' => 'Entrée'],
                ],
            ],
            [
                'name' => 'El Sombrero',
                'cuisine' => 'Mexicaine',
                'description' => 'Saveurs du Mexique, tacos artisanaux et guacamole préparé à la minute.',
                'address' => '23 rue Oberkampf, 75011 Paris',
                'rating' => 4.4,
                'dishes' => [
                    ['name' => 'Tacos al Pastor', 'description' => '3 tacos, porc mariné à l\'achiote, ananas, coriandre', 'price' => 13.00, 'category' => 'Tacos'],
                    ['name' => 'Burrito Poulet', 'description' => 'Tortilla, poulet grillé, riz, haricots noirs, pico de gallo', 'price' => 12.50, 'category' => 'Burrito'],
                    ['name' => 'Guacamole Maison', 'description' => 'Avocat, citron vert, piment jalapeño, tortillas chips', 'price' => 9.00, 'category' => 'Entrée'],
                    ['name' => 'Quesadillas Mixtes', 'description' => 'Fromage fondu, poulet, poivrons, oignons caramélisés', 'price' => 11.50, 'category' => 'Plat'],
                    ['name' => 'Nachos Supreme', 'description' => 'Chips, cheddar, jalapeños, crème, salsa, guacamole', 'price' => 11.00, 'category' => 'Entrée'],
                    ['name' => 'Churros', 'description' => '6 churros croustillants, sauce chocolat noir', 'price' => 7.00, 'category' => 'Dessert'],
                ],
            ],
            [
                'name' => 'Taj Mahal Palace',
                'cuisine' => 'Indienne',
                'description' => 'Cuisine indienne raffinée, épices importées et pain naan au tandoor.',
                'address' => '56 rue du Château d\'Eau, 75010 Paris',
                'rating' => 4.6,
                'dishes' => [
                    ['name' => 'Butter Chicken', 'description' => 'Poulet tandoori dans sauce tomate crémeuse au beurre', 'price' => 15.50, 'category' => 'Curry'],
                    ['name' => 'Palak Paneer', 'description' => 'Épinards frais, fromage paneer, épices douces', 'price' => 13.50, 'category' => 'Curry'],
                    ['name' => 'Biryani Agneau', 'description' => 'Riz basmati parfumé au safran, agneau mijoté, raïta', 'price' => 17.00, 'category' => 'Riz'],
                    ['name' => 'Naan au Fromage', 'description' => 'Pain tandoor fourré au fromage fondu', 'price' => 4.50, 'category' => 'Pain'],
                    ['name' => 'Samosas Légumes', 'description' => '3 beignets croustillants, pommes de terre, petits pois', 'price' => 7.00, 'category' => 'Entrée'],
                    ['name' => 'Tikka Masala Crevettes', 'description' => 'Crevettes marinées, sauce masala onctueuse', 'price' => 18.00, 'category' => 'Curry'],
                    ['name' => 'Gulab Jamun', 'description' => '3 beignets de lait, sirop de cardamome et eau de rose', 'price' => 6.50, 'category' => 'Dessert'],
                ],
            ],
        ];

        foreach ($restaurants as $restaurantData) {
            $restaurant = new Restaurant();
            $restaurant->setName($restaurantData['name']);
            $restaurant->setCuisine($restaurantData['cuisine']);
            $restaurant->setDescription($restaurantData['description']);
            $restaurant->setAddress($restaurantData['address']);
            $restaurant->setRating($restaurantData['rating']);

            foreach ($restaurantData['dishes'] as $dishData) {
                $dish = new Dish();
                $dish->setName($dishData['name']);
                $dish->setDescription($dishData['description']);
                $dish->setPrice($dishData['price']);
                $dish->setCategory($dishData['category']);
                $dish->setAvailable(true);
                $restaurant->addDish($dish);
                $manager->persist($dish);
            }

            $manager->persist($restaurant);
        }

        $manager->flush();
    }
}
