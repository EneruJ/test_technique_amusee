<?php

namespace App\Controller;

use App\Entity\Image;
use App\Form\ImageType;
use App\Repository\ImageRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ImageController extends AbstractController
{
    /**
     * Page d'accueil affichant la galerie d'images
     */
    #[Route('/', name: 'home')]
    public function index(ImageRepository $imageRepository): Response
    {
        $images = $imageRepository->findAllOrderedByDate();

        return $this->render('admin/images.html.twig', [
            'images' => $images,
        ]);
    }

    /**
     * Page d'administration pour ajouter une nouvelle image
     */
    #[Route('/admin', name: 'admin')]
    public function admin(Request $request, EntityManagerInterface $entityManager): Response
    {
        $image = new Image();
        $form = $this->createForm(ImageType::class, $image);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $entityManager->persist($image);
                $entityManager->flush();

                $this->addFlash('success', 'Image ajoutée avec succès !');

                return $this->redirectToRoute('admin_images');
            } catch (\Exception $e) {
                $this->addFlash('error', 'Une erreur est survenue lors de l\'ajout de l\'image.');
            }
        }

        return $this->render('admin/index.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    /**
     * Page de liste des images pour l'administration
     */
    #[Route('/admin/images', name: 'admin_images')]
    public function adminImages(ImageRepository $imageRepository): Response
    {
        $images = $imageRepository->findAllOrderedByDate();

        return $this->render('admin/images.html.twig', [
            'images' => $images,
        ]);
    }
}
