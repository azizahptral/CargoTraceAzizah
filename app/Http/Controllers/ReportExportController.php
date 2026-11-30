<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportExportController extends Controller
{
    public function exportCsv(Request $request): StreamedResponse
    {
        $user = $request->user();
        if (! $user->canManageShipments()) {
            abort(403, 'Unauthorized. Only operators and administrators can export reports.');
        }

        $status = $request->input('status');
        $carrierId = $request->input('carrier_id');
        $country = $request->input('country');
        $from = $request->input('from');
        $to = $request->input('to');

        $query = Shipment::with(['carrier', 'origin', 'destination', 'customer'])
            ->when($status, fn($q) => $q->where('current_status', $status))
            ->when($carrierId, fn($q) => $q->where('carrier_id', $carrierId))
            ->when($country, fn($q) => $q->whereHas('destination', fn($d) => $d->where('country', $country)))
            ->when($from, fn($q) => $q->whereDate('expected_departure', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('expected_departure', '<=', $to))
            ->latest();

        $fileName = 'cargotrace_shipments_report_' . date('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');

            // Add UTF-8 BOM for proper Excel rendering
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header Row
            fputcsv($handle, [
                'Shipment Number',
                'Status',
                'Customer',
                'Carrier Name',
                'Carrier Code',
                'Origin Port',
                'Origin Country',
                'Destination Port',
                'Destination Country',
                'Cargo Type',
                'Weight (kg)',
                'Volume (CBM)',
                'Expected Departure',
                'Expected Arrival (SLA)',
                'Estimated Arrival (ETA)',
                'ETA Reason',
                'Created At'
            ]);

            $query->chunk(100, function ($shipments) use ($handle) {
                foreach ($shipments as $s) {
                    fputcsv($handle, [
                        $s->shipment_number,
                        $s->current_status,
                        $s->customer?->name,
                        $s->carrier?->name,
                        $s->carrier?->code,
                        $s->origin?->name,
                        $s->origin?->country,
                        $s->destination?->name,
                        $s->destination?->country,
                        $s->cargo_type,
                        $s->weight,
                        $s->volume,
                        $s->expected_departure?->format('Y-m-d H:i:s'),
                        $s->expected_arrival?->format('Y-m-d H:i:s'),
                        $s->estimated_arrival?->format('Y-m-d H:i:s'),
                        $s->eta_change_reason,
                        $s->created_at->format('Y-m-d H:i:s'),
                    ]);
                }
            });

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
