<?php

namespace App\Controller;

use App\Entity\Dish;
use App\Repository\DishRepository;
use App\Repository\OrderRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/dishes', name: 'api_dishes_')]
final class ApiDishesController extends AbstractController
{

    #[Route('', methods: ['GET'], name: 'list')]
    public function list(EntityManagerInterface $em, DishRepository $dishRepository): JsonResponse
    {
        $dishes = $dishRepository->findAll();
        $data = [];

        foreach ($dishes as $dish) {
            $data[] = [
                'id' => $dish->getId(),
                'name' => $dish->getName(),
                'description' => $dish->getDescription(),
                'price' => $dish->getPrice(),
                'category' => $dish->getCategory(),
                'allergens' => $dish->getAllergens(),
                'prep_time' => $dish->getPrepTime(),
                'available_stock' => $dish->getAvailableStock(),
                'waiter_name' => $dish->getWaiter()->getName(),
            ];
        }

        return new JsonResponse($data);
    }

    #[Route('/{id}', methods: ['GET'], name: 'show')]
    public function show(?Dish $dish): JsonResponse
    {

        if (!$dish) {
            return new JsonResponse('tu puta madre payo mierda', 202);
        }
        return new JsonResponse([
            'id' => $dish->getId(),
            'name' => $dish->getName(),
            'description' => $dish->getDescription(),
            'price' => $dish->getPrice(),
            'category' => $dish->getCategory(),
            'allergens' => $dish->getAllergens(),
            'prep_time' => $dish->getPrepTime(),
            'available_stock' => $dish->getAvailableStock(),
            'waiter_name' => $dish->getWaiter()->getName(),
        ]);
    }




}
