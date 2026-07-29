@extends('admin.layout.main')
@php
    $isUsdt = in_array(strtolower($data->pay_mode ?? ''), ['usdttrc20', 'usdt-trc20', 'usdt'], true);
    $pageTitle = $isUsdt ? 'USDT (TRC20) Deposit Request Review' : 'Bank Wire Deposit Request Review';
@endphp
@section('title', $pageTitle)
@section('main-container')

<div class="app-content content">
    <div class="content-wrapper">
      <div class="content-header row">
        <div class="content-header-left col-md-8 col-12 mb-2 breadcrumb-new">
          <h3 class="content-header-title mb-0 d-inline-block">{{ $pageTitle }}</h3>
        </div>
      </div>

      <div class="content-body">
        @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif
        @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
        @endif

        <section id="basic-form-layouts">
          <div class="row">
              <div class="col-md-10 mx-auto">
                  <div class="card">
                      <div class="card-header border-bottom">
                          <h4 class="card-title">
                              @if($isUsdt)
                                  <span class="badge badge-primary">USDT TRC-20</span> Deposit Review
                              @else
                                  <span class="badge badge-info">Bank Wire</span> Deposit Review
                              @endif
                          </h4>
                      </div>
                      
                      <div class="card-content collapse show">
                          <div class="card-body">

                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <tbody>
                                        <tr>
                                            <th>User Name:</th>
                                            <td><strong>{{ $data->name ?? ($user->name ?? 'User #' . $data->user_id) }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th>Deposit Amount:</th>
                                            <td><span class="text-success h4 font-weight-bold">{{ $data->amount }} {{ $isUsdt ? 'USDT' : 'USD' }}</span></td>
                                        </tr>
                                        <tr>
                                            <th>Payment Method:</th>
                                            <td><span class="badge badge-pill badge-primary">{{ strtoupper($data->pay_mode ?: 'USDT') }}</span></td>
                                        </tr>
                                        <tr>
                                            <th>Transaction ID / Hash:</th>
                                            <td>
                                                <code style="font-size:14px;" id="txid-val">{{ $data->transaction_id }}</code>
                                                @if(!empty($data->transaction_id))
                                                    <button type="button" class="btn btn-sm btn-outline-secondary ml-2" onclick="navigator.clipboard.writeText('{{ $data->transaction_id }}'); alert('TxID copied to clipboard!');">Copy TxID</button>
                                                @endif
                                            </td>
                                        </tr>
                                        @if(!$isUsdt && $data->bank_name)
                                        <tr>
                                            <th>Bank Name:</th>
                                            <td>{{ $data->bank_name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Account Number:</th>
                                            <td>{{ $data->acc_number }}</td>
                                        </tr>
                                        @endif
                                        @if ($data->notes)
                                        <tr>
                                            <th>User Notes:</th>
                                            <td>{{ $data->notes }}</td>
                                        </tr>
                                        @endif
                                        <tr>
                                            <th>Submission Date:</th>
                                            <td>{{ $data->created_at }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            @if($isUsdt && !empty($data->transaction_id))
                            <!-- TRON On-Chain Verification Section -->
                            <div class="mt-4 p-3 border rounded style-verification-box" style="background-color: #f8f9fa; border: 1px solid #07128f !important;">
                                <h5 class="font-weight-bold text-primary mb-2">
                                    <i class="ft-shield"></i> TRON Network On-Chain Verification
                                </h5>
                                <p class="text-muted small">Verify this TxID directly on the TRON blockchain using TRON API & Tronscan Explorer.</p>
                                
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                    <button type="button" id="btn-verify-tron" class="btn btn-info mr-2">
                                        <i class="ft-refresh-cw"></i> Verify with TRON API
                                    </button>
                                    <a href="https://tronscan.org/#/transaction/{{ $data->transaction_id }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary">
                                        <i class="ft-external-link"></i> View on Tronscan Explorer ↗
                                    </a>
                                </div>

                                <div id="tron-verify-result" class="alert alert-secondary d-none" role="alert">
                                    <!-- Dynamic API status loaded here -->
                                </div>
                            </div>
                            @endif

                            @if($data->img)
                            <div class="mt-4 text-center">
                                <h5><strong>Proof of Deposit:</strong></h5>
                                <a href="{{ asset($data->img) }}" target="_blank">
                                    <img src="{{ asset($data->img) }}" class="img-fluid img-thumbnail" style="max-height: 400px;" alt="Deposit Proof">
                                </a>
                            </div>
                            @endif

                            <div class="form-actions text-center mt-4">
                                <a href="/app_depo/{{$data->id}}" class="btn btn-success btn-lg px-4 mr-3" onclick="return confirm('Approve deposit and credit {{ $data->amount }} {{ $isUsdt ? 'USDT' : 'USD' }} to user balance?');">
                                    <i class="ft-check"></i> Approve Deposit
                                </a>
                                <a href="/bw_reject/{{$data->id}}" class="btn btn-danger btn-lg px-4" onclick="return confirm('Reject this deposit request? An email alert will be dispatched to the user.');">
                                    <i class="ft-x"></i> Reject Deposit
                                </a>
                            </div>

                          </div>
                      </div>
                  </div>
              </div>
          </div>
        </section>
      </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const verifyBtn = document.getElementById('btn-verify-tron');
    const resultBox = document.getElementById('tron-verify-result');
    const txid = '{{ $data->transaction_id }}';

    if (verifyBtn && txid) {
        verifyBtn.addEventListener('click', function () {
            verifyBtn.disabled = true;
            verifyBtn.innerHTML = '<i class="ft-loader spinner"></i> Querying TRON Blockchain…';
            resultBox.classList.remove('d-none', 'alert-success', 'alert-danger', 'alert-info');
            resultBox.classList.add('alert-info');
            resultBox.innerHTML = 'Connecting to TRON Grid API…';

            fetch('/admin/verify_usdt_tron', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ txid: txid })
            })
            .then(res => res.json())
            .then(data => {
                verifyBtn.disabled = false;
                verifyBtn.innerHTML = '<i class="ft-refresh-cw"></i> Re-Verify with TRON API';
                resultBox.classList.remove('alert-info');
                
                if (data.success) {
                    resultBox.classList.add('alert-success');
                    resultBox.innerHTML = '<strong>' + data.message + '</strong><br><a href="' + data.tronscan_url + '" target="_blank" class="alert-link">Open Full Contract Receipt on Tronscan ↗</a>';
                } else {
                    resultBox.classList.add('alert-danger');
                    resultBox.innerHTML = '<strong>Verification Error:</strong> ' + data.message;
                }
            })
            .catch(err => {
                verifyBtn.disabled = false;
                verifyBtn.innerHTML = '<i class="ft-refresh-cw"></i> Verify with TRON API';
                resultBox.classList.remove('alert-info');
                resultBox.classList.add('alert-warning');
                resultBox.innerHTML = '<strong>Network Notice:</strong> Could not complete automatic API check. Click <strong><a href="https://tronscan.org/#/transaction/' + txid + '" target="_blank">View on Tronscan Explorer ↗</a></strong> to view live contract results.';
            });
        });
    }
});
</script>
@endsection