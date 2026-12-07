<?php

declare(strict_types=1);

namespace ModularityLikePosts\Api\LikedPost;

use JsonSerializable;

/**
 * A liked post, as rendered in the liked posts module and returned by the like endpoint.
 */
final class LikedPost implements JsonSerializable
{
    /**
     * @param string $excerpt The excerpt of the post, trimmed for listing.
     * @param string|null $imageUrl The url of the square image of the post, if it has one.
     * @param string|null $imageAlt The alt text of the square image of the post, if it has one.
     *
     * @mago-expect lint:excessive-parameter-list
     */
    public function __construct(
        public readonly int $id,
        public readonly int $blogId,
        public readonly string $postType,
        public readonly string $title,
        public readonly string $url,
        public readonly string $excerpt,
        public readonly ?string $imageUrl,
        public readonly ?string $imageAlt,
    ) {}

    /**
     * @return array{id: int, blogId: int, postType: string, title: string, url: string, excerpt: string, imageUrl: string|null, imageAlt: string|null}
     */
    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'blogId' => $this->blogId,
            'postType' => $this->postType,
            'title' => $this->title,
            'url' => $this->url,
            'excerpt' => $this->excerpt,
            'imageUrl' => $this->imageUrl,
            'imageAlt' => $this->imageAlt,
        ];
    }
}
