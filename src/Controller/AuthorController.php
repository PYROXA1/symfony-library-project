<?php

namespace App\Controller;

use App\Repository\AuthorRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class AuthorController extends AbstractController
{
    #[Route('/author', name: 'app_author')]
    public function index(): Response
    {
        return $this->render('author/index.html.twig', [
            'controller_name' => 'AuthorController',
        ]);
    }

    #[Route('/list', name: 'author_list')]
    public function authorList(): Response
    {
        $authors = [
            ['id' => 1, 'picture' => '/images/Victor-Hugo.jpg', 'username' => 'Victor Hugo', 'email' => 'victor.hugo@gmail.com', 'nb_books' => 100],
            ['id' => 2, 'picture' => '/images/william-shakespeare.jpeg', 'username' => 'William Shakespeare', 'email' => 'william.shakespeare@gmail.com', 'nb_books' => 200],
            ['id' => 3, 'picture' => '/images/Taha_Hussein.jpg', 'username' => 'Taha Hussein', 'email' => 'taha.hussein@gmail.com', 'nb_books' => 300],
        ];

        return $this->render('author/list.html.twig', [
            'authors' => $authors,
        ]);
    }

    #[Route('/authorDetails/{id}', name: 'app_author_details')]
    public function authorDetails(int $id): Response
    {
        return $this->render('author/authorDetails.html.twig', [
            'controller_name' => 'AuthorController',
            'id' => $id,
        ]);
    }

    #[Route('/authors', name: 'author_getAuthors')]
    public function getAuthors(AuthorRepository $authRepo): Response
    {
        $authors = $authRepo->findAll();

        return $this->render('author/list.html.twig', [
            'authors' => $authors,
        ]);
    }


    #[Route('/author/add', name: 'app_author_add')]
public function add(): Response
{
    return $this->render('author/add.html.twig');
}


    #[Route('/delete/{id}', name: 'app_author_delete')]
public function delete(EntityManagerInterface $entityManager, int $id): Response
{
    $author = $entityManager->getRepository(Author::class)->find($id);

    if ($author) {
        $entityManager->remove($author);
        $entityManager->flush();
        $this->addFlash('success', 'Auteur supprimé avec succès !');
    } else {
        $this->addFlash('error', 'Auteur introuvable.');
    }

    return $this->redirectToRoute('app_author_list');
}

}
