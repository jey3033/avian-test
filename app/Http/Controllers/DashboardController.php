<?php

namespace App\Http\Controllers;

use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Machine;
use App\Models\Work_Order;
use App\Models\Production_Result;
use App\Models\Downtime;

class DashboardController extends Controller
{
    // Soal 1
    public function index()
    {
        $planStart = Carbon::parse(Work_Order::max('plan_start'))->toDateString();
        $actualStart = Carbon::parse(Production_Result::max('actual_start'))->toDateString();
        $trend = collect();

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::parse(Production_Result::max('actual_start'))->subDays($i);
            $production = Production_Result::whereDate('actual_start', $date)->selectRaw("
                    SUM(good_qty) as good_qty,
                    SUM(reject_qty) as reject_qty,
                    ROUND(AVG(achievement),2) as achievement
                ")->first();
            $trend->push([
                'production_date' => $date->format('Y-m-d'),
                'good_qty' => $production->good_qty ?? 0,
                'reject_qty' => $production->reject_qty ?? 0,
                'achievement' => $production->achievement ?? 0,
            ]);
        }

        return response()->json([
            'summary' => [
                'total_machines' => Machine::count(),
                'running_orders' => Work_Order::where('status', 'running')->count(),
                'finished_orders' => Work_Order::where('status', 'finished')->count(),
                'today_target' => Work_Order::whereDate('plan_start', $planStart)->sum('target_qty'),
                'today_good' => Production_Result::whereDate('actual_start', $actualStart)->sum('good_qty'),
                'today_reject' => Production_Result::whereDate('actual_start', $actualStart)->sum('reject_qty'),
                'achievement' => round(Production_Result::whereDate('actual_start', $actualStart)->avg('achievement'), 2),
            ],
            'trend_7_days' => $trend,
            'status_breakdown' => [
                'RUNNING' => Work_Order::where('status', 'running')->count(),
                'FINISHED' => Work_Order::where('status', 'finished')->count(),
                'OPEN' => Work_Order::where('status', 'open')->count(),
                'CANCELLED' => Work_Order::where('status', 'cancelled')->count()
                ]
            ,
            'top_machines' => Production_Result::join('work_order', 'production_result.wo_number', '=', 'work_order.wo_number')->join('machine', 'machine.machine_code', '=', 'work_order.machine_code')->selectRaw("
                    machine.machine_code,
                    machine.machine_name,
                    SUM(good_qty) as good_qty,
                    ROUND(AVG(achievement), 2) as achievement
                ")->groupBy(['machine.machine_code', 'machine.machine_name'])->orderBy('achievement', 'DESC')->limit(10)->get()
        ]);
    }
    
    public function getMachineData(Machine $id){
        return response()->json([
            'machine_name' => $id->machine_name,
            'total_order' => $id->workOrders()->count(),
            'good_qty' => $id->workOrders()->join('production_result', 'work_order.wo_number', '=', 'production_result.wo_number')->sum('good_qty'),
            'reject_qty' => $id->workOrders()->join('production_result', 'work_order.wo_number', '=', 'production_result.wo_number')->sum('reject_qty'),
            'downtime_minutes' => $id->workOrders()->join('downtime', 'work_order.wo_number', '=', 'downtime.wo_number')->sum('downtime.duration_minutes'),
            'achievement' => round($id->workOrders()->join('production_result', 'work_order.wo_number', '=', 'production_result.wo_number')->avg('achievement'), 2),
        ]);
    }

    public function getProductionOrders(Request $request)
    {
        $order = $request->order ?? 'wo_number';
        $sort = $request->sort ?? 'asc';
        $where = $request->filter ?? null;
        $query = Work_Order::query();
        if ($where) {
            $query->where(function ($q) use ($where) {
                $q->where('wo_number', 'like', "%$where%")
                    ->orWhere('status', 'like', "%$where%")
                    ->orWhereHas('product', function ($q) use ($where) {
                        $q->where('product_name', 'like', "%$where%");
                    })
                    ->orWhereHas('machine', function ($q) use ($where) {
                        $q->where('machine_name', 'like', "%$where%");
                    });
            });
        }
        $PO = $query->join('product', 'work_order.product_code', '=', 'product.product_code')->join('machine', 'work_order.machine_code', '=', 'machine.machine_code')->orderBy($order, $sort)->paginate($request->per_page ?? 10);
        return response()->json([
            'data' => $PO->map(function ($order) {
                return [
                    'work_order' => $order->wo_number,
                    'product_name' => $order->product->product_name,
                    'machine_name' => $order->machine->machine_name,
                    'status' => $order->status,
                    'plan_start' => $order->plan_start,
                    'plan_finish' => $order->plan_finish,
                ];
            }),
            'sort_order' => $order,
            'sort_direction' => $sort,
            'pagination' => [
                'total' => $PO->total(),
                'per_page' => $PO->perPage(),
                'current_page' => $PO->currentPage(),
                'last_page' => $PO->lastPage(),
            ]
        ]);
    }

    public function endProductionOrder(Request $request)
    {
        $request->validate([
            'wo_number' => [
                'required',
                Rule::exists('work_order', 'wo_number')
                    ->where('status', 'running'),
            ],
            'good_qty' => 'required|integer|min:0',
            'reject_qty' => 'required|integer|min:0',
            'actual_start' => 'required|date|before_or_equal:today',
            'actual_finish' => 'required|date|after_or_equal:actual_start|before_or_equal:today',
        ]);

        $workOrder = Work_Order::findOrFail($request->wo_number);

        $workOrder->update([
            'status' => 'finished',
        ]);

        Production_Result::create([
            'wo_number' => $request->wo_number,
            'good_qty' => $request->good_qty,
            'reject_qty' => $request->reject_qty,
            'actual_start' => $request->actual_start,
            'actual_finish' => $request->actual_finish,
            'achievement' => ($request->good_qty / ($workOrder->targetQty?:1)) * 100,
        ]);

        return response()->json([
            'message' => 'Production order ended successfully.'
        ]);
    }
}
