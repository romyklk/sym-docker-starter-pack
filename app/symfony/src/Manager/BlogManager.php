<?php

namespace App\Manager;

use App\Entity\Post;
use App\Repository\PostRepository;

class BlogManager
{
    public function __construct(
        private readonly PostRepository $postRepository,
    ) {
    }

    /**
     * @return Post[]
     */
    public function getPosts(): array
    {
        return $this->postRepository->findBy([], ['date' => 'DESC']);
    }
}
