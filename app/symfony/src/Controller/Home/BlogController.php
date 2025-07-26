<?php

declare(strict_types=1);

namespace App\Controller\Home;

use App\Entity\Post;
use App\Manager\BlogManager;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BlogController extends AbstractController
{
    public function __construct(private readonly BlogManager $blogManager)
    {
    }

    #[Route('/blog/posts/{_locale}', name: 'app_posts')]
    public function posts(): Response
    {
        return $this->render('home/blog/posts.html.twig', [
            'posts' => $this->blogManager->getPosts(),
        ]);
    }

    #[Route('/blog/post/{slug}/{_locale}', name: 'app_post')]
    public function post(#[MapEntity(mapping: ['slug' => 'slug'])] Post $post): Response
    {
        return $this->render('home/blog/post.html.twig', [
            'post' => $post,
        ]);
    }
}
