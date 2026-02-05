<?php

namespace App\Controller;

use App\Entity\Waiter;
use App\Form\WaiterType;
use App\Repository\WaiterRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/waiter')]
final class WaiterController extends AbstractController
{
    #[Route(name: 'app_waiter_index', methods: ['GET'])]
    public function index(WaiterRepository $waiterRepository): Response
    {
        return $this->render('waiter/index.html.twig', [
            'waiters' => $waiterRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_waiter_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $waiter = new Waiter();
        $form = $this->createForm(WaiterType::class, $waiter);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($waiter);
            $entityManager->flush();

            return $this->redirectToRoute('app_waiter_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('waiter/new.html.twig', [
            'waiter' => $waiter,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_waiter_show', methods: ['GET'])]
    public function show(Waiter $waiter): Response
    {
        return $this->render('waiter/show.html.twig', [
            'waiter' => $waiter,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_waiter_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Waiter $waiter, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(WaiterType::class, $waiter);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_waiter_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('waiter/edit.html.twig', [
            'waiter' => $waiter,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_waiter_delete', methods: ['POST'])]
    public function delete(Request $request, Waiter $waiter, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$waiter->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($waiter);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_waiter_index', [], Response::HTTP_SEE_OTHER);
    }
}
