<?php

declare(strict_types=1);

namespace ModularityLikePosts;

use ModularityLikePosts\Helper\GetOptionFields;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use WpService\Implementations\FakeWpService;

class LikeIconCounterTest extends TestCase
{
    #[TestDox('registers a page that holds the liked posts block as a liked posts page')]
    public function testRegistersPageWithLikedPostsBlock()
    {
        $wpService = $this->createWpService();
        $post = (object) ['ID' => 5, 'post_content' => '<!-- wp:acf/liked-posts {"name":"acf/liked-posts"} /-->'];

        $this->createLikeIconCounter($wpService)->checkForLikedModule(5, $post);

        static::assertSame([['liked_posts_page_ids', [5 => 5]]], $wpService->methodCalls['updateOption']);
    }

    #[TestDox('registers a page that holds the liked posts module as a liked posts page')]
    public function testRegistersPageWithLikedPostsModule()
    {
        $wpService = $this->createWpService([['main-area' => ['modules' => [['name' => 'mod-liked-posts']]]]]);
        $post = (object) ['ID' => 5, 'post_content' => ''];

        $this->createLikeIconCounter($wpService)->checkForLikedModule(5, $post);

        static::assertSame([['liked_posts_page_ids', [5 => 5]]], $wpService->methodCalls['updateOption']);
    }

    #[TestDox('unregisters a page that holds neither the liked posts block nor the module')]
    public function testUnregistersPageWithoutLikedPosts()
    {
        $wpService = $this->createWpService();
        $post = (object) ['ID' => 5, 'post_content' => '<!-- wp:paragraph --><p>Hello</p><!-- /wp:paragraph -->'];

        $this->createLikeIconCounter($wpService, [5 => 5, 8 => 8])->checkForLikedModule(5, $post);

        static::assertSame([['liked_posts_page_ids', [8 => 8]]], $wpService->methodCalls['updateOption']);
    }

    /**
     * @param array<mixed> $modularityModules
     */
    private function createWpService(array $modularityModules = []): FakeWpService
    {
        return new FakeWpService(['getPostMeta' => $modularityModules, 'updateOption' => true]);
    }

    /**
     * @param array<int, int> $likedPostsPageIds
     */
    private function createLikeIconCounter(FakeWpService $wpService, array $likedPostsPageIds = []): LikeIconCounter
    {
        $getOptionFields = $this->createStub(GetOptionFields::class);
        $getOptionFields->method('getLikedPostsPageIds')->willReturn($likedPostsPageIds);

        return new LikeIconCounter($getOptionFields, $wpService);
    }
}
