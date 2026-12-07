<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ActivityLog;
use App\Services\GitHubService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::ordered()->paginate(10);
        return view('admin.pages.projects', compact('projects'));
    }

    public function publicIndex(GitHubService $githubService)
    {
        $projects = Project::where('is_active', true)->ordered()->limit(60)->get();
        $featuredProject = Project::where('is_active', true)->where('is_featured', true)->first();
        if (!$featuredProject && $projects->count() > 0) {
            $featuredProject = $projects->first();
        }
        
        $githubStats = $githubService->getStats();
        
        return view('project', compact('projects', 'featuredProject', 'githubStats'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:projects,slug',
            'description' => 'nullable|string',
            'details' => 'nullable|string',
            'image_url' => 'nullable|image|max:10240',
            'category' => 'required|string|max:100',
            'tags' => 'nullable|string',
            'project_url' => 'nullable|url|max:500',
            'github_url' => 'nullable|url|max:500',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
        ]);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['title']);
        $data['tags'] = !empty($data['tags']) ? array_values(array_filter(array_map('trim', explode(',', $data['tags'])))) : null;
        $data['is_featured'] = $request->has('is_featured');

        if ($request->hasFile('image_url')) {
            $data['image_url'] = \App\Support\MediaStorage::storeAndGetUrl($request->file('image_url'), 'projects');
        }

        $project = Project::create($data);

        ActivityLog::recordFromRequest(
            'Admin',
            'Added new project',
            $project->title
        );
        return back()->with('success', 'Project added.');
    }

    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:projects,slug,' . $project->id,
            'description' => 'nullable|string',
            'details' => 'nullable|string',
            'image_url' => 'nullable|image|max:10240',
            'category' => 'required|string|max:100',
            'tags' => 'nullable|string',
            'project_url' => 'nullable|url|max:500',
            'github_url' => 'nullable|url|max:500',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
        ]);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['title'], $project->id);
        $data['tags'] = !empty($data['tags']) ? array_values(array_filter(array_map('trim', explode(',', $data['tags'])))) : null;
        $data['is_featured'] = $request->has('is_featured');

        if ($request->hasFile('image_url')) {
            \App\Support\MediaStorage::delete($project->image_url);
            $data['image_url'] = \App\Support\MediaStorage::storeAndGetUrl($request->file('image_url'), 'projects');
        } else {
            unset($data['image_url']); // Don't overwrite existing image if no new file is uploaded
        }

        $project->update($data);

        ActivityLog::recordFromRequest(
            'Admin',
            'Updated project',
            $project->title
        );
        return back()->with('success', 'Project updated.');
    }

    public function destroy(Project $project)
    {
        $title = $project->title;
        \App\Support\MediaStorage::delete($project->image_url);
        $project->delete();
        ActivityLog::recordFromRequest(
            'Admin',
            'Deleted project',
            $title
        );
        return back()->with('success', 'Project deleted.');
    }

    private function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'project';
        $slug = $base;
        $counter = 2;

        while (Project::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
