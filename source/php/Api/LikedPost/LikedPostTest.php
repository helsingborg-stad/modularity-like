<?php

declare(strict_types=1);

namespace ModularityLikePosts\Api\LikedPost;

use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class LikedPostTest extends TestCase
{
    #[TestDox('serializes to JSON with the id, blog id, post type, title, url, excerpt, image url and image alt text of the liked post')]
    public function testSerializesAllFields()
    {
        $likedPost = new LikedPost(7, 2, 'page', 'Library', 'https://site.example/library/', 'Books for everyone', 'https://site.example/library.jpg', 'Library entrance');

        static::assertSame(
            [
                'id' => 7,
                'blogId' => 2,
                'postType' => 'page',
                'title' => 'Library',
                'url' => 'https://site.example/library/',
                'excerpt' => 'Books for everyone',
                'imageUrl' => 'https://site.example/library.jpg',
                'imageAlt' => 'Library entrance',
            ],
            json_decode(json_encode($likedPost), true),
        );
    }

    #[TestDox('serializes a liked post without an image with a null image url and image alt text')]
    public function testSerializesMissingImageAsNull()
    {
        $likedPost = new LikedPost(7, 2, 'page', 'Library', 'https://site.example/library/', '', null, null);
        $json = $likedPost->jsonSerialize();

        static::assertNull($json['imageUrl']);
        static::assertNull($json['imageAlt']);
    }
}
