{{-- One label/value row inside a detail card. Params: $label, $value, optional $accent --}}
<tr>
    <td style="padding:11px 0;border-bottom:1px solid rgba(0,0,0,0.06);font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif;font-size:14px;color:#5b6070;">{{ $label }}</td>
    <td align="right" style="padding:11px 0;border-bottom:1px solid rgba(0,0,0,0.06);font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif;font-size:14px;font-weight:600;color:{{ $accent ?? '#171a26' }};">{!! $value !!}</td>
</tr>
