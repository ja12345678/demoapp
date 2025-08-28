<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\ProduktRepository;
use App\Entity\Produkt;
use App\Form\ProduktForm;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;


final class ProductController extends AbstractController
{
    #[Route('/products', name: 'product_index')]
    public function index(ProduktRepository $repository): Response
    {
        return $this->render('product/index.html.twig', [
            'products' => $repository->findAll(),
        ]);
    }
    #[Route('/products/{id<\d+>}', name: 'product_show')]
    public function show(Produkt $product): Response 
    {
     return $this->render('product/show.html.twig', [
     'product' => $product
     ]);
    }
    #[Route('/product/new', name: 'product_new')]
    public function new(Request $request, EntityManagerInterface $manager): Response
    {

        $product = new Produkt;

        $form = $this->createForm(ProduktForm::class, $product);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {

            $manager->persist($product);

            $manager->flush();

            $this->addFlash(
                'notice',
                'Product created successfully!'
            );

            return $this->redirectToRoute('product_show', [
                'id'=>$product->getId(),
            ]);
        }

        return $this->render('product/new.html.twig', [
            'form' => $form,
        ]);
    }
    #[Route('/product/{id<\d+>}/edit', name: 'product_edit')]
    public function edit(Produkt $product, Request $request, EntityManagerInterface $manager): Response
    {

        $form = $this->createForm(ProduktForm::class, $product);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {


            $manager->flush();

            $this->addFlash(
                'notice',
                'Product updated successfully!'
            );

            return $this->redirectToRoute('product_show', [
                'id'=>$product->getId(),
            ]);
        }

        return $this->render('product/edit.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/product/{id<\d+>}/delete', name: 'product_delete')]
    public function delete(Request $request, Produkt $product, EntityManagerInterface $manager): Response
    {
        if ($request->isMethod('POST')) {

             $manager->remove($product);

              $manager->flush();

             $this->addFlash(
                'notice',
                'Produkt został usunięty'
             );

             return $this->redirectToRoute('product_index');
        }
       
        return $this->render('product/delete.html.twig', [
            'id'=> $product->getId(),
        ]);
    }
}
