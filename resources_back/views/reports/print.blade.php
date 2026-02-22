<!DOCTYPE html>
<html>
<head>
    <title>{{ $report->template_name }} - Print View</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { color: #D22027; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #D22027; color: white; padding: 10px; text-align: left; }
        td { padding: 8px; border: 1px solid #ddd; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .summary { margin-top: 30px; padding: 15px; background-color: #f8f9fa; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" class="btn btn-primary">Print / Save as PDF</button>
        <button onclick="window.close()" class="btn btn-secondary">Close</button>
    </div>

    <div class="header">
        <h1>{{ $report->template_name }}</h1>
        <p>Generated on: {{ now()->format('Y-m-d H:i:s') }}</p>
        @if($report->description)
            <p>{{ $report->description }}</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                @foreach($report->selected_columns as $column)
                    @php
                        $columnInfo = \App\Models\Report::getAvailableColumns()[$column] ?? null;
                        $label = $columnInfo['label'] ?? $column;
                    @endphp
                    <th>{{ $label }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($data as $row)
                <tr>
                    @foreach($report->selected_columns as $column)
                        <td>
                            @php
                                $value = $row->{$column} ?? $row[$column] ?? '';
                                if ($column === 'remarks' && !$report->include_full_notes) {
                                    $value = substr($value, 0, 200);
                                }
                            @endphp
                            {{ $value }}
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <strong>Total Records: {{ $data->count() }}</strong>
    </div>
</body>
</html>

