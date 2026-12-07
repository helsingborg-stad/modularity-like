<?php

declare(strict_types=1);

namespace ModularityLikePosts\Api\LikedPost;

use Closure;
use ComponentLibrary\Integrations\Image\ImageInterface;
use Municipio\PostObject\PostObjectInterface;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class LikedPostFactoryTest extends TestCase
{
    #[TestDox('creates a liked post with the id, blog id, post type, title and url of the post')]
    public function testCreatesLikedPostWithPostData()
    {
        $likedPost = $this->createFactory()->create($this->getPost());

        static::assertSame(7, $likedPost->id);
        static::assertSame(2, $likedPost->blogId);
        static::assertSame('page', $likedPost->postType);
        static::assertSame('Library', $likedPost->title);
        static::assertSame('https://site.example/library/', $likedPost->url);
    }

    #[TestDox('gives the liked post the excerpt of the post trimmed to ten words')]
    public function testGivesLikedPostExcerptTrimmedToTenWords()
    {
        $factory = new LikedPostFactory(static fn(PostObjectInterface $post, int $nbrOfWords) => "{$nbrOfWords} words of {$post->getId()}");

        static::assertSame('10 words of 7', $factory->create($this->getPost())->excerpt);
    }

    #[TestDox('gives the liked post the url of the 500x500 image of the post')]
    public function testGivesLikedPostUrlOfSquareImage()
    {
        $image = $this->createStub(ImageInterface::class);
        $image->method('getUrl')->willReturn('https://site.example/library-500x500.jpg');

        $post = $this->getPost(static fn(?int $width, ?int $height) => $width === 500 && $height === 500 ? $image : null);

        static::assertSame('https://site.example/library-500x500.jpg', $this->createFactory()->create($post)->imageUrl);
    }

    #[TestDox('gives the liked post the alt text of the 500x500 image of the post')]
    public function testGivesLikedPostAltTextOfSquareImage()
    {
        $image = $this->createStub(ImageInterface::class);
        $image->method('getAltText')->willReturn('Library entrance');

        $post = $this->getPost(static fn(?int $width, ?int $height) => $width === 500 && $height === 500 ? $image : null);

        static::assertSame('Library entrance', $this->createFactory()->create($post)->imageAlt);
    }

    #[TestDox('gives the liked post no image url when the post has no image')]
    public function testGivesLikedPostNoImageUrlWithoutImage()
    {
        static::assertNull($this->createFactory()->create($this->getPost())->imageUrl);
    }

    #[TestDox('gives the liked post no image alt text when the post has no image')]
    public function testGivesLikedPostNoImageAltWithoutImage()
    {
        static::assertNull($this->createFactory()->create($this->getPost())->imageAlt);
    }

    private function createFactory(): LikedPostFactory
    {
        return new LikedPostFactory(static fn() => '');
    }

    private function getPost(?Closure $getImage = null): PostObjectInterface
    {
        $post = $this->createStub(PostObjectInterface::class);
        $post->method('getId')->willReturn(7);
        $post->method('getBlogId')->willReturn(2);
        $post->method('getPostType')->willReturn('page');
        $post->method('getTitle')->willReturn('Library');
        $post->method('getPermalink')->willReturn('https://site.example/library/');
        $post->method('getImage')->willReturnCallback($getImage ?? static fn() => null);

        return $post;
    }
}
