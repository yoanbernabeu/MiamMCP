<?php

namespace App\Controller;

use App\Entity\Dish;
use App\Entity\Order;
use App\Entity\OrderItem;
use App\Repository\OrderRepository;
use App\Repository\RestaurantRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use YoanBernabeu\WebMcpBundle\Attribute\AsWebMcpTool;
use YoanBernabeu\WebMcpBundle\Attribute\WebMcpInput;

#[Route('/api')]
class ApiController extends AbstractController
{
    #[Route('/restaurants', name: 'api_restaurants', methods: ['GET'])]
    #[AsWebMcpTool(
        name: 'search_restaurants',
        description: 'Rechercher des restaurants par type de cuisine (italienne, japonaise, française, mexicaine, indienne) ou lister tous les restaurants disponibles.',
        inputs: [
            new WebMcpInput(name: 'cuisine', type: 'string', description: 'Type de cuisine à rechercher (ex: japonaise, italienne). Laisser vide pour tous les restaurants.'),
        ],
    )]
    public function restaurants(Request $request, RestaurantRepository $repository): JsonResponse
    {
        $cuisine = $request->query->get('cuisine');

        $restaurants = $cuisine
            ? $repository->findByCuisine($cuisine)
            : $repository->findAll();

        $data = array_map(fn($r) => [
            'id' => $r->getId(),
            'name' => $r->getName(),
            'cuisine' => $r->getCuisine(),
            'description' => $r->getDescription(),
            'address' => $r->getAddress(),
            'rating' => $r->getRating(),
        ], $restaurants);

        return $this->json($data);
    }

    #[Route('/restaurants/{id}/menu', name: 'api_restaurant_menu', methods: ['GET'])]
    #[AsWebMcpTool(
        name: 'get_menu',
        description: "Obtenir la carte complète (liste des plats avec prix) d'un restaurant spécifique à partir de son identifiant.",
        inputs: [
            new WebMcpInput(name: 'restaurant_id', type: 'number', description: "L'identifiant du restaurant dont on veut voir le menu.", required: true, mapTo: 'id'),
        ],
    )]
    public function menu(int $id, RestaurantRepository $repository): JsonResponse
    {
        $restaurant = $repository->find($id);

        if (!$restaurant) {
            return $this->json(['error' => 'Restaurant non trouvé'], 404);
        }

        $dishes = array_map(fn(Dish $d) => [
            'id' => $d->getId(),
            'name' => $d->getName(),
            'description' => $d->getDescription(),
            'price' => $d->getPrice(),
            'category' => $d->getCategory(),
            'available' => $d->isAvailable(),
        ], $restaurant->getDishes()->toArray());

        return $this->json([
            'restaurant' => $restaurant->getName(),
            'cuisine' => $restaurant->getCuisine(),
            'dishes' => array_values($dishes),
        ]);
    }

    #[Route('/orders', name: 'api_orders', methods: ['GET'])]
    #[AsWebMcpTool(
        name: 'get_pending_orders',
        description: "Recuperer la liste de toutes les commandes en cours (status pending). Cette information n'est pas visible sur la page, seul cet outil permet d'y acceder.",
    )]
    public function orders(OrderRepository $orderRepository): JsonResponse
    {
        $orders = $orderRepository->findBy(['status' => 'pending'], ['createdAt' => 'DESC']);

        $data = array_map(fn(Order $o) => [
            'order_id' => $o->getId(),
            'restaurant' => $o->getRestaurant()->getName(),
            'customer_name' => $o->getCustomerName(),
            'status' => $o->getStatus(),
            'total_amount' => $o->getTotalAmount(),
            'items_count' => $o->getItems()->count(),
            'created_at' => $o->getCreatedAt()->format('Y-m-d H:i:s'),
        ], $orders);

        return $this->json($data);
    }

    #[Route('/orders', name: 'api_create_order', methods: ['POST'])]
    #[AsWebMcpTool(
        name: 'place_order',
        description: "Passer une commande de plats dans un restaurant. Nécessite l'ID du restaurant, le nom du client et la liste des plats avec leurs quantités.",
        inputs: [
            new WebMcpInput(name: 'restaurant_id', type: 'number', description: "L'identifiant du restaurant.", required: true),
            new WebMcpInput(name: 'customer_name', type: 'string', description: 'Le nom du client pour la commande.'),
            new WebMcpInput(name: 'items', type: 'array', description: 'Liste des plats à commander.', required: true),
        ],
    )]
    public function createOrder(Request $request, EntityManagerInterface $em, RestaurantRepository $restaurantRepository): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!$data || !isset($data['restaurant_id'], $data['items'])) {
            return $this->json(['error' => 'Données invalides. Champs requis : restaurant_id, items'], 400);
        }

        $restaurant = $restaurantRepository->find($data['restaurant_id']);
        if (!$restaurant) {
            return $this->json(['error' => 'Restaurant non trouvé'], 404);
        }

        $order = new Order();
        $order->setRestaurant($restaurant);
        $order->setCustomerName($data['customer_name'] ?? 'Client anonyme');

        $totalAmount = 0;

        foreach ($data['items'] as $itemData) {
            if (!isset($itemData['dish_id'], $itemData['quantity'])) {
                return $this->json(['error' => 'Chaque item doit contenir dish_id et quantity'], 400);
            }

            $dish = $em->getRepository(Dish::class)->find($itemData['dish_id']);
            if (!$dish) {
                return $this->json(['error' => "Plat #{$itemData['dish_id']} non trouvé"], 404);
            }

            $orderItem = new OrderItem();
            $orderItem->setDish($dish);
            $orderItem->setQuantity($itemData['quantity']);
            $orderItem->setUnitPrice($dish->getPrice());
            $order->addItem($orderItem);

            $totalAmount += $dish->getPrice() * $itemData['quantity'];
        }

        $order->setTotalAmount($totalAmount);

        $em->persist($order);
        $em->flush();

        return $this->json([
            'order_id' => $order->getId(),
            'status' => $order->getStatus(),
            'total_amount' => $order->getTotalAmount(),
            'customer_name' => $order->getCustomerName(),
            'items_count' => $order->getItems()->count(),
        ], 201);
    }
}
