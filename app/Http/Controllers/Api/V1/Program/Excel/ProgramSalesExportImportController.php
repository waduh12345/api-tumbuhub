<?php

namespace App\Http\Controllers\Api\V1\Program\Excel;

use App\Exports\ProgramSalesExport;
use App\Http\Controllers\Controller;
use App\Imports\ProgramSalesImport;
use App\Models\Program\ProgramSales;
use App\Notifications\GeneralNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class ProgramSalesExportImportController extends Controller
{
    protected string $model = ProgramSales::class;

    public function export(Request $request)
    {
        $this->authorize('export'.$this->model);

        // Validate request
        $request->validate([
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
            'program_id' => 'nullable|exists:programs,id',
        ]);

        // Notify the user that the export is being processed
        Notification::sendNow(
            auth()->user(),
            new GeneralNotification(
                type: 'info',
                message: 'Your program sales data export is being processed. You will receive another notification once it is complete.',
                date: now()->format('Y-m-d H:i:s'),
                url: '#',
            )
        );

        // File export will be handled in the background job
        $fromDate = $request->from ? Carbon::parse($request->from)->format('Y-m-d') : null;
        $toDate = $request->from ? Carbon::parse($request->to)->format('Y-m-d') : null;
        $programId = $request->program_id;
        $filePath = 'exports/programs/'.time().uniqid().'_program_sales.csv';
        (new ProgramSalesExport(
            user: auth()->user(),
            fromDate: $fromDate,
            toDate: $toDate,
            programId: $programId,
        ))->queue(
            filePath: $filePath,
            writerType: \Maatwebsite\Excel\Excel::CSV,
        )->chain(
            Notification::send(
                auth()->user(),
                new GeneralNotification(
                    type: 'success',
                    message: 'Your program sales data export is complete. Click the link below to download your file.',
                    date: now()->format('Y-m-d H:i:s'),
                    url: asset('storage/'.$filePath),
                )
            )
        );

        return $this->responseWithSuccess(message: 'Program sales data export is being processed. You will be notified once it is complete.');
    }

    public function import(Request $request)
    {
        $this->authorize('import'.$this->model);

        $request->validate([
            'file' => 'required|file|mimes:xlsx,csv',
        ]);

        // Notify the user that the export is being processed
        Notification::sendNow(
            auth()->user(),
            new GeneralNotification(
                type: 'info',
                message: 'Your program sales data import is being processed. You will receive another notification once it is complete.',
                date: now()->format('Y-m-d H:i:s'),
                url: '#',
            )
        );

        // Dispatch the import job
        (new ProgramSalesImport(
            user: auth()->user(),
        ))->queue(
            $request->file('file')
        )->chain(
            Notification::send(
                auth()->user(),
                new GeneralNotification(
                    type: 'success',
                    message: 'Your program sales data import is complete.',
                    date: now()->format('Y-m-d H:i:s'),
                    url: '#',
                )
            ),
        );

        return $this->responseWithSuccess('Processing import request. You will be notified once the process is complete.');
    }
}
