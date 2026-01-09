<?php

namespace App\Http\Controllers\Api\V1\Like;

use App\Http\Controllers\Controller;
use App\Models\User\UserLike;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx\Rels;

class LikeController extends Controller
{
    use WithGetFilterDataApi;

    public function index(Request $request)
    {
        $model = UserLike::query()
            ->with('user', 'likeable');

        // Filter
        if ($request->has('user_id')) {
            $model->where('user_id', $request->user_id);
        }

        if ($request->has('likeable_type')) {
            $model->where('likeable_type', $request->likeable_type);
        }

        if ($request->has('likeable_id')) {
            $model->where('likeable_id', $request->likeable_id);
        }

        $model = $this->getDataWithFilter(
            // If not super admin, only show own likes
            model: $model,
            searchBy: [
            ],
            orderBy: $request?->orderBy ?? 'updated_at',
            order: $request?->order ?? 'desc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        return $this->responseWithSuccess($model);
    }

    public function toggle(Request $request)
    {
        $data = $request->validate([
            'likeable_id' => 'required|integer',
            'likeable_type' => 'required|string|in:App\Models\Program\Program',
        ]);

        $like = UserLike::query()
            ->where('user_id', $request->user()->id)
            ->where('likeable_id', $data['likeable_id'])
            ->where('likeable_type', $data['likeable_type'])
            ->first();

        if ($like) {
            $like->delete();
        } else {
            UserLike::create([
                'user_id' => $request->user()->id,
                'likeable_id' => $data['likeable_id'],
                'likeable_type' => $data['likeable_type'],
            ]);
        }

        return $this->responseWithSuccess();
    }
}
