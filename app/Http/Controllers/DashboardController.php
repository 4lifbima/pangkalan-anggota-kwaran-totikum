<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Unit;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMembers = Member::count();
        $activeMembers = Member::where('status', 'active')->count();
        $inactiveMembers = Member::where('status', '!=', 'active')->count();
        
        // Calculate growth percentage (members joined this month vs last month)
        $thisMonth = Member::whereMonth('joined_date', now()->month)
            ->whereYear('joined_date', now()->year)
            ->count();
        $lastMonth = Member::whereMonth('joined_date', now()->subMonth()->month)
            ->whereYear('joined_date', now()->subMonth()->year)
            ->count();
        
        $growthPercent = $lastMonth > 0 
            ? round((($thisMonth - $lastMonth) / $lastMonth) * 100) 
            : ($thisMonth > 0 ? 100 : 0);

        // Chart data - members per unit
        $units = Unit::withCount('members')->get();
        $chartLabels = $units->pluck('name')->toArray();
        $chartData = $units->pluck('members_count')->toArray();

        // Recent activities (last 5 members added or updated)
        $recentMembers = Member::with('unit')
            ->latest()
            ->take(5)
            ->get();

        $recentActivities = $recentMembers->map(function ($member) {
            $isNew = $member->created_at->diffInHours(now()) < 24;
            return [
                'title' => $member->full_name . ' (' . ($member->unit->name ?? '-') . ')',
                'description' => $isNew 
                    ? 'Ditambahkan ke ' . ($member->unit->name ?? 'unit') 
                    : 'Data diperbarui',
                'icon' => $isNew ? 'user-plus' : 'pencil-simple',
                'color' => $isNew ? 'blue' : 'purple',
                'time' => $member->created_at->diffForHumans(null, true, true),
            ];
        })->toArray();

        return view('dashboard', compact(
            'totalMembers',
            'activeMembers',
            'inactiveMembers',
            'growthPercent',
            'chartLabels',
            'chartData',
            'recentActivities'
        ));
    }

    public function stats()
    {
        // Gender distribution
        $maleCount = Member::where('gender', 'L')->count();
        $femaleCount = Member::where('gender', 'P')->count();

        // Unit distribution
        $units = Unit::withCount('members')->get();
        $totalMembers = Member::count();
        
        $unitStats = $units->map(function ($unit) use ($totalMembers) {
            return [
                'name' => $unit->name,
                'count' => $unit->members_count,
                'percentage' => $totalMembers > 0 
                    ? round(($unit->members_count / $totalMembers) * 100) 
                    : 0,
            ];
        })->toArray();

        // Status distribution
        $statusStats = Member::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Monthly growth data for current year
        $growthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $growthData = [];
        
        for ($month = 1; $month <= 12; $month++) {
            $growthData[] = Member::whereMonth('joined_date', $month)
                ->whereYear('joined_date', now()->year)
                ->count();
        }

        return view('stats.index', compact(
            'maleCount',
            'femaleCount',
            'unitStats',
            'statusStats',
            'growthLabels',
            'growthData'
        ));
    }
}
