<?php

namespace ModularityLikePosts\Api;

use ModularityLikePosts\Api\ParamsConfigInterface;
use ModularityLikePosts\Api\PostsTransformerInterface;
use ModularityLikePosts\Blade\Blade;
use ModularityLikePosts\Helper\GetOptionFields;
use WpService\Contracts\GetThemeMod;

class HtmlTransformer implements PostsTransformerInterface {
    public function __construct(
        private Blade $bladeInstance, 
        private ParamsConfigInterface $paramsConfig,
        private GetOptionFields $getOptionFieldsHelper,
        private GetThemeMod $wpService
    )
    {}

    /**
     * Transforms an array of posts into HTML based on the provided configuration.
     *
     * @param array $posts Array of posts to be transformed.
     * @return mixed Transformed HTML or the original array if HTML generation is not enabled.
     */
    public function transform(array $posts): mixed
    {
        if (!$this->paramsConfig->getHtml()) {
            return $posts;
        }

        $icon = $this->getOptionFieldsHelper->getIcon();
        $html = $this->bladeInstance->render(
            $this->paramsConfig->getAppearance(),
            ['posts' => $posts, 'icon' => $icon, 'emblem' => $this->getEmblem()],
            true,
            [MODULARITYLIKEPOSTS_VIEW_PATH]
        );

        return $html;
    }

    /**
     * Get the url of the emblem of the site.
     *
     * @return string|null The emblem url, or null if the site has no emblem.
     */
    private function getEmblem(): ?string
    {
        $emblem = $this->wpService->getThemeMod('logotype_emblem');

        return is_string($emblem) && $emblem !== '' ? $emblem : null;
    }
}