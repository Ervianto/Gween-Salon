
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Absensi Karyawan</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #3B2A23;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .header h1 {
            font-size: 20px;
            margin: 0;
            color: #3B2A23;
        }

        .header p {
            margin: 4px 0 0;
            font-size: 10px;
        }

        h2 {
            font-size: 13px;
            color: #3B2A23;
            margin: 15px 0 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 6px;
            vertical-align: middle;
        }

        th {
            background: #3B2A23;
            color: white;
            text-align: center;
        }

        .summary td:first-child {
            width: 65%;
        }

        .summary td:last-child {
            text-align: center;
            font-weight: bold;
        }

        .center {
            text-align: center;
        }

        .signature {
            width: 220px;
            margin-left: auto;
            margin-top: 25px;
            text-align: center;
        }

        .signature-space {
            height: 55px;
        }

        .footer {
            margin-top: 15px;
            font-size: 9px;
            color: #666;
        }

        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>

    {{-- KOP LAPORAN --}}
    <div class="header">
        <h1>GWEEN HAIR & BEAUTY STUDIO</h1>
        <p>Beauty, Care & Confidence</p>
        <p>LAPORAN ABSENSI KARYAWAN</p>
        <p>
            Periode:
            {{ \Carbon\Carbon::parse($dateFrom)->format('d-m-Y') }}
            s.d.
            {{ \Carbon\Carbon::parse($dateTo)->format('d-m-Y') }}
        </p>
    </div>

    {{-- A. RINGKASAN --}}
    <h2>A. Ringkasan Absensi</h2>

    <table class="summary">
        <thead>
            <tr>
                <th>Keterangan</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Total Jadwal Kerja</td>
                <td>{{ $summary['total_scheduled'] }}</td>
            </tr>
            <tr>
                <td>Hadir Tepat Waktu</td>
                <td>{{ $summary['present'] }}</td>
            </tr>
            <tr>
                <td>Terlambat</td>
                <td>{{ $summary['late'] }}</td>
            </tr>
            <tr>
                <td>Izin</td>
                <td>{{ $summary['permission'] }}</td>
            </tr>
            <tr>
                <td>Sakit</td>
                <td>{{ $summary['sick'] }}</td>
            </tr>
            <tr>
                <td>Cuti</td>
                <td>{{ $summary['leave'] }}</td>
            </tr>
            <tr>
                <td>Alpa</td>
                <td>{{ $summary['absent'] }}</td>
            </tr>
            <tr>
                <td>Belum Ada Catatan</td>
                <td>{{ $summary['no_record'] }}</td>
            </tr>
            <tr>
                <td><strong>Total Hadir</strong></td>
                <td>{{ $summary['attended'] }}</td>
            </tr>
            <tr>
                <td><strong>Persentase Kehadiran</strong></td>
                <td>{{ $summary['attendance_percentage'] }}%</td>
            </tr>
        </tbody>
    </table>

    {{-- B. REKAP PER KARYAWAN --}}
    <h2>B. Rekapitulasi Absensi per Karyawan</h2>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Kode Karyawan</th>
                <th>Nama Karyawan</th>
                <th>Total Jadwal</th>
                <th>Hadir</th>
                <th>Terlambat</th>
                <th>Izin</th>
                <th>Sakit</th>
                <th>Cuti</th>
                <th>Alpa</th>
                <th>Belum Ada Catatan</th>
                <th>Kehadiran</th>
            </tr>
        </thead>
        <tbody>
            @php
                $grouped = $rows->groupBy(fn($row) => $row['employee']->id);
            @endphp

            @forelse($grouped as $employeeRows)
                @php
                    $first = $employeeRows->first();
                    $employee = $first['employee'];

                    $scheduled = $employeeRows->filter(
                        fn($row) => $row['schedule'] !== null
                    )->count();

                    $countStatus = fn($status) =>
                        $employeeRows->where('status', $status)->count();

                    $present = $countStatus('present');
                    $late = $countStatus('late');
                    $attended = $present + $late;

                    $percentage = $scheduled > 0
                        ? round(($attended / $scheduled) * 100, 2)
                        : 0;
                @endphp

                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $employee->employee_code }}</td>
                    <td>{{ $employee->user->name ?? '-' }}</td>
                    <td class="center">{{ $scheduled }}</td>
                    <td class="center">{{ $present }}</td>
                    <td class="center">{{ $late }}</td>
                    <td class="center">{{ $countStatus('permission') }}</td>
                    <td class="center">{{ $countStatus('sick') }}</td>
                    <td class="center">{{ $countStatus('leave') }}</td>
                    <td class="center">{{ $countStatus('absent') }}</td>
                    <td class="center">{{ $employeeRows->whereNull('status')->count() }}</td>
                    <td class="center">{{ $percentage }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="12" class="center">
                        Tidak ada data absensi.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- C. RINCIAN HARIAN --}}
    <h2 class="page-break">C. Rincian Absensi Harian</h2>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Tanggal</th>
                <th>Kode Karyawan</th>
                <th>Nama Karyawan</th>
                <th>Shift</th>
                <th>Mulai Shift</th>
                <th>Akhir Shift</th>
                <th>Jam Masuk</th>
                <th>Jam Pulang</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @php
                $statusLabels = [
                    'present' => 'Hadir',
                    'late' => 'Terlambat',
                    'permission' => 'Izin',
                    'sick' => 'Sakit',
                    'leave' => 'Cuti',
                    'absent' => 'Alpa',
                ];
            @endphp

            @forelse($rows as $index => $row)
                @php
                    $employee = $row['employee'];
                    $schedule = $row['schedule'];
                @endphp

                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td class="center">
                        {{ \Carbon\Carbon::parse($row['date'])->format('d-m-Y') }}
                    </td>
                    <td>{{ $employee->employee_code }}</td>
                    <td>{{ $employee->user->name ?? '-' }}</td>
                    <td>{{ $schedule?->workShift?->name ?? '-' }}</td>
                    <td class="center">
                        {{ $schedule?->workShift?->start_time
                            ? substr($schedule->workShift->start_time, 0, 5)
                            : '-' }}
                    </td>
                    <td class="center">
                        {{ $schedule?->workShift?->end_time
                            ? substr($schedule->workShift->end_time, 0, 5)
                            : '-' }}
                    </td>
                    <td class="center">
                        {{ $row['check_in_at']?->format('H:i') ?? '-' }}
                    </td>
                    <td class="center">
                        {{ $row['check_out_at']?->format('H:i') ?? '-' }}
                    </td>
                    <td class="center">
                        {{ $statusLabels[$row['status']] ?? 'Belum Ada Catatan' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="center">
                        Tidak ada data absensi.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- TANDA TANGAN --}}
    <div class="signature">
        <p>
            Mojokerto,
            {{ now()->translatedFormat('d F Y') }}
        </p>
        <p>Mengetahui,</p>
        <p>Owner Gween Hair & Beauty Studio</p>

        <div class="signature-space"></div>

        <p><strong>(........................................)</strong></p>
    </div>

    <div class="footer">
        Dokumen ini dibuat secara otomatis oleh Sistem Informasi Gween Salon.
    </div>

</body>
</html>
