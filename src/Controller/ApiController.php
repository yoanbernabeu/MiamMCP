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

#[Route('/api')]
class ApiController extends AbstractController
{
    #[Route('/restaurants', methods: ['GET'])]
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

    #[Route('/restaurants/{id}/menu', methods: ['GET'])]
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

    #[Route('/orders', methods: ['GET'])]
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

    #[Route('/orders', methods: ['POST'])]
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
