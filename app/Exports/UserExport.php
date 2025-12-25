<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UserExport implements FromCollection, ShouldQueue, WithHeadings
{
    use Exportable, Queueable;

    public function __construct(
        protected User $user,
        protected ?string $fromDate = null,
        protected ?string $toDate = null,
        protected ?string $roleId = null,
    ) {}

    public function headings(): array
    {
        return [
            '#',
            'Name',
            'Email',
            'Phone',
            'Referral',
            'Is Corporate',
            'Status',
        ];
    }


    public function collection()
    {
        $model = User::query()
            ->when($this->fromDate, function ($query) {
                $query->whereDate('created_at', '>=', $this->fromDate);
            })
            ->when($this->toDate, function ($query) {
                $query->whereDate('created_at', '<=', $this->toDate);
            })
            ->when($this->roleId, function ($query) {
                $query->whereHas('roles', function ($q) {
                    $q->where('id', $this->roleId);
                });
            })
            ->get();

        return $model->map(function ($item, $key) {
            return [
                $key + 1,
                $item->name,
                $item->email,
                $item->phone,
                $item->referral,
                $item->is_corporate ? 'Yes' : 'No',
                $item->status->label(),
            ];
        });
    }
}
