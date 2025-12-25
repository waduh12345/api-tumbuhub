<?php

namespace App\Exports;

use App\Models\Program\ProgramRegistration;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProgramRegisterExport implements FromCollection, ShouldQueue, WithHeadings
{
    use Exportable, Queueable;

    public function __construct(
        protected User $user,
        protected ?string $fromDate = null,
        protected ?string $toDate = null,
        protected ?string $programId = null,
    ) {}

    public function headings(): array
    {
        return [
            '#',
            'Program',
            'Sales',
            'Name',
            'Email',
            'Phone',
            'Parameter',
            'Parameter Value',
            'Status',
        ];
    }


    public function collection()
    {
        $model = ProgramRegistration::query()
            ->with('program', 'sales')
            ->when($this->fromDate, function ($query) {
                $query->whereDate('created_at', '>=', $this->fromDate);
            })
            ->when($this->toDate, function ($query) {
                $query->whereDate('created_at', '<=', $this->toDate);
            })
            ->when($this->programId, function ($query) {
                $query->where('program_id', $this->programId);
            })
            ->get();

        return $model->map(function ($item, $key) {
            return [
                $key + 1,
                $item->program?->title,
                $item->sales?->name,
                $item->name,
                $item->email,
                $item->phone,
                $item->program?->parameter,
                $item->parameter_value,
                $item->status ? 'Active' : 'Inactive',
            ];
        });
    }
}
