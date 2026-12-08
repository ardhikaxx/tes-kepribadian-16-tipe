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
                        'Sangat Selaras' => 'background-color: #E4EFE7; color: #1E4635;',
                        'Saling Melengkapi' => 'background-color: #E2EEF0; color: #24505C;',
                        'Dinamis & Bertumbuh' => 'background-color: #FDF1EA; color: #995430;',
                        default => 'background-color: #ECE8F5; color: #4E4570;',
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
