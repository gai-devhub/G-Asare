<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post['title'] }} | Portfolio Blog</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($post['excerpt'] ?? $post['content'] ?? ''), 160) }}">
    <meta property="og:title" content="{{ $post['title'] }}">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($post['excerpt'] ?? $post['content'] ?? ''), 200) }}">
    <meta property="og:image" content="{{ $post['image'] }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
    @include('component.favicon')
</head>
<body class="blog-post-page">
    <div class="reading-progress" id="readingProgress"></div>

    <main class="blog-post-content">
        <div class="container">
            @php
                $wordCount = str_word_count(strip_tags($post['content'] ?? ''));
                $readTime = max(1, (int) ceil($wordCount / 200));
            @endphp

            <article class="post-detail">
                <div class="post-topbar">
                    <a href="{{ route('blog') }}" class="post-back">
                        <i class="fas fa-arrow-left"></i> Back to Writing
                    </a>
                    <div class="post-topbar-actions">
                        <span class="post-read-time">
                            <i class="far fa-clock"></i> {{ $readTime }} min read
                        </span>
                        <button type="button" class="post-copy-link" id="copyPostLink" title="Copy article link">
                            <i class="fas fa-link"></i> <span>Copy link</span>
                        </button>
                    </div>
                </div>

                <div class="post-detail-hero">
                    @if(!empty($post['category']))
                        <span class="category-tag">{{ $post['category'] }}</span>
                    @endif
                    <h1>{{ $post['title'] }}</h1>
                    <div class="article-meta">
                        <span class="article-author">{{ $post['author'] }}</span>
                        <span class="meta-dot">&middot;</span>
                        <time>{{ $post['date'] }}</time>
                    </div>
                </div>

                <div class="post-detail-body">
                    {!! $post['content'] !!}
                    @if(!empty($post['signature']))
                        <p class="post-signature">{{ $post['signature'] }}</p>
                    @endif
                </div>

                <div class="post-detail-footer">
                    <a href="{{ route('blog') }}" class="post-back">
                        <i class="fas fa-arrow-left"></i> Back to all articles
                    </a>
                </div>
            </article>
        </div>
    </main>

    <a href="#" class="back-to-top" id="backToTop">
        <i class="fas fa-chevron-up"></i>
    </a>

    <script src="{{ asset('js/style.js') }}"></script>
    <script>
        (function () {
            const bar = document.getElementById('readingProgress');
            if (bar) {
                window.addEventListener('scroll', () => {
                    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
                    const progress = docHeight > 0 ? Math.min(100, (window.scrollY / docHeight) * 100) : 0;
                    bar.style.width = progress + '%';
                }, { passive: true });
            }

            const copyBtn = document.getElementById('copyPostLink');
            if (copyBtn && navigator.clipboard) {
                copyBtn.addEventListener('click', async () => {
                    try {
                        await navigator.clipboard.writeText(window.location.href);
                        const label = copyBtn.querySelector('span');
                        if (label) {
                            label.textContent = 'Copied!';
                            setTimeout(() => { label.textContent = 'Copy link'; }, 2000);
                        }
                    } catch (_) {}
                });
            }
        })();
    </script>
</body>
</html>
