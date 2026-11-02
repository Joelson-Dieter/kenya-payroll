<x-app-layout>
    <div style="padding:20px;font-size:16px;color:#222;">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:20px;">
            <div>
                <h1 style="font-size:24px;font-weight:700;color:#0d4154;margin:0;">
                    P9A Export History
                </h1>
                <p style="margin:6px 0 0;color:#555;">
                    Monitor background exports and download completed files.
                </p>
            </div>

            <a href="{{ route('reports.p9a.index') }}"
               style="display:inline-block;background:#0d4154;color:#fff;padding:10px 16px;text-decoration:none;border-radius:4px;">
                Back to P9A Reports
            </a>
        </div>

        @if (session('success'))
            <div style="padding:12px;border:1px solid #8ab6a5;background:#edf8f2;margin-bottom:16px;">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="padding:12px;border:1px solid #c66;background:#fff2f2;margin-bottom:16px;">
                <ul style="margin:0;padding-left:20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div style="overflow-x:auto;border:1px solid #d5dce0;border-radius:5px;">
            <table style="width:100%;border-collapse:collapse;min-width:850px;">
                <thead>
                    <tr style="background:#0d4154;color:white;text-align:left;">
                        <th style="padding:12px;">Request</th>
                        <th style="padding:12px;">Company</th>
                        <th style="padding:12px;">Tax year</th>
                        <th style="padding:12px;">Export type</th>
                        <th style="padding:12px;">Progress</th>
                        <th style="padding:12px;">Status</th>
                        <th style="padding:12px;">Requested</th>
                        <th style="padding:12px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($exports as $export)
                        <tr style="border-top:1px solid #e1e5e8;">
                            <td style="padding:12px;">#{{ $export->id }}</td>
                            <td style="padding:12px;">
                                {{ $export->company?->trading_name ?: $export->company?->name ?: 'Company unavailable' }}
                            </td>
                            <td style="padding:12px;">{{ $export->year }}</td>
                            <td style="padding:12px;">
                                {{ match ($export->export_type) {
                                    'p9a_zip' => 'Individual P9A PDFs (ZIP)',
                                    'p9a_combined' => 'Combined P9A PDF',
                                    'employer_annual_csv' => 'Employer Annual CSV',
                                    'employer_annual_pdf' => 'Employer Annual PDF',
                                    default => $export->export_type,
                                } }}
                            </td>
                            <td style="padding:12px;">
                                {{ number_format($export->processed_employees) }}
                                /
                                {{ number_format($export->total_employees) }}
                                <br>
                                <small style="color:#666;">
                                    Failed: {{ number_format($export->failed_employees) }}
                                    · Warnings: {{ number_format($export->warnings_count) }}
                                </small>
                            </td>
                            <td style="padding:12px;">
                                {{ ucfirst($export->status) }}
                            </td>
                            <td style="padding:12px;">
                                {{ $export->created_at?->format('d M Y H:i') }}
                            </td>
                            <td style="padding:12px;white-space:nowrap;">
                                <a href="{{ route('reports.p9a.exports.show', $export->id) }}"
                                   style="color:#0d4154;text-decoration:underline;">
                                    Details
                                </a>

                                @if ($export->canDownload())
                                    <br>
                                    <a href="{{ route('reports.p9a.exports.download', $export->id) }}"
                                       style="color:#0d4154;text-decoration:underline;">
                                        Download
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="padding:24px;text-align:center;color:#666;">
                                You have not requested any P9A exports yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:18px;">
            {{ $exports->links() }}
        </div>

        <p style="margin-top:18px;color:#555;font-size:14px;">
            P9A reports are provisional until payroll figures, tax deductions,
            benefits, reliefs and missing periods have been reviewed.
        </p>
    </div>
</x-app-layout>
