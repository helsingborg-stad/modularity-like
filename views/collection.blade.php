@if(!empty($posts))
    @foreach($posts as $post)
        @if(!empty($post))
            @collection__item([
                'link' => $post->url,
                'classList' => ['like-posts__collection-item', 'c-collection__item--post', 'u-height--100'],
                'attributeList' => ['data-observe-resizes' => ''],
                'bordered' => true,
            ])
            @slot('floating')
                @element([
                    'attributeList' => [
                        'data-js-like-icon-wrapper' => '',
                        'role' => 'button',
                        'aria-pressed' => 'false',
                        'tabindex' => '0',
                    ],
                ])
                    @icon([
                        'icon' => $icon,
                        'size' => 'md',
                        'attributeList' => [
                            'data-like-icon' => '',
                            'data-post-type' => $post->postType,
                            'data-post-id' => $post->id,
                            'data-blog-id' => $post->blogId
                        ]
                    ])
                    @endicon
                @endelement
            @endslot
            @if($post->imageUrl ?? $emblem)
                @slot('before')
                    @image([
                        'src' => $post->imageUrl ?? $emblem,
                        'alt' => $post->imageAlt,
                        'classList' => ['u-width--100'],
                    ])
                    @endimage
                @endslot
            @endif
                @group([
                    'direction' => 'vertical'
                ])
                @group([
                    'justifyContent' => 'space-between'
                ])
                    @typography([
                        'element' => 'h2',
                        'variant' => 'h3',
                        'useHeadingsContext' => false,
                    ])
                        {!! $post->title !!}
                    @endtypography
                @endgroup
                @typography([])
                    {!! $post->excerpt !!}
                @endtypography

                @endgroup
            @endcollection__item
        @endif
    @endforeach
@endif