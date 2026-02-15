<?php

namespace App\Http\Controllers\Api\V1\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Program\Program;
use App\Models\Program\ProgramRegistration;
use App\Models\Program\ProgramShare;
use App\Models\Program\ProgramView;
use App\Models\User;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    use WithGetFilterDataApi;

    /**
     * Total Owners - Only for Super Admin
     */
    public function totalOwners()
    {
        // Only super admin can see total owners
        if (! auth()->user()->isSuperAdmin()) {
            return $this->responseWithError('Unauthorized', 403);
        }

        return $this->responseWithSuccess(Cache::flexible(
            'dashboard:total:owners',
            [60, 120],
            fn () => User::whereHas('roles', fn ($query) => $query->where('name', 'owner'))->count(),
        ));
    }

    /**
     * Total Programs - Filter by owner for non-super admin
     */
    public function totalPrograms()
    {
        $userId = auth()->id();
        $isSuperAdmin = auth()->user()->isSuperAdmin();

        return $this->responseWithSuccess(Cache::flexible(
            "dashboard:total:programs:{$userId}",
            [60, 120],
            fn () => Program::when(! $isSuperAdmin, fn ($query) => $query->where('owner_id', $userId))->count(),
        ));
    }

    /**
     * Total Program Registrations - Filter by owner's programs for non-super admin
     */
    public function totalProgramRegister()
    {
        $userId = auth()->id();
        $isSuperAdmin = auth()->user()->isSuperAdmin();

        return $this->responseWithSuccess(Cache::flexible(
            "dashboard:total:program:register:{$userId}",
            [60, 120],
            fn () => ProgramRegistration::when(! $isSuperAdmin, function ($query) use ($userId) {
                $query->whereHas('program', fn ($q) => $q->where('owner_id', $userId));
            })->count(),
        ));
    }

    /**
     * Total Program Views - Filter by owner's programs for non-super admin
     */
    public function totalProgramViews(Request $request)
    {
        $request->validate([
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
        ]);

        $userId = auth()->id();
        $isSuperAdmin = auth()->user()->isSuperAdmin();

        return $this->responseWithSuccess(Cache::flexible(
            "dashboard:total-program-views:{$userId}:{$request->from}:{$request->to}",
            [60, 120],
            fn () => ProgramView::when(! $isSuperAdmin, function ($query) use ($userId) {
                $query->whereHas('program', fn ($q) => $q->where('owner_id', $userId));
            })
                ->when($request->from, fn ($query) => $query->whereDate('created_at', '>=', $request->from))
                ->when($request->to, fn ($query) => $query->whereDate('created_at', '<=', $request->to))
                ->sum('views'),
        ));
    }

    /**
     * Total Program Shares - Filter by owner's programs for non-super admin
     */
    public function totalProgramShares(Request $request)
    {
        $request->validate([
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
        ]);

        $userId = auth()->id();
        $isSuperAdmin = auth()->user()->isSuperAdmin();

        return $this->responseWithSuccess(Cache::flexible(
            "dashboard:total-program-shares:{$userId}:{$request->from}:{$request->to}",
            [60, 120],
            fn () => ProgramShare::when(! $isSuperAdmin, function ($query) use ($userId) {
                $query->whereHas('program', fn ($q) => $q->where('owner_id', $userId));
            })
                ->when($request->from, fn ($query) => $query->whereDate('created_at', '>=', $request->from))
                ->when($request->to, fn ($query) => $query->whereDate('created_at', '<=', $request->to))
                ->count(),
        ));
    }

    /**
     * Total Sales - Filter by owner's programs for non-super admin
     * For owner: count unique sales that have registrations in their programs
     * For super admin: count all sales users
     */
    public function totalSales()
    {
        $userId = auth()->id();
        $isSuperAdmin = auth()->user()->isSuperAdmin();

        return $this->responseWithSuccess(Cache::flexible(
            "dashboard:total:sales:{$userId}",
            [60, 120],
            function () use ($userId, $isSuperAdmin) {
                if ($isSuperAdmin) {
                    // Super admin sees all sales users
                    return User::whereHas('roles', fn ($query) => $query->where('name', 'sales'))->count();
                }

                // Owner sees unique sales that have registrations in their programs
                return ProgramRegistration::whereHas('program', fn ($q) => $q->where('owner_id', $userId))
                    ->whereNotNull('sales_id')
                    ->distinct('sales_id')
                    ->count('sales_id');
            },
        ));
    }

    public function top5Program(Request $request)
    {
        $request->validate([
            'period' => 'required|in:minute,hour,1hours,2hours,3hours,4hours,5hours,6hours,7hours,8hours,9hours,10hours,11hours,12hours,day,week,month,year,quarter,decade,century',
            'top' => 'required|integer|min:1|max:20',
        ]);

        $year = $request->year ?? now()->year;
        $userId = auth()->id();
        $isSuperAdmin = auth()->user()->isSuperAdmin();

        return $this->responseWithSuccess(Cache::flexible(
            "dashboard:top-5-program:{$request->period}:{$request->top}:{$userId}:{$year}",
            [
                60,
                120,
            ],
            function () use ($request, $year, $userId, $isSuperAdmin) {
                // Get top programs from visits
                $topPrograms = collect(
                    visits(Program::class)
                        ->period($request->period)
                        ->top($request->top * 5) // Get more to filter
                );

                // Filter by owner if not super admin
                if (! $isSuperAdmin) {
                    $topPrograms = $topPrograms->filter(fn (Program $program) => $program->owner_id === $userId);
                }

                // Take only the requested amount after filtering
                return $topPrograms
                    ->take($request->top)
                    ->map(function (Program $model) use ($year) {
                        $model->visits_count = $model->views()->sum('views');

                        // Performance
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
                    })
                    ->values();
            },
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

    /**
     * List detail program views for dashboard table
     * Filtered by owner's programs for non-super admin
     */
    public function listProgramViews(Request $request)
    {
        $request->validate([
            'program_id' => 'nullable|exists:programs,id',
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
        ]);

        $userId = auth()->id();
        $isSuperAdmin = auth()->user()->isSuperAdmin();

        $model = ProgramView::query()
            ->join('programs', 'program_views.program_id', '=', 'programs.id')
            ->select(
                'program_views.*',
                'programs.title as program_title',
                'programs.slug as program_slug',
            )
            ->when(! $isSuperAdmin, fn ($query) => $query->where('programs.owner_id', $userId))
            ->when($request->program_id, fn ($query) => $query->where('program_views.program_id', $request->program_id))
            ->when($request->from, fn ($query) => $query->whereDate('program_views.created_at', '>=', $request->from))
            ->when($request->to, fn ($query) => $query->whereDate('program_views.created_at', '<=', $request->to));

        $model = $this->getDataWithFilter(
            model: $model,
            searchBy: [
                'programs.title',
                'program_views.ip',
                'program_views.country',
                'program_views.city',
                'program_views.region',
            ],
            orderBy: $request?->orderBy ?? 'program_views.created_at',
            order: $request?->order ?? 'desc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        return $this->responseWithSuccess($model);
    }

    /**
     * List detail program shares for dashboard table
     * Filtered by owner's programs for non-super admin
     */
    public function listProgramShares(Request $request)
    {
        $request->validate([
            'program_id' => 'nullable|exists:programs,id',
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
        ]);

        $userId = auth()->id();
        $isSuperAdmin = auth()->user()->isSuperAdmin();

        $model = ProgramShare::query()
            ->join('programs', 'program_shares.program_id', '=', 'programs.id')
            ->leftJoin('users as shared_by_user', 'program_shares.shared_by', '=', 'shared_by_user.id')
            ->select(
                'program_shares.*',
                'programs.title as program_title',
                'programs.slug as program_slug',
                'shared_by_user.name as shared_by_name',
                'shared_by_user.email as shared_by_email',
            )
            ->when(! $isSuperAdmin, fn ($query) => $query->where('programs.owner_id', $userId))
            ->when($request->program_id, fn ($query) => $query->where('program_shares.program_id', $request->program_id))
            ->when($request->from, fn ($query) => $query->whereDate('program_shares.created_at', '>=', $request->from))
            ->when($request->to, fn ($query) => $query->whereDate('program_shares.created_at', '<=', $request->to));

        $model = $this->getDataWithFilter(
            model: $model,
            searchBy: [
                'programs.title',
                'program_shares.shared_to',
                'shared_by_user.name',
                'shared_by_user.email',
            ],
            orderBy: $request?->orderBy ?? 'program_shares.created_at',
            order: $request?->order ?? 'desc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        return $this->responseWithSuccess($model);
    }

    /**
     * List detail program registrations for dashboard table
     * Filtered by owner's programs for non-super admin
     */
    public function listProgramRegistrations(Request $request)
    {
        $request->validate([
            'program_id' => 'nullable|exists:programs,id',
            'sales_id' => 'nullable|exists:users,id',
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
        ]);

        $userId = auth()->id();
        $isSuperAdmin = auth()->user()->isSuperAdmin();

        $model = ProgramRegistration::query()
            ->join('programs', 'program_registrations.program_id', '=', 'programs.id')
            ->leftJoin('users as sales', 'program_registrations.sales_id', '=', 'sales.id')
            ->select(
                'program_registrations.*',
                'programs.title as program_title',
                'programs.slug as program_slug',
                'sales.name as sales_name',
                'sales.email as sales_email',
            )
            ->when(! $isSuperAdmin, fn ($query) => $query->where('programs.owner_id', $userId))
            ->when($request->program_id, fn ($query) => $query->where('program_registrations.program_id', $request->program_id))
            ->when($request->sales_id, fn ($query) => $query->where('program_registrations.sales_id', $request->sales_id))
            ->when($request->from, fn ($query) => $query->whereDate('program_registrations.created_at', '>=', $request->from))
            ->when($request->to, fn ($query) => $query->whereDate('program_registrations.created_at', '<=', $request->to));

        $model = $this->getDataWithFilter(
            model: $model,
            searchBy: [
                'programs.title',
                'program_registrations.name',
                'program_registrations.email',
                'program_registrations.phone',
                'sales.name',
                'sales.email',
            ],
            orderBy: $request?->orderBy ?? 'program_registrations.created_at',
            order: $request?->order ?? 'desc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        return $this->responseWithSuccess($model);
    }
}
