@if(!empty($posts))
    @foreach($posts as $post)
        @if(!empty($post))
            @collection__item([
                'link' => $post->url,
                'displayIcon' => false,
                'classList' => ['like-posts__list-item'],
            ])
            @slot('before')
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
                        ],
                        'classList' => [
                            'like-posts__list-icon',
                        ]
                    ])
                    @endicon
                @endelement
            @endslot
                @typography([
                    'element' => 'h2',
                    'variant' => 'h4',
                    'useHeadingsContext' => false,
                ])
                    {!! $post->title !!}
                @endtypography
            @endcollection__item
        @endif
    @endforeach
@endif