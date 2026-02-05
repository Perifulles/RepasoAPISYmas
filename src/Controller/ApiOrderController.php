<?php

namespace App\Controller;

use App\Entity\Order;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/order', name: 'api_orders_')]
final class ApiOrderController extends AbstractController
{
    #[Route('', methods: ['GET'], name: 'list')]
    public function list(EntityManagerInterface $em): JsonResponse
    {
        $orders = $em->getRepository(Order::class)->findBy(['status' => 'confirmado']);
        $data = [];

        foreach ($orders as $order) {
            $data[] = [
                'id' => $order->getId(),
                'order_date' => $order->getOrderDate() ? $order->getOrderDate()->format('d-m-Y') : null,
                'delivery_date' => $order->getDeliveryDate() ? $order->getDeliveryDate()->format('d-m-Y') : null,
                'quantity' => $order->getQuantity() ? $order->getQuantity() : null,
                'status' => $order->getStatus() ? $order->getStatus() : null,
                'observation' => $order->getObservations() ? $order->getObservations() : null,
                'waiter_name' => $order->getWaiter()->getName() ? $order->getWaiter()->getName() : null,
                'customer_name' => $order->getCustomer()->getName() ? $order->getCustomer()->getName() : null,
                'dish_name' => $order->getDish()->getName() ? $order->getDish()->getName() : null,
            ];
        }

        return new JsonResponse($data);
    }
}
