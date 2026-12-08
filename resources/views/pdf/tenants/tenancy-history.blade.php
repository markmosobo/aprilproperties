<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <title>{{ $reportType }}</title>

    <style>
        @page {
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #222;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #198754;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }

        .header h1 {
            color: #14532d;
            font-size: 20px;
            margin: 0;
        }

        .header h2 {
            font-size: 14px;
            margin: 8px 0 3px;
        }

        .muted {
            color: #666;
        }

        .section-title {
            font-size: 12px;
            margin: 18px 0 8px;
            padding-bottom: 5px;
            border-bottom: 1px solid #ddd;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 7px;
            text-align: left;
        }

        th {
            background: #eaf2ec;
        }

        .details td {
            border: none;
            padding: 5px 2px;
        }

        .summary td {
            text-align: center;
            padding: 12px;
        }

        .summary strong {
            font-size: 18px;
            display: block;
        }

        .money {
            text-align: right;
        }

        .note {
            margin-top: 20px;
            padding: 10px;
            border: 1px solid #ddd;
            background: #f7f7f7;
            line-height: 1.6;
        }

        .footer {
            margin-top: 25px;
            border-top: 1px solid #ddd;
            padding-top: 8px;
            text-align: center;
            font-size: 9px;
            color: #666;
        }

        .active {
            color: #198754;
            font-weight: bold;
        }

        .closed {
            color: #856404;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>APRIL PROPERTIES LIMITED</h1>
        <p class="muted">Property Management Services</p>
        <h2>{{ $reportType }}</h2>
        <p class="muted">
            Generated: {{ $generatedAt->format('d M Y, h:i A') }}
        </p>
    </div>

    <h3 class="section-title">Tenant Information</h3>

    <table class="details">
        <tr>
            <td width="50%">
                <strong>Tenant Name:</strong> {{ $fullName }}
            </td>
            <td>
                <strong>Tenant Reference:</strong> {{ $tenant->id }}
            </td>
        </tr>

        <tr>
            <td>
                <strong>ID Number:</strong>
                {{ $tenant->id_number ?: 'Not provided' }}
            </td>
            <td>
                <strong>Phone:</strong>
                {{ $tenant->phone_number ?: 'Not provided' }}
            </td>
        </tr>

        <tr>
            <td>
                <strong>Email:</strong>
                {{ $tenant->email_address ?: 'Not provided' }}
            </td>
            <td>
                <strong>Records:</strong> {{ $tenancies->count() }}
            </td>
        </tr>
    </table>

    @if (!$isIndividual)
        <h3 class="section-title">Occupancy Overview</h3>

        <table class="summary">
            <tr>
                <td>
                    <strong>{{ $tenancies->count() }}</strong>
                    Total Tenancies
                </td>

                <td>
                    <strong>{{ $activeCount }}</strong>
                    Active Tenancies
                </td>

                <td>
                    <strong>{{ $previousCount }}</strong>
                    Previous Tenancies
                </td>
            </tr>
        </table>
    @endif

    <h3 class="section-title">Tenancy Records</h3>

    <table>
        <thead>
            <tr>
                <th>Reference</th>
                <th>Property</th>
                <th>Unit</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Monthly Rent (KSh)</th>
                <th>Deposit (KSh)</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($tenancies as $tenancy)
                <tr>
                    <td>#{{ $tenancy->id }}</td>

                    <td>
                        {{ $tenancy->property->name ?? 'N/A' }}
                    </td>

                    <td>
                        {{ $tenancy->unit->unit_number ?? 'N/A' }}
                    </td>

                    <td>
                        {{ $tenancy->start_date
                            ? \Carbon\Carbon::parse($tenancy->start_date)->format('d M Y')
                            : 'N/A' }}
                    </td>

                    <td>
                        {{ $tenancy->end_date
                            ? \Carbon\Carbon::parse($tenancy->end_date)->format('d M Y')
                            : 'Present' }}
                    </td>

                    <td class="money">
                        {{ number_format((float) $tenancy->monthly_rent, 2) }}
                    </td>

                    <td class="money">
                        {{ number_format((float) $tenancy->deposit, 2) }}
                    </td>

                    <td>
                        @if ((int) $tenancy->status === 1)
                            <span class="active">Active</span>
                        @else
                            <span class="closed">
                                {{ (int) $tenancy->status === 0 ? 'Vacated' : 'Closed' }}
                            </span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="note">
        <strong>Important Note:</strong>
        This document is a historical summary of tenancy records maintained
        by April Properties Limited. It reflects recorded occupancy periods
        and rental terms. It does not constitute a rent payment clearance
        certificate, proof of deposit refund, or confirmation that all
        financial obligations have been settled.
    </div>

    <div class="footer">
        April Properties Limited | Tenant Historical Record |
        Generated electronically
    </div>

</body>
</html>