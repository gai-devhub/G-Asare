<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Annual System Review</title>
    <style>
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; line-height: 1.6; color: #1a1d24; background: #f8fafc; margin: 0; padding: 2rem 1rem; }
        .container { max-width: 600px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 2rem; box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06); }
        .badge { display: inline-block; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; color: #15803d; background: #dcfce7; border: 1px solid rgba(34, 197, 94, 0.3); padding: 0.25rem 0.65rem; border-radius: 999px; }
        h1 { font-size: 1.35rem; color: #1a1d24; margin: 0.85rem 0 0.35rem; }
        h2 { font-size: 1rem; color: #1a1d24; margin: 1.5rem 0 0.65rem; border-bottom: 1px solid #e2e8f0; padding-bottom: 0.4rem; }
        p { margin: 0.4rem 0; color: #64748b; font-size: 0.92rem; }
        .cmd-box { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 0.88rem; font-weight: 600; color: #15803d; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 0.75rem 1rem; margin: 0.75rem 0; }
        .project-list { list-style: none; padding: 0; margin: 0.75rem 0 0; }
        .project-item { border: 1px solid #e2e8f0; border-left: 4px solid #22c55e; border-radius: 8px; padding: 0.8rem 1rem; margin-bottom: 0.65rem; background: #ffffff; }
        .project-title { font-weight: 700; font-size: 0.95rem; color: #1a1d24; margin-bottom: 0.2rem; }
        .project-meta { font-size: 0.8rem; color: #64748b; }
        .project-action { font-size: 0.82rem; color: #16a34a; font-weight: 600; margin-top: 0.3rem; }
        .project-links { font-size: 0.78rem; margin-top: 0.25rem; }
        .project-links a { color: #16a34a; text-decoration: none; margin-right: 0.75rem; }
        .footer { font-size: 0.8rem; color: #94a3b8; margin-top: 2rem; border-top: 1px solid #e2e8f0; padding-top: 1rem; }
    </style>
</head>
<body>
    <div class="container">
        <span class="badge">Reminder {{ $reminderNumber }} of 3 &bull; Dec 15–30 Window</span>
        <h1>Annual System Review ({{ $year }})</h1>
        <p>It's time for your yearly <strong>G-ASARE</strong> system maintenance and codebase review.</p>

        <h2>1. Backend Cache &amp; Route Maintenance</h2>
        <p>Run the maintenance command on your server to clear loaded routes, caches, config, compiled views, and expired tokens:</p>
        <div class="cmd-box">php artisan system:maintain</div>
        <p style="font-size: 0.82rem;">Add <code>--warm</code> in production to re-cache config, routes, and views right after clearing.</p>

        <h2>2. Project Code Check &amp; Updates ({{ $projects->count() }})</h2>
        <p>Review, test dependencies, and update the codebase for each project registered in your portfolio:</p>

        @if ($projects->isEmpty())
            <p style="margin-top: 0.75rem; font-style: italic;">No projects are currently stored in the system.</p>
        @else
            <ul class="project-list">
                @foreach ($projects as $project)
                    <li class="project-item">
                        <div class="project-title">{{ $project->title }}</div>
                        <div class="project-meta">
                            {{ $project->category ?: 'General' }} &bull;
                            {{ $project->is_active ? 'Active' : 'Inactive' }}
                        </div>
                        <div class="project-action">Action: Check and update code &amp; dependencies for "{{ $project->title }}"</div>
                        @if ($project->github_url || $project->project_url)
                            <div class="project-links">
                                @if ($project->github_url)
                                    <a href="{{ $project->github_url }}">GitHub Repo</a>
                                @endif
                                @if ($project->project_url)
                                    <a href="{{ $project->project_url }}">Live URL</a>
                                @endif
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif

        <p class="footer">&copy; {{ $year }} G-ASARE. Automated annual review reminder (sent 3 times between Dec 15 and Dec 30).</p>
    </div>
</body>
</html>
