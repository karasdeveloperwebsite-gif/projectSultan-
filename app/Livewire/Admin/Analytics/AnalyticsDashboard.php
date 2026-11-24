<?php

namespace App\Livewire\Admin\Analytics;

use App\Models\Category;
use App\Models\Collection;
use App\Models\ContactMessage;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Analytics & Performance')]
class AnalyticsDashboard extends Component
{
    public string $period = '30d'; // 7d, 30d, 90d, year, all

    public function setPeriod(string $period): void
    {
        if (in_array($period, ['7d', '30d', '90d', 'year', 'all'])) {
            $this->period = $period;
        }
    }

    public function render()
    {
        $startDate = match ($this->period) {
            '7d' => now()->subDays(6)->startOfDay(),
            '30d' => now()->subDays(29)->startOfDay(),
            '90d' => now()->subDays(89)->startOfDay(),
            'year' => now()->startOfYear(),
            default => null,
        };

        // 1. Overall Catalog Metrics
        $totalProducts = Product::count();
        $publishedProducts = Product::where('status', 'published')->count();
        $draftProducts = Product::where('status', 'draft')->count();
        $archivedProducts = Product::where('status', 'archived')->count();
        $featuredProducts = Product::where('is_featured', true)->count();
        $productsWithImages = Product::whereHas('media')->count();
        $productsWithoutImages = max(0, $totalProducts - $productsWithImages);

        $totalCategories = Category::count();
        $activeCategories = Category::where('is_active', true)->count();
        $categoriesBreakdown = Category::withCount('products')
            ->orderByDesc('products_count')
            ->take(8)
            ->get();

        $totalCollections = Collection::count();
        $publishedCollections = Collection::where('status', 'published')->count();
        $featuredCollections = Collection::where('is_featured', true)->count();
        $totalCollectionAssignments = DB::table('collection_product')->count();

        // 2. Inquiries & Customer Metrics (Filtered by period)
        $inquiriesQuery = ContactMessage::query();
        if ($startDate) {
            $inquiriesQuery->where('created_at', '>=', $startDate);
        }

        $periodInquiriesTotal = (clone $inquiriesQuery)->count();
        $statusCounts = (clone $inquiriesQuery)
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $statusNew = $statusCounts['new'] ?? 0;
        $statusRead = $statusCounts['read'] ?? 0;
        $statusReplied = $statusCounts['replied'] ?? 0;
        $statusArchived = $statusCounts['archived'] ?? 0;

        // Unique Customers calculation: distinct non-empty email addresses in inquiry dataset
        $uniqueCustomersCount = (clone $inquiriesQuery)
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->distinct('email')
            ->count('email');

        // Timeline Generation for Chart
        $chartPoints = $this->buildTimelinePoints($startDate);

        return view('livewire.admin.analytics.analytics-dashboard', [
            'heading' => __('admin.analytics'),
            // Catalog
            'totalProducts' => $totalProducts,
            'publishedProducts' => $publishedProducts,
            'draftProducts' => $draftProducts,
            'archivedProducts' => $archivedProducts,
            'featuredProducts' => $featuredProducts,
            'productsWithImages' => $productsWithImages,
            'productsWithoutImages' => $productsWithoutImages,
            // Categories & Collections
            'totalCategories' => $totalCategories,
            'activeCategories' => $activeCategories,
            'categoriesBreakdown' => $categoriesBreakdown,
            'totalCollections' => $totalCollections,
            'publishedCollections' => $publishedCollections,
            'featuredCollections' => $featuredCollections,
            'totalCollectionAssignments' => $totalCollectionAssignments,
            // Inquiries & Customers
            'periodInquiriesTotal' => $periodInquiriesTotal,
            'uniqueCustomersCount' => $uniqueCustomersCount,
            'statusNew' => $statusNew,
            'statusRead' => $statusRead,
            'statusReplied' => $statusReplied,
            'statusArchived' => $statusArchived,
            'chartPoints' => $chartPoints,
        ]);
    }

    /**
     * Generate normalized timeline points for chart rendering.
     *
     * @return array<int, array{label: string, count: int, date: string}>
     */
    protected function buildTimelinePoints(?Carbon $startDate): array
    {
        $daysCount = match ($this->period) {
            '7d' => 7,
            '30d' => 30,
            '90d' => 12, // Grouped by week
            'year' => 12, // Grouped by month
            default => 6, // Last 6 months for 'all'
        };

        if ($this->period === '7d' || $this->period === '30d') {
            $days = $this->period === '7d' ? 7 : 30;
            $start = now()->subDays($days - 1)->startOfDay();

            $rawCounts = ContactMessage::query()
                ->where('created_at', '>=', $start)
                ->selectRaw('DATE(created_at) as date_val, count(*) as count')
                ->groupBy('date_val')
                ->pluck('count', 'date_val')
                ->toArray();

            $points = [];
            for ($i = 0; $i < $days; $i++) {
                $cur = (clone $start)->addDays($i);
                $key = $cur->format('Y-m-d');
                $points[] = [
                    'label' => $cur->format('M d'),
                    'count' => (int) ($rawCounts[$key] ?? 0),
                    'date' => $key,
                ];
            }
            return $points;
        }

        if ($this->period === 'year') {
            $yearStart = now()->startOfYear();
            $rawCounts = ContactMessage::query()
                ->where('created_at', '>=', $yearStart)
                ->selectRaw('MONTH(created_at) as m, count(*) as count')
                ->groupBy('m')
                ->pluck('count', 'm')
                ->toArray();

            $points = [];
            for ($m = 1; $m <= 12; $m++) {
                $dateObj = Carbon::create(now()->year, $m, 1);
                $points[] = [
                    'label' => $dateObj->format('M'),
                    'count' => (int) ($rawCounts[$m] ?? 0),
                    'date' => $dateObj->format('Y-m'),
                ];
            }
            return $points;
        }

        // '90d' or 'all'
        $months = 6;
        $start = now()->subMonths($months - 1)->startOfMonth();

        $rawCounts = ContactMessage::query()
            ->where('created_at', '>=', $start)
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym, count(*) as count")
            ->groupBy('ym')
            ->pluck('count', 'ym')
            ->toArray();

        $points = [];
        for ($i = 0; $i < $months; $i++) {
            $cur = (clone $start)->addMonths($i);
            $key = $cur->format('Y-m');
            $points[] = [
                'label' => $cur->format('M Y'),
                'count' => (int) ($rawCounts[$key] ?? 0),
                'date' => $key,
            ];
        }

        return $points;
    }
}
