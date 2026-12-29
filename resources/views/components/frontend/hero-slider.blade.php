@if ($sliders->isNotEmpty())
    @php
        $heroVideos = [
            'H2_HPSidekick_Luxury_DT.mp4',
            'slide_video_02.mp4',
            'slide_video_03.mp4',
        ];
    @endphp

    <section class="jewellery-hero">
        <div class="hero-slider" id="jewelleryHeroSlider">
            @foreach ($sliders as $slide)
                @php($video = $heroVideos[$loop->index % count($heroVideos)])
                <div class="hero-slide {{ $loop->first ? 'active' : '' }}">
                    <div class="hero-image-panel">
                        @if ($slide->image_link)<a href="{{ $slide->image_link }}" aria-label="{{ $slide->title }}">@endif
                        <picture>
                            <source media="(max-width: 767px)" srcset="{{ $slide->mobile_image ? Storage::disk('public')->url($slide->mobile_image) : asset('frontend/images/hero/mobile_view.jpg') }}">
                            <img src="{{ $slide->desktop_image ? Storage::disk('public')->url($slide->desktop_image) : asset('frontend/images/hero/slide_image_02.webp') }}" alt="{{ $slide->title }}" class="hero-main-image">
                        </picture>
                        @if ($slide->image_link)</a>@endif
                        <div class="hero-image-content">
                            <span class="hero-eyebrow">{{ $slide->slider_name }}</span>
                            <h1>{{ $slide->title }}</h1>
                            @if ($slide->subtitle)<p>{{ $slide->subtitle }}</p>@endif
                            @if ($slide->description)<p>{{ $slide->description }}</p>@endif
                            @if ($slide->button_1 && $slide->button_1_link)
                                <a href="{{ $slide->button_1_link }}" class="hero-shop-btn">{{ $slide->button_1 }}<span class="material-symbols-outlined">arrow_forward</span></a>
                            @endif
                        </div>
                    </div>

                    <div class="hero-video-panel">
                        <video class="hero-video" muted loop playsinline preload="auto">
                            <source src="{{ asset('frontend/images/hero/' . $video) }}" type="video/mp4">
                        </video>
                        <div class="video-overlay"></div>
                        <div class="video-caption">
                            <span>{{ sprintf('%02d', $loop->iteration) }} / {{ $slide->slider_name }}</span>
                            <h2>{{ $slide->title }}</h2>
                            @if ($slide->button_2 && $slide->button_2_link)
                                <a href="{{ $slide->button_2_link }}" class="hero-shop-btn">{{ $slide->button_2 }}<span class="material-symbols-outlined">arrow_forward</span></a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="hero-slider-controls">
                <div class="hero-pagination">
                    @foreach ($sliders as $index => $slide)
                        <button class="hero-dot {{ $loop->first ? 'active' : '' }}" data-slide="{{ $index }}" aria-label="Go to slide {{ $loop->iteration }}"><span></span></button>
                    @endforeach
                </div>
                <button class="hero-pause-btn" type="button" aria-label="Pause slideshow"><span class="material-symbols-outlined">pause</span></button>
            </div>
        </div>
    </section>
@endif
