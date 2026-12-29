<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Innovation;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicPortalController extends Controller
{
    /**
     * Display the public landing page with latest innovation highlights and real statistics.
     */
    public function home(): View
    {
        $latestInnovations = Innovation::query()
            ->orderByDesc('submission_date')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $totalInnovations = Innovation::query()->count();
        $grantedPatents = Innovation::query()
            ->where('ip_type', 'Paten')
            ->where('status', 'Granted')
            ->count();
        $registeredCopyrights = Innovation::query()
            ->where('ip_type', 'Hak Cipta')
            ->whereIn('status', ['Terdaftar', 'Granted'])
            ->count();

        $latestNews = News::query()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(2)
            ->get();

        $latestAnnouncements = Announcement::query()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $facilities = Facility::query()
            ->orderBy('id')
            ->get();

        return view('public.home', [
            'latestInnovations' => $latestInnovations,
            'latestNews' => $latestNews,
            'latestAnnouncements' => $latestAnnouncements,
            'facilities' => $facilities,
            'stats' => [
                'total' => $totalInnovations,
                'granted_patents' => $grantedPatents,
                'registered_copyrights' => $registeredCopyrights,
            ],
        ]);
    }

    /**
     * Display the searchable and filterable innovation catalog.
     */
    public function catalog(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $ipType = (string) $request->query('ip_type', 'Semua');
        $status = (string) $request->query('status', 'Semua');

        $totalAll = Innovation::query()->count();

        $innovations = Innovation::query()
            ->search($search)
            ->ofIpType($ipType)
            ->ofStatus($status)
            ->orderByDesc('submission_date')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        return view('public.catalog', [
            'innovations' => $innovations,
            'totalAll' => $totalAll,
            'ipTypes' => Innovation::IP_TYPES,
            'statuses' => Innovation::STATUSES,
            'filters' => [
                'q' => $search,
                'ip_type' => in_array($ipType, Innovation::IP_TYPES, true) ? $ipType : 'Semua',
                'status' => in_array($status, Innovation::STATUSES, true) ? $status : 'Semua',
            ],
        ]);
    }

    /**
     * Display the detail page of a single innovation identified by slug.
     */
    public function detail(string $slug): View
    {
        $innovation = Innovation::query()
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedInnovations = Innovation::query()
            ->where('id', '!=', $innovation->id)
            ->where('ip_type', $innovation->ip_type)
            ->orderByDesc('submission_date')
            ->limit(3)
            ->get();

        return view('public.detail', [
            'innovation' => $innovation,
            'relatedInnovations' => $relatedInnovations,
        ]);
    }
}
