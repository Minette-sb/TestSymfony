<?php

namespace App\Controller;

use App\Entity\UsineEmnaSbai;
use App\Form\AddEditUsineEmnaSbaiType;
use App\Repository\UsineEmnaSbaiRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class UsineEmnaSbaiController extends AbstractController
{
    #[Route('/usine/emna/sbai', name: 'app_usine_emna_sbai')]
    public function index(): Response
    {
        return $this->render('usine_emna_sbai/index.html.twig', [
            'controller_name' => 'UsineEmnaSbaiController',
        ]);
    }

    #[Route('/usine/emna/sbai/list', name:'app_usine_emna_sbai_list')]
    public function usineList(UsineEmnaSbaiRepository $usineRepo): Response
    {
        $usines = $usineRepo->findAll();
        return $this->render('usine_emna_sbai/list.html.twig', [
            'usines' => $usines,
        ]);
    }

    #[Route('/usine/emna/sbai/details/{id}', name:'app_usine_emna_sbai_details')]
    public function usineDetails($id, UsineEmnaSbaiRepository $usineRepo): Response
    {
        $usine = $usineRepo->find($id);
        return $this->render('usine_emna_sbai/details.html.twig', [
            'title' => 'Usine Details',
            'usine' => $usine,
        ]);
    }

    #[Route('/usine/emna/sbai/add', name:'app_usine_emna_sbai_add')]
    public function usineAdd(EntityManagerInterface $em)
    {
        $usine = new UsineEmnaSbai();
        $usine->setNom('Usine Test');
        $usine->setNbMatereil(5);
        $usine->setDateProduction(new \DateTime());
        $usine->setStatut(true);

        $em->persist($usine);
        $em->flush();

        dd($usine);
    }

    #[Route('/usine/emna/sbai/create', name:'app_usine_emna_sbai_create')]
    public function usineCreate(Request $request, EntityManagerInterface $em)
    {
        $usine = new UsineEmnaSbai();
        $form = $this->createForm(AddEditUsineEmnaSbaiType::class, $usine);
        $form->handleRequest($request);

        if($form->isSubmitted()){
            $em->persist($usine);
            $em->flush();
            return $this->redirectToRoute('app_usine_emna_sbai_list');
        }

        return $this->render('usine_emna_sbai/form.html.twig', [
            'title'=> 'Create Usine',
            'form' => $form
        ]);
    }

    #[Route('/usine/emna/sbai/update/{id}', name:'app_usine_emna_sbai_update')]
    public function usineUpdate($id, Request $request, EntityManagerInterface $em, UsineEmnaSbaiRepository $usineRepo)
    {
        $usine = $usineRepo->find($id);
        $form = $this->createForm(AddEditUsineEmnaSbaiType::class, $usine);
        $form->handleRequest($request);

        if($form->isSubmitted()){
            $em->flush();
            return $this->redirectToRoute('app_usine_emna_sbai_list');
        }

        return $this->render('usine_emna_sbai/form.html.twig', [
            'title'=> 'Update Usine',
            'form' => $form
        ]);
    }

    #[Route('/usine/emna/sbai/edit/{id}', name:'app_usine_emna_sbai_edit')]
    public function usineEdit($id, EntityManagerInterface $em, UsineEmnaSbaiRepository $usineRepo)
    {
        $usine = $usineRepo->find($id);
        $usine->setNbMatereil($usine->getNbMatereil() + 1);
        $em->flush();
        dd($usine);
    }

    #[Route('/usine/emna/sbai/delete/{id}', name:'app_usine_emna_sbai_delete')]
    public function usineDelete($id, EntityManagerInterface $em, UsineEmnaSbaiRepository $usineRepo)
    {
        $usine = $usineRepo->find($id);
        $em->remove($usine);
        $em->flush();
        return $this->redirectToRoute('app_usine_emna_sbai_list');
    }
}
