<?php

declare(strict_types=1);

namespace ModularityLikePosts\Api;

use ModularityLikePosts\Blade\Blade;
use ModularityLikePosts\Helper\GetOptionFields;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use WpService\Implementations\FakeWpService;

class HtmlTransformerTest extends TestCase
{
    #[Override]
    public static function setUpBeforeClass(): void
    {
        // Blade and HtmlTransformer use these plugin constants as default view paths.
        if (!defined('MODULARITYLIKEPOSTS_VIEW_PATH')) {
            define('MODULARITYLIKEPOSTS_VIEW_PATH', dirname(__DIR__, 3) . '/views/');
        }
        if (!defined('MODULARITYLIKEPOSTS_MODULE_VIEW_PATH')) {
            define('MODULARITYLIKEPOSTS_MODULE_VIEW_PATH', dirname(__DIR__) . '/Module/views');
        }
    }

    #[TestDox('gives the view the url of the emblem of the site')]
    public function testGivesViewEmblemUrl()
    {
        $viewData = $this->renderWithEmblemThemeMod('https://site.example/emblem.svg');

        static::assertSame('https://site.example/emblem.svg', $viewData['emblem']);
    }

    #[TestDox('gives the view no emblem when the site has none ($_dataName)')]
    #[DataProvider('missingEmblemProvider')]
    public function testGivesViewNoEmblemWhenSiteHasNone(mixed $themeMod)
    {
        $viewData = $this->renderWithEmblemThemeMod($themeMod);

        static::assertNull($viewData['emblem']);
    }

    /**
     * @return array<string, array{mixed}>
     */
    public static function missingEmblemProvider(): array
    {
        return [
            'never set' => [false],
            'removed' => [''],
        ];
    }

    /**
     * Transforms a list of posts to html and returns the data the view was rendered with.
     *
     * @return array<array-key, mixed>
     */
    private function renderWithEmblemThemeMod(mixed $themeMod): array
    {
        $viewData = [];

        $blade = $this->createStub(Blade::class);
        $blade
            ->method('render')
            ->willReturnCallback(static function (string $_view, array $data) use (&$viewData): string {
                $viewData = $data;
                return '';
            });

        $paramsConfig = $this->createStub(ParamsConfigInterface::class);
        $paramsConfig->method('getHtml')->willReturn(true);
        $paramsConfig->method('getAppearance')->willReturn('collection');

        $wpService = new FakeWpService(['getThemeMod' => static fn(string $name) => $name === 'logotype_emblem' ? $themeMod : false]);

        $transformer = new HtmlTransformer(
            bladeInstance: $blade,
            paramsConfig: $paramsConfig,
            getOptionFieldsHelper: $this->createStub(GetOptionFields::class),
            wpService: $wpService,
        );
        $transformer->transform([]);

        return $viewData;
    }
}
