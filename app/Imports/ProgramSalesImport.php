<?php

namespace App\Imports;

use App\Models\Program\Program;
use App\Models\User;
use App\Models\Program\ProgramSales;
use App\Notifications\GeneralNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProgramSalesImport implements ShouldQueue, SkipsEmptyRows, SkipsOnError, ToCollection, WithChunkReading, WithHeadingRow
{
    use Importable;

    public function __construct(
        protected User $user,
    ) {}

    public function collection(Collection $collection)
    {
        foreach ($collection as $index => $d) {
            DB::beginTransaction();

            try {
                // Check program existence
                $program = Program::whereRaw('LOWER(title) = ?', [strtolower($d['program'])])->first();

                // Create the program sales record
                if ($program) {
                    ProgramSales::create([
                        'program_id' => $program->id,
                        'email' => $d['email'],
                        'is_corporate' => $d['is_corporate'],
                        'status' => $d['status'],
                    ]);
                } else {
                    throw new \Exception('Program not found: '.$d['program']);
                }

                DB::commit();
            } catch (\Exception $e) {
                Log::error('Import sales failed at row '.($index + 1).': '.$e->getMessage());

                DB::rollBack();

                // Notify the user about the failure
                $this->user->notify(
                    (new GeneralNotification(
                        type: 'error',
                        message: 'Import failed at row '.($index + 1).': '.$e->getMessage(),
                        date: now()->format('Y-m-d H:i:s'),
                        url: '#',
                    ))->delay(now()->addSeconds(1))
                );

                // Skip to the next row on error
                continue;
            }
        }
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    public function onError(\Throwable $exception)
    {
        // Handle the error, e.g., log it or notify the user
        Log::error('Error during program sales import: '.$exception->getMessage());
    }
}
