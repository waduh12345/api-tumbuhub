<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    use WithGetFilterDataApi;

    public function index(Request $request)
    {
        $model = auth()->user()->notifications();

        $model = $this->getDataWithFilter(
            model: $model,
            searchBy: [
                'created_at',
                'updated_at',
            ],
            orderBy: $request?->orderBy ?? 'updated_at',
            order: $request?->order ?? 'desc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            paginateFunction: 'simplePaginate',
            s: $request?->search ?? '',
        );

        return $this->responseWithSuccess($model);
    }

    public function readNotification($id)
    {
        $notification = auth()->user()->notifications()->findOrFail($id);

        $notification->markAsRead();

        return $this->responseWithSuccess($notification);
    }

    public function readAllNotification(Request $request)
    {
        $notifications = auth()->user()->unreadNotifications->markAsRead();

        return $this->responseWithSuccess($notifications);
    }
}
