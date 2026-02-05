<?php

namespace App\Entity;

use App\Repository\OrderRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: OrderRepository::class)]
#[ORM\Table(name: '`order`')]
class Order
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTime $order_date = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTime $delivery_date = null;

    #[ORM\Column]
    private ?int $quantity = null;

    #[ORM\Column(length: 15, nullable: true)]
    private ?string $status = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $observations = null;

    #[ORM\ManyToOne(inversedBy: 'orders')]
    private ?Waiter $Waiter = null;

    #[ORM\ManyToOne(inversedBy: 'orders')]
    private ?Customer $Customer = null;

    #[ORM\ManyToOne(inversedBy: 'orders')]
    private ?Dish $Dish = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOrderDate(): ?\DateTime
    {
        return $this->order_date;
    }

    public function setOrderDate(\DateTime $order_date): static
    {
        $this->order_date = $order_date;

        return $this;
    }

    public function getDeliveryDate(): ?\DateTime
    {
        return $this->delivery_date;
    }

    public function setDeliveryDate(?\DateTime $delivery_date): static
    {
        $this->delivery_date = $delivery_date;

        return $this;
    }

    public function getQuantity(): ?int
    {
        return $this->quantity;
    }

    public function setQuantity(int $quantity): static
    {
        $this->quantity = $quantity;

        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getObservations(): ?string
    {
        return $this->observations;
    }

    public function setObservations(?string $observations): static
    {
        $this->observations = $observations;

        return $this;
    }

    public function getWaiter(): ?Waiter
    {
        return $this->Waiter;
    }

    public function setWaiter(?Waiter $Waiter): static
    {
        $this->Waiter = $Waiter;

        return $this;
    }

    public function getCustomer(): ?Customer
    {
        return $this->Customer;
    }

    public function setCustomer(?Customer $Customer): static
    {
        $this->Customer = $Customer;

        return $this;
    }

    public function getDish(): ?Dish
    {
        return $this->Dish;
    }

    public function setDish(?Dish $Dish): static
    {
        $this->Dish = $Dish;

        return $this;
    }
}
