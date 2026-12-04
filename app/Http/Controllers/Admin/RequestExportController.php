<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookingRequest;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** CSV export of booking requests (UTF-8 with BOM so Excel shows Arabic correctly). */
class RequestExportController extends Controller
{
    public function __invoke(Request $request): StreamedResponse
    {
        abort_unless($request->user()->can('requests.export'), 403);

        $q = BookingRequest::query()->latest('id')
            ->when($request->query('status'), fn ($q, $v) => $q->where('status', $v))
            ->when($request->query('type'), fn ($q, $v) => $q->where('type', $v))
            ->when($request->query('from'), fn ($q, $v) => $q->whereDate('created_at', '>=', $v))
            ->when($request->query('to'), fn ($q, $v) => $q->whereDate('created_at', '<=', $v));

        ActivityLogger::log('requests.export');

        return response()->streamDownload(function () use ($q) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, array_map(fn ($k) => __('admin.requests.col.'.$k), ['id', 'date', 'name', 'phone', 'type', 'services', 'day', 'time', 'wedding_date', 'guests', 'extras', 'notes', 'status', 'admin_note']));
            $q->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $r) {
                    fputcsv($out, [
                        $r->id, $r->created_at?->format('Y-m-d H:i'), $r->name, $r->phone,
                        __('admin.requests.type.'.$r->type), implode(' + ', $r->serviceNames('ar')),
                        $r->day, $r->time, $r->wedding_date?->format('Y-m-d'), $r->guests,
                        implode(' + ', $r->extras ?? []), $r->notes, __('admin.requests.status.'.$r->status), $r->admin_note,
                    ]);
                }
            });
            fclose($out);
        }, 'shamh-requests-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
