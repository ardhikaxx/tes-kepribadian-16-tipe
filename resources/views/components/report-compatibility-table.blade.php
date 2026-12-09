@props(['matrix' => []])

<div class="table-responsive mt-3">
    <table class="table align-middle mb-0" style="border-color: var(--border-subtle);">
        <thead class="small text-secondary" style="background-color: var(--surface-soft);">
            <tr>
                <th style="width: 110px;">Pasangan</th>
                <th style="width: 185px;">Tingkat Kecocokan</th>
                <th>Dinamika Hubungan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($matrix as $row)
                @php
                    $level = $row['compatibility_level'] ?? '';
                    $badgeStyle = match ($level) {
                        'Sangat Selaras' => 'background-color: #D9F5F2; color: #0B5A53;',
                        'Saling Melengkapi' => 'background-color: #EDE8FE; color: #3B2A8C;',
                        'Dinamis & Bertumbuh' => 'background-color: #FFF1CC; color: #7A5600;',
                        default => 'background-color: #FFE2EF; color: #8A1F52;',
                    };
                @endphp
                <tr>
                    <td>
                        <div class="fw-bold">{{ $row['partner_type_code'] ?? '' }}</div>
                        <div class="small text-secondary">{{ $row['partner_nickname'] ?? '' }}</div>
                    </td>
                    <td>
                        <span class="badge rounded-pill px-3 py-2 fw-semibold" style="{{ $badgeStyle }}">{{ $level }}</span>
                    </td>
                    <td class="small text-secondary">{{ $row['compatibility_note'] ?? '' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
