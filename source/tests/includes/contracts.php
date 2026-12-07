<?php

declare(strict_types=1);

namespace Municipio\PostObject {
    interface PostObjectInterface
    {
        public function getId(): int;

        public function getBlogId(): int;

        public function getPostType(): string;

        public function getTitle(): string;

        public function getPermalink(): string;

        public function getImage(?int $width = null, ?int $height = null): ?\ComponentLibrary\Integrations\Image\ImageInterface;
    }
}

namespace ComponentLibrary\Integrations\Image {
    interface ImageInterface
    {
        public function getUrl(): ?string;

        public function getAltText(): ?string;
    }
}
