<?php

namespace App\Http\Controllers\Api\V1\Program\Excel;

use App\Exports\ProgramRegisterExport;
use App\Http\Controllers\Controller;
use App\Models\Program\ProgramRegistration;
use App\Notifications\GeneralNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class ProgramRegistrationExportImportController extends Controller
{
    protected string $model = ProgramRegistration::class;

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
                message: 'Your program registration data export is being processed. You will receive another notification once it is complete.',
                date: now()->format('Y-m-d H:i:s'),
                url: '#',
            )
        );

        // File export will be handled in the background job
        $fromDate = $request->from ? Carbon::parse($request->from)->format('Y-m-d') : null;
        $toDate = $request->from ? Carbon::parse($request->to)->format('Y-m-d') : null;
        $programId = $request->program_id;
        $filePath = 'exports/programs/' . time().uniqid().'_program_registrations.csv';
        (new ProgramRegisterExport(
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
                    message: 'Your program registration data export is complete. Click the link below to download your file.',
                    date: now()->format('Y-m-d H:i:s'),
                    url: asset('storage/'.$filePath),
                )
            )
        );

        return $this->responseWithSuccess(message: 'Program registration data export is being processed. You will be notified once it is complete.');
    }
}
