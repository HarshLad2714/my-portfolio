<?php

namespace App\Http\Controllers;

use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\SiteProfile;
use App\Models\Skill;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function home(): View
    {
        return view('portfolio.home', $this->shared());
    }

    public function about(): View
    {
        return view('portfolio.about', array_merge($this->shared(), [
            'projectCount' => Project::query()->count(),
            'experienceCount' => Experience::query()->count(),
            'skillCount' => Skill::query()->count(),
        ]));
    }

    public function projects(): View
    {
        $projects = Project::query()
            ->orderBy('category')
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get()
            ->groupBy('category');

        return view('portfolio.projects', array_merge($this->shared(), [
            'groupedProjects' => $projects,
        ]));
    }

    public function experience(): View
    {
        $experiences = Experience::query()
            ->orderByDesc('sort_order')
            ->orderByDesc('start_date')
            ->get();

        return view('portfolio.experience', array_merge($this->shared(), [
            'experiences' => $experiences,
        ]));
    }

    public function education(): View
    {
        $educations = Education::query()
            ->orderByDesc('sort_order')
            ->orderByDesc('end_date')
            ->get();

        return view('portfolio.education', array_merge($this->shared(), [
            'educations' => $educations,
        ]));
    }

    public function contact(): View
    {
        return view('portfolio.contact', $this->shared());
    }

    /**
     * @return array<string, mixed>
     */
    private function shared(): array
    {
        $profile = SiteProfile::query()->firstOrFail();
        $skills = Skill::query()->orderBy('category')->orderBy('sort_order')->orderBy('name')->get()->groupBy('category');

        return [
            'profile' => $profile,
            'skillGroups' => $skills,
        ];
    }
}
