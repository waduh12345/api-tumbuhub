<?php

namespace App\Http\Controllers\Api\V1\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Program\Program;
use App\Models\Program\ProgramRegistration;
use App\Models\Program\ProgramShare;
use App\Models\Program\ProgramView;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function totalOwners()
    {
        return $this->responseWithSuccess(Cache::flexible(
            'dashboard:total:owners',
            [
                60,
                120,
            ],
            fn () => User::whereHas('roles', fn ($query) => $query->where('name', 'owner'))->count(),
        ));
    }

    public function totalPrograms()
    {
        return $this->responseWithSuccess(Cache::flexible(
            'dashboard:total:programs',
            [
                60,
                120,
            ],
            fn () => Program::count(),
        ));
    }

    public function totalProgramRegister()
    {
        return $this->responseWithSuccess(Cache::flexible(
            'dashboard:total:program:register',
            [
                60,
                120,
            ],
            fn () => ProgramRegistration::count(),
        ));
    }

    public function totalProgramViews(Request $request)
    {
        $request->validate([
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
        ]);

        return $this->responseWithSuccess(Cache::flexible(
            "dashboard:total-program-views:{$request->from}:{$request->to}",
            [
                60,
                120,
            ],
            fn () => ProgramView::when($request->from, function ($query) use ($request) {
                $query->whereDate('created_at', '>=', $request->from);
            })
            ->when($request->to, function ($query) use ($request) {
                $query->whereDate('created_at', '<=', $request->to);
            })
            ->sum('views'),
        ));
    }

    public function top5Program(Request $request)
    {
        $request->validate([
            'period' => 'required|in:minute,hour,1hours,2hours,3hours,4hours,5hours,6hours,7hours,8hours,9hours,10hours,11hours,12hours,day,week,month,year,quarter,decade,century',
            'top' => 'required|integer|min:1|max:20',
        ]);

        $year = $request->year ?? now()->year;

        return $this->responseWithSuccess(Cache::flexible(
            "dashboard:top-5-program:{$request->period}:{$request->top}",
            [
                60,
                120,
            ],
            fn () => collect(
                visits(Program::class)
                ->period($request->period)
                ->top($request->top)
            )
                ->map(function (Program $model) use ($year) {
                    $model->visits_count = $model->views()->sum('views');

                    // Performace
                    $monthlyData = [];

                    for ($month = 1; $month <= 12; $month++) {
                        $totalRegistration = ProgramRegistration::where('program_id', $model->id)
                            ->whereYear('created_at', $year)
                            ->whereMonth('created_at', $month)
                            ->count();
                        $totalShares = ProgramShare::where('program_id', $model->id)
                            ->whereYear('created_at', $year)
                            ->whereMonth('created_at', $month)
                            ->count();
                        $totalViews = ProgramView::where('program_id', $model->id)
                            ->whereYear('created_at', $year)
                            ->whereMonth('created_at', $month)
                            ->sum('views');

                        $monthlyData[] = [
                            'month' => $month,
                            'registrations' => $totalRegistration,
                            'shares' => $totalShares,
                            'views' => $totalViews,
                        ];
                    }

                    $model->performance = $monthlyData;

                    return $model;
                }),
        ));
    }

    public function topSales(Request $request)
    {
        $request->validate([
            'top' => 'required|integer|min:1|max:20',
        ]);

        return $this->responseWithSuccess(Cache::flexible(
            "dashboard:top-sales:{$request->top}",
            [
                60,
                120,
            ],
            function () use ($request) {
                $sales = User::whereHas('roles', fn ($query) => $query->where('name', 'sales'))
                    ->withCount('programRegistrations', 'programShares')
                    ->orderBy('program_registrations_count', 'desc')
                    ->limit($request->top)
                    ->get();

                return $sales;
            },
        ));
    }

    public function monthlyUserGrowth(Request $request)
    {
        $request->validate([
            'year' => 'required|integer|min:2000|max:2100',
        ]);

        return $this->responseWithSuccess(Cache::flexible(
            "dashboard:monthly-user-growth:{$request->year}",
            [
                60,
                120,
            ],
            function () use ($request) {
                $data = [];
                for ($month = 1; $month <= 12; $month++) {
                    $totalOwners = User::whereHas('roles', fn ($query) => $query->where('name', 'owner'))
                        ->whereYear('created_at', $request->year)
                        ->whereMonth('created_at', $month)
                        ->count();
                    $totalSales = User::whereHas('roles', fn ($query) => $query->where('name', 'sales'))
                        ->whereYear('created_at', $request->year)
                        ->whereMonth('created_at', $month)
                        ->count();
                    $totalUsers = User::whereHas('roles', fn ($query) => $query->where('name', 'user'))
                        ->whereYear('created_at', $request->year)
                        ->whereMonth('created_at', $month)
                        ->count();

                    $data[] = [
                        'month' => $month,
                        'total_owners' => $totalOwners,
                        'total_sales' => $totalSales,
                        'total_users' => $totalUsers,
                    ];
                }

                return $data;
            },
        ));
    }
}
