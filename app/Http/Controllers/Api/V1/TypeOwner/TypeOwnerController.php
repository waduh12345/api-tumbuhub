<?php

namespace App\Http\Controllers\Api\V1\TypeOwner;

use App\Http\Controllers\Controller;
use App\Models\TypeOwner;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;

class TypeOwnerController extends Controller
{
    use WithGetFilterDataApi;

    protected string $model = TypeOwner::class;

    public function index(Request $request)
    {
        $this->authorize('view'.$this->model);

        $model = $this->getDataWithFilter(
            model: new TypeOwner,
            searchBy: [
                'name',
                'description',
                'created_at',
                'updated_at',
            ],
            orderBy: $request?->orderBy ?? 'updated_at',
            order: $request?->order ?? 'desc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        return $this->responseWithSuccess($model);
    }

    public function show(TypeOwner $typeOwner)
    {
        $this->authorize('show'.$this->model);

        return $this->responseWithSuccess($typeOwner);
    }

    public function store(Request $request)
    {
        $this->authorize('create'.$this->model);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'max_email' => 'required|integer|min:0',
            'max_members' => 'required|integer|min:0',
        ]);

        $model = TypeOwner::create($data);

        return $this->responseWithCreated($model);
    }

    public function update(Request $request, TypeOwner $typeOwner)
    {
        $this->authorize('update'.$this->model);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'max_email' => 'required|integer|min:0',
            'max_members' => 'required|integer|min:0',
        ]);

        $typeOwner->update($data);

        return $this->responseWithSuccess($typeOwner);
    }

    public function destroy(TypeOwner $typeOwner)
    {
        $this->authorize('delete'.$this->model);

        return $this->responseWithSuccess($typeOwner->delete());
    }
}
