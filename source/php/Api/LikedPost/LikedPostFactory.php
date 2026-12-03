<?php

declare(strict_types=1);

namespace ModularityLikePosts\Api\LikedPost;

use Closure;
use Municipio\PostObject\PostObjectInterface;

/**
 * Creates liked posts from post objects.
 */
class LikedPostFactory
{
    private const EXCERPT_WORD_COUNT = 10;
    private const IMAGE_SIZE = 500;

    /**
     * @param Closure $getExcerpt fn(PostObjectInterface $post, int $nbrOfWords): string
     */
    public function __construct(
        private Closure $getExcerpt,
    ) {}

    public function create(PostObjectInterface $post): LikedPost
    {
        $image = $post->getImage(self::IMAGE_SIZE, self::IMAGE_SIZE);

        return new LikedPost(
            $post->getId(),
            $post->getBlogId(),
            $post->getPostType(),
            $post->getTitle(),
            $post->getPermalink(),
            ($this->getExcerpt)($post, self::EXCERPT_WORD_COUNT),
            $image?->getUrl(),
            $image?->getAltText(),
        );
    }
}
