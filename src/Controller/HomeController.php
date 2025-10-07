<?php

namespace App\Controller;

use App\Entity\Demande;
use App\Entity\Course;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(EntityManagerInterface $entityManager): Response
    {
        // Récupérer les statistiques
        $demandes = $entityManager->getRepository(Demande::class)->findAll();
        $courses = $entityManager->getRepository(Course::class)->findAll();

        return $this->render('home/index.html.twig', [
            'demandes' => $demandes,
            'courses' => $courses,
        ]);
    }
}