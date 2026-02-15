<?php

namespace App\Http\Controllers\Api\V1\Public;

use App\Http\Controllers\Controller;
use App\Models\Program\Program;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProgramController extends Controller
{
    use WithGetFilterDataApi;

    public function index(Request $request)
    {
        $model = Program::query()
            ->with('media')
            ->join('program_categories', 'programs.program_category_id', '=', 'program_categories.id')
            ->join('users as owner', 'programs.owner_id', '=', 'owner.id')
            ->select(
                'programs.*',
                'program_categories.name as program_category_name',
                'owner.name as owner_name',
            )
            ->withCount('views', 'shares');

        // Apply filters
        if ($request->has('program_category_id')) {
            $model->where('programs.program_category_id', $request->program_category_id);
        }

        if ($request->has('owner_id')) {
            $model->where('programs.owner_id', $request->owner_id);
        }

        if ($request->has('status')) {
            $model->where('programs.status', $request->status);
        }

        $model = $this->getDataWithFilter(
            model: $model,
            searchBy: [
                'program_categories.name',
                'owner.name',
                'programs.title',
                'programs.sub_title',
                'programs.slug',
                'programs.description',
                'programs.parameter',
                'programs.status',
            ],
            orderBy: $request?->orderBy ?? 'programs.updated_at',
            order: $request?->order ?? 'desc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        // Load media URLs for each category
        $model->each(function ($item) {
            $original = $item->getFirstMedia('original');
            $marketingTools = $item->getFirstMedia('marketing_tools');

            $item->original = $original?->getUrl();
            $item->avif = $original?->getUrl('avif');

            $item->marketing_tools_original = $marketingTools?->getUrl();
            $item->marketing_tools_avif = $marketingTools?->getUrl('avif');

            $item->makeHidden('media');
        });

        return $this->responseWithSuccess($model);
    }

    public function show(Program $model)
    {
        $model->load('owner');

        // Original image
        $original = $model->getFirstMedia('original');
        $marketingTools = $model->getFirstMedia('marketing_tools');

        $model->original = $original?->getUrl();
        $model->avif = $original?->getUrl('avif');

        $model->marketing_tools_original = $marketingTools?->getUrl();
        $model->marketing_tools_avif = $marketingTools?->getUrl('avif');

        $model->makeHidden(['media', 'owner']);

        // Visit
        visits($model)->increment();

        // Visit Program views
        $programView = $model->views()
            ->whereDate('created_at', now())
            ->where('ip', request()->ip())
            ->where('user_agent', request()->userAgent())
            ->first();

        if ($programView) {
            $programView->increment('views');

            // Update location if not set
            if (! $programView->country) {
                $location = $this->getLocationFromIp(request()->ip());
                if ($location) {
                    $programView->update($location);
                }
            }
        } else {
            $location = $this->getLocationFromIp(request()->ip());

            $model->views()->create([
                'views' => 1,
                'ip' => request()->ip(),
                'user_agent' => request()->userAgent(),
                ...$location,
            ]);
        }

        // Visits count
        $model->visits_count = $model->views()->count();
        $model->shares_count = $model->shares()->count();

        // Add owner_name and owner_email
        $model->owner_name = $model->owner?->name;
        $model->owner_email = $model->owner?->email;

        // Total user register
        $model->total_user_register = $model->registrations()->count();

        return $this->responseWithSuccess($model);
    }

    /**
     * Get location data from IP address using ip-api.com
     *
     * @return array<string, mixed>
     */
    private function getLocationFromIp(string $ip): array
    {
        try {
            // Skip for local/private IPs
            if (in_array($ip, ['127.0.0.1', '::1']) || filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
                return [];
            }

            $response = Http::timeout(3)->get("http://ip-api.com/json/{$ip}?fields=status,country,countryCode,regionName,city,lat,lon");

            if ($response->successful() && $response->json('status') === 'success') {
                return [
                    'country' => $response->json('country'),
                    'country_code' => $response->json('countryCode'),
                    'region' => $response->json('regionName'),
                    'city' => $response->json('city'),
                    'latitude' => $response->json('lat'),
                    'longitude' => $response->json('lon'),
                ];
            }
        } catch (\Exception $e) {
            // Silently fail - location is not critical
            report($e);
        }

        return [];
    }
}
