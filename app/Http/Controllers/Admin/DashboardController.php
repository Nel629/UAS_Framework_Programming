<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Favorite;
use App\Models\RecommendedAnime;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalUsers'       => User::count(),
            'totalAdmins'      => User::role('admin')->count(),
            'totalRecommended' => RecommendedAnime::count(),
            'activeRecommended'=> RecommendedAnime::active()->count(),
            'totalCategories'  => Category::count(),
            'totalFavorites'   => Favorite::count(),
            'latestUsers'      => User::with('roles')->latest()->take(5)->get(),
            'latestPicks'      => RecommendedAnime::with('category')->latest()->take(5)->get(),
        ]);
    }
}
