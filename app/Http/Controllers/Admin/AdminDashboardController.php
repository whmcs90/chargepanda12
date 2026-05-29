<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\System\UpdateService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class AdminDashboardController extends Controller
{
    protected $orderService;
    protected $updateService;

    public function __construct(OrderService $orderService, UpdateService $updateService)
    {
        $this->orderService = $orderService;
        $this->updateService = $updateService;
    }

    public function index()
    {
        $updateStatus = $this->updateService->getStatus(request()->boolean('update_check'));

        $data['isUpToDate'] = !($updateStatus['update_available'] ?? false);
        $data['updateStatus'] = $updateStatus;
        $data['title'] = 'Dashboard';

        $statuses = [
            'pending' => getConstant('ORDER_STATUS_PENDING'),
            'completed' => getConstant('ORDER_STATUS_COMPLETED'),
            'processing' => getConstant('ORDER_STATUS_PROCESSING'),
            'cancel' => getConstant('ORDER_STATUS_CANCELLED'),
        ];

        $statusCounts = $this->orderService->getOrderCountByStatus(array_values($statuses));

        foreach ($statuses as $key => $status) {
            $data[$key] = $statusCounts[$status] ?? 0;
        }

        // Generate the last 30 days date range
        $data['last_30_days'] = collect(range(0, 29))->map(function ($day) {
            return Carbon::today()->subDays($day)->format('Y-m-d');
        })->reverse()->values()->all();

        // Batch query to get sales data for the last 30 days
        $salesData = Order::whereIn('status', [getConstant('ORDER_STATUS_PROCESSING'), getConstant('ORDER_STATUS_COMPLETED')])
            ->whereBetween('created_at', [Carbon::today()->subDays(29)->startOfDay(), Carbon::today()->endOfDay()])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as sales')
            ->groupBy('date')
            ->get()
            ->keyBy('date')
            ->toArray();

        $sales = [];
        foreach ($data['last_30_days'] as $day) {
            $sales[] = ["y" => $day, "sales" => $salesData[$day]['sales'] ?? 0];
        }

        $data['sales'] = json_encode($sales);

        return view('admin.dashboard', $data);
    }

    private function getDatesFromRange($date_time_from, $date_time_to)
    {
        $start = Carbon::createFromFormat('Y-m-d', substr($date_time_from, 0, 10));
        $end = Carbon::createFromFormat('Y-m-d', substr($date_time_to, 0, 10));
        $dates = [];
        while ($start->lte($end)) {
            $dates[] = $start->copy()->format('Y-m-d');
            $start->addDay();
        }
        return $dates;
    }

    public function notifications(Request $request)
    {
        $data['title'] = 'Notifications';
        if ($request->ajax()) {
            if ($request->has('mark_as_read') && $request->has('notification_id')) {
                $notification = auth()->user()->notifications()->find($request->notification_id);
                if ($notification) {
                    $notification->markAsRead();
                }
            }

            if($request->has('mark_all_as_read')) {
                auth()->user()->unreadNotifications->markAsRead();
            }

            if ($request->has('delete_notifications')) {
                auth()->user()->notifications()->delete();
            }

            $view = (string)View::make('admin.layouts.notifications_popup');

            return response()->json(['success' => true, 'html' => $view]);
        }

        return view('admin.notifications', $data);
    }
}
