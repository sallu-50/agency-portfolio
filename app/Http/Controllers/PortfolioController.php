<?php

namespace App\Http\Controllers;

use App\Models\BeforeAfterSlider;
use App\Models\PortfolioItem;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(Request $request): View
    {
        $activeCategory = $request->query('category', 'all');

        $query = PortfolioItem::where('is_active', true)->orderBy('sort_order')->orderByDesc('id');

        if ($activeCategory !== 'all') {
            $query->where('category', $activeCategory);
        }

        $projects = $query->paginate(12)->withQueryString();

        $allProjects = PortfolioItem::where('is_active', true)->get();

        $categories = [
            'all' => $allProjects->count(),
        ];

        foreach ($allProjects->pluck('category')->filter()->unique() as $cat) {
            $categories[$cat] = $allProjects->where('category', $cat)->count();
        }

        $featuredProjects = $allProjects->where('is_featured', true)->take(3);

        $comparisons = BeforeAfterSlider::where('is_active', true)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return view('portfolio.index', compact('projects', 'categories', 'activeCategory', 'featuredProjects', 'comparisons'));
    }

    public function show(string $slug): View
    {
        $project = PortfolioItem::where('slug', $slug)->where('is_active', true)->firstOrFail();

        $relatedProjects = PortfolioItem::where('id', '!=', $project->id)
            ->where('is_active', true)
            ->where('category', $project->category)
            ->take(3)
            ->get();

        if ($relatedProjects->isEmpty()) {
            $relatedProjects = PortfolioItem::where('id', '!=', $project->id)
                ->where('is_active', true)
                ->take(3)
                ->get();
        }

        return view('portfolio.show', compact('project', 'relatedProjects'));
    }
}
