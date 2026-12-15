<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReservationStatus;
use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Dish;
use App\Models\NewsletterSubscriber;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public const RANGES = [6, 12];

    public function __invoke(Request $request): View
    {
        $range = in_array((int) $request->query('mois'), self::RANGES, true) ? (int) $request->query('mois') : 6;

        return view('admin.dashboard', [
            'stats' => $this->stats(),
            'chart' => $this->monthlyChart($range),
            'range' => $range,
            'statusBreakdown' => $this->statusBreakdown(),
            'latestReservations' => Reservation::latest()->take(6)->get(),
            'latestMessages' => ContactMessage::latest()->take(6)->get(),
            'todayReservations' => Reservation::whereDate('reservation_date', today())
                ->where('status', '!=', ReservationStatus::Rejected->value)
                ->orderBy('reservation_time')
                ->get(),
        ]);
    }

    private function stats(): array
    {
        $thisMonth = now()->startOfMonth();
        $lastMonth = now()->subMonthNoOverflow()->startOfMonth();

        $reservationsThisMonth = Reservation::where('created_at', '>=', $thisMonth)->count();
        $reservationsLastMonth = Reservation::whereBetween('created_at', [$lastMonth, $thisMonth])->count();

        return [
            'reservations' => [
                'value' => Reservation::count(),
                'trend' => $this->trend($reservationsThisMonth, $reservationsLastMonth),
            ],
            'pending' => [
                'value' => Reservation::status(ReservationStatus::Pending)->count(),
                'trend' => Reservation::status(ReservationStatus::Pending)->upcoming()->count().' à venir',
            ],
            'guests' => [
                'value' => (int) Reservation::status(ReservationStatus::Confirmed)->sum('guests'),
                'trend' => '+'.(int) Reservation::status(ReservationStatus::Confirmed)->where('created_at', '>=', $thisMonth)->sum('guests').' ce mois',
            ],
            'dishes' => [
                'value' => Dish::available()->count(),
                'trend' => Dish::featured()->count().' signatures',
            ],
            'messages' => ContactMessage::unread()->count(),
            'subscribers' => NewsletterSubscriber::count(),
        ];
    }

    private function trend(int $current, int $previous): string
    {
        if ($previous === 0) {
            return $current > 0 ? '+100%' : '0%';
        }

        $percent = round((($current - $previous) / $previous) * 100, 1);

        return ($percent >= 0 ? '+' : '').$percent.'%';
    }

    /**
     * @return array{labels: array<int, string>, reservations: array<int, int>, guests: array<int, int>}
     */
    private function monthlyChart(int $months): array
    {
        $start = now()->startOfMonth()->subMonths($months - 1);

        $rows = Reservation::where('created_at', '>=', $start)
            ->get(['created_at', 'guests'])
            ->groupBy(fn (Reservation $r) => $r->created_at->format('Y-m'));

        $chart = ['labels' => [], 'reservations' => [], 'guests' => []];

        for ($i = 0; $i < $months; $i++) {
            $month = (clone $start)->addMonths($i);
            $group = $rows->get($month->format('Y-m'), collect());

            $chart['labels'][] = ucfirst(Carbon::parse($month)->translatedFormat('M'));
            $chart['reservations'][] = $group->count();
            $chart['guests'][] = (int) $group->sum('guests');
        }

        return $chart;
    }

    /**
     * @return array<int, array{status: ReservationStatus, count: int, percent: float}>
     */
    private function statusBreakdown(): array
    {
        $counts = Reservation::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $total = max(1, $counts->sum());

        return collect(ReservationStatus::cases())->map(fn (ReservationStatus $status) => [
            'status' => $status,
            'count' => (int) ($counts[$status->value] ?? 0),
            'percent' => round(((int) ($counts[$status->value] ?? 0) / $total) * 100, 1),
        ])->all();
    }
}
