<x-app-layout>
    <div style="padding:20px;font-size:16px;color:#222;max-width:1100px;">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
            <div>
                <h1 style="font-size:24px;font-weight:700;color:#0d4154;margin:0;">
                    Export Request #{{ $export->id }}
                </h1>
                <p style="color:#555;margin-top:6px;">
                    {{ $export->company?->trading_name ?: $export->company?->name }}
                    · Tax year {{ $export->year }}
                </p>
            </div>

            <a href="{{ route('reports.p9a.exports.index') }}"
               style="background:#0d4154;color:white;padding:10px 15px;text-decoration:none;border-radius:4px;">
                Back to History
            </a>
        </div>

        <div style="margin-top:20px;border:1px solid #d5dce0;border-radius:5px;padding:18px;">
            <p><strong>Export type:</strong> {{ $export->export_type }}</p>
            <p><strong>Status:</strong> {{ ucfirst($export->status) }}</p>
            <p>
                <strong>Progress:</strong>
                {{ number_format($export->processed_employees) }}
                of
                {{ number_format($export->total_employees) }}
                employees
            </p>
            <p><strong>Failed employees:</strong> {{ number_format($export->failed_employees) }}</p>
            <p><strong>Warnings:</strong> {{ number_format($export->warnings_count) }}</p>
            <p><strong>Started:</strong> {{ $export->started_at?->format('d M Y H:i:s') ?? 'Not started' }}</p>
            <p><strong>Completed:</strong> {{ $export->completed_at?->format('d M Y H:i:s') ?? 'Not completed' }}</p>

            @if ($export->error_message)
                <div style="border:1px solid #c99a42;padding:12px;margin-top:15px;background:#fff8e9;">
                    <strong>Processing notice</strong>
                    <p style="margin:6px 0 0;">{{ $export->error_message }}</p>
                </div>
            @endif

            @if ($export->canDownload())
                <p style="margin-top:18px;">
                    <a href="{{ route('reports.p9a.exports.download', $export->id) }}"
                       style="display:inline-block;background:#0d4154;color:white;padding:11px 17px;text-decoration:none;border-radius:4px;">
                        Download {{ $export->file_name }}
                    </a>
                </p>
            @elseif (! $export->isFinished())
                <p style="margin-top:18px;color:#555;">
                    This export is still processing. Refresh this page later to check its status.
                </p>
            @endif
        </div>

        <div style="margin-top:18px;border-left:4px solid #b7791f;padding:12px;background:#fff8e9;">
            <strong>Provisional report</strong>
            <p style="margin:6px 0 0;">
                Successful generation does not confirm that the figures are
                tax-verified or ready for official submission. Review the
                employee records and all reported warnings before use.
            </p>
        </div>
    </div>
</x-app-layout>
