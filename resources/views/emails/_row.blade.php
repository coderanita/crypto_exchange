{{-- One label/value row inside a detail card. Params: $label, $value, optional $accent --}}
<tr>
    <td style="padding:11px 0;border-bottom:1px solid rgba(255,255,255,0.06);font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif;font-size:14px;color:#9aa0b4;">{{ $label }}</td>
    <td align="right" style="padding:11px 0;border-bottom:1px solid rgba(255,255,255,0.06);font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif;font-size:14px;font-weight:600;color:{{ $accent ?? '#e7e9ef' }};">{!! $value !!}</td>
</tr>
