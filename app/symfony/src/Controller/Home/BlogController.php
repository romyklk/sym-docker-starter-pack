<?php

declare(strict_types=1);

namespace App\Controller\Home;

use App\Entity\Post;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BlogController extends AbstractController
{
    #[Route('/posts/{_locale}', name: 'app_posts')]
    public function articles(): Response
    {
        return $this->render('home/blog/posts.html.twig', []);
    }

    #[Route('/post/{id}/{_locale}', name: 'app_post')]
    public function post(Post $post): Response
    {
        return $this->render('home/blog/post.html.twig', []);
    }
}
