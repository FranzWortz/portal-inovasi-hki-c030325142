<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Innovation;
use App\Models\News;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard with counts grouped by HKI status.
     */
    public function index(): View
    {
        $countsByStatus = Innovation::query()
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $statusStats = [];
        foreach (Innovation::STATUSES as $status) {
            $statusStats[$status] = (int) ($countsByStatus[$status] ?? 0);
        }

        $totalInnovations = array_sum($statusStats);

        $countsByIpType = Innovation::query()
            ->selectRaw('ip_type, COUNT(*) as aggregate')
            ->groupBy('ip_type')
            ->pluck('aggregate', 'ip_type');

        $ipTypeStats = [];
        foreach (Innovation::IP_TYPES as $type) {
            $ipTypeStats[$type] = (int) ($countsByIpType[$type] ?? 0);
        }

        $recentInnovations = Innovation::query()
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        return view('admin.dashboard', [
            'totalInnovations' => $totalInnovations,
            'statusStats' => $statusStats,
            'ipTypeStats' => $ipTypeStats,
            'recentInnovations' => $recentInnovations,
            'contentStats' => [
                'news' => News::query()->count(),
                'announcements' => Announcement::query()->count(),
                'facilities' => Facility::query()->count(),
            ],
        ]);
    }
}
