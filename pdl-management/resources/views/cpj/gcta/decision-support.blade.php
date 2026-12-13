<div style="border:1px solid #cbd5e1;padding:20px;border-radius:8px;margin-top:24px;">

    <h3>GCTA Decision Support</h3>

    <p>
        Automated checking of recorded computation information.
    </p>

    <table>

        <thead>

            <tr>
                <th>Allowance</th>
                <th>Recorded Days</th>
                <th>Verified Days</th>
            </tr>

        </thead>

        <tbody>

            <tr>
                <td>CPI</td>
                <td>{{ $analysis['recorded_cpi'] }}</td>
                <td>{{ $analysis['verified_cpi'] }}</td>
            </tr>

            <tr>
                <td>GCTA</td>
                <td>{{ $analysis['recorded_gcta'] }}</td>
                <td>{{ $analysis['verified_gcta'] }}</td>
            </tr>

            <tr>
                <td>TASTM</td>
                <td>{{ $analysis['recorded_tastm'] }}</td>
                <td>{{ $analysis['verified_tastm'] }}</td>
            </tr>

        </tbody>

    </table>

    <p>

        <strong>Pending Allowances:</strong>

        {{ $analysis['pending_count'] }}

    </p>

    <p>

        <strong>Detected Issues:</strong>

        {{ $analysis['warning_count'] }}

    </p>

    @if(count($analysis['warnings']) > 0)

        <div style="background:#fef3c7;padding:15px;border-radius:6px;">

            <strong>Requires Further Verification</strong>

            <ul>

                @foreach($analysis['warnings'] as $warning)

                    <li>{{ $warning }}</li>

                @endforeach

            </ul>

        </div>

    @else

        <div style="background:#dcfce7;padding:15px;border-radius:6px;">

            <strong>Ready for Administrative Review</strong>

            <p>
                No issues were detected by the currently
                implemented validation rules.
            </p>

        </div>

    @endif

    <p style="font-size:13px;color:#64748b;">

        This automated assessment does not establish legal
        eligibility, grant time allowances or authorize release.

    </p>

</div>
