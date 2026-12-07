<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gallery | Portfolio</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Raleway:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
    @include('component.favicon')
</head>
<body>
    @include('component.nav')

    <section id="hero" class="welcome-hero hero-image-bg page-hero-single hero-bg-gallery">
        <div class="container welcome-hero-inner">
            <div class="hero-content-left hero-content-centered">
                <h1>Visual <span class="hero-title-accent">Gallery</span></h1>
                <p>Project screenshots, event photos, and visual highlights. A glimpse into my work and experiences.</p>
                <div class="hero-stats-inline">
                    <div class="hero-stat-item"><span class="hero-stat-num">{{ $folders->count() }}</span><span class="hero-stat-label">Folders</span></div>
                    <div class="hero-stat-item"><span class="hero-stat-num">{{ $folders->pluck('category')->filter()->unique()->count() }}</span><span class="hero-stat-label">Categories</span></div>
                </div>
            </div>
        </div>
    </section>

    <section class="edu-section welcome-solutions">
        <div class="container">
            @if($folders->isNotEmpty())
                <div class="gallery-grid">
                    @foreach($folders as $folder)
                    <div class="gallery-item" style="cursor: pointer;" onclick="window.location.href='{{ route('gallery.folder', $folder) }}'">
                        @if($folder->cover_image_url)
                            <img src="{{ asset($folder->cover_image_url) }}" alt="{{ $folder->name }}">
                        @else
                            <div style="background: var(--bg-surface); height: 100%; min-height: 250px; display: flex; align-items: center; justify-content: center; flex-direction: column;">
                                <i class="fas fa-folder" style="font-size: 5rem; color: var(--color-primary); margin-bottom: 15px;"></i>
                                <span style="color: var(--text);">{{ $folder->items()->count() }} images</span>
                            </div>
                        @endif
                        @if($folder->category)
                            <span class="gallery-category-badge">{{ $folder->category }}</span>
                        @endif
                        <div class="gallery-item-overlay">
                            <div>
                                <h3 class="gallery-item-title">{{ $folder->name }}</h3>
                                <span class="gallery-item-cat"><i class="fas fa-images"></i> View Folder</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon"><i class="fas fa-images"></i></div>
                    <h3>No gallery items found</h3>
                    <p>Check back later for updates!</p>
                </div>
            @endif
        </div>
    </section>

    @include('component.footer')
    <a href="#hero" class="back-to-top" id="backToTop"><i class="fas fa-chevron-up"></i></a>
    <script src="{{ asset('js/style.js') }}"></script>
</body>
</html>
