
@php

    use App\Models\Transaction;
    use Carbon\Carbon;

    $admin_amount = Transaction::where('user_id', $u_info->user_id)->where('subject', 'Admin Fund Add')->sum('amount');

    $real_amount = Transaction::where('user_id', $u_info->user_id)->where('subject', 'Funds Deposit')->sum('amount');

    $fund_transfer = Transaction::where('user_id', $u_info->user_id)->where('subject', 'Fund Transfer')->sum('amount');

 


    $btcPrice = app(\App\Services\CryptoPriceService::class)->cached();

        $btcFundInUsd = $u_info->btc_fund * $btcPrice;


@endphp

@extends('admin.layout.main')
@section('title', 'User Details')
@section('main-container')


<div class="app-content content">
    <div class="content-wrapper">
      <div class="content-header row">
        <div class="content-header-left col-md-8 col-12 mb-2 breadcrumb-new">
          <h3 class="content-header-title mb-0 d-inline-block">User Details</h3>
          
        </div>
        
      </div>
      <div class="content-body"><!-- Basic form layout section start -->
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

        @php
            $verificationStates = [
                0 => ['Not submitted', 'badge-muted'],
                1 => ['Under review', 'badge-warning'],
                2 => ['Verified', 'badge-positive'],
                3 => ['Rejected', 'badge-negative'],
            ];
            $identityState = $verificationStates[(int) $u_info->id_status] ?? $verificationStates[0];
            $addressState = $verificationStates[(int) $u_info->add_status] ?? $verificationStates[0];
            $fullyVerified = $u_info->isKycVerified();
        @endphp

        <div class="mb-6 overflow-hidden rounded-2xl border border-line bg-surface-solid shadow-card">
            <div class="h-1 {{ $fullyVerified ? 'bg-positive' : 'bg-brand-gradient' }}"></div>
            <div class="flex flex-col gap-3 border-b border-line p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-xl font-bold text-content">Verification review</h2>
                        <span class="{{ $fullyVerified ? 'badge-positive' : 'badge-warning' }}">{{ $fullyVerified ? 'Fully verified' : 'Verification incomplete' }}</span>
                    </div>
                    <p class="mt-1 text-sm text-muted">Review identity and address documents. Email verification is completed during signup.</p>
                </div>
                <p class="text-sm font-semibold {{ $fullyVerified ? 'text-positive' : 'text-warning' }}">{{ $fullyVerified ? 'Transfers enabled' : 'Transfers locked' }}</p>
            </div>

            <div class="grid gap-5 p-5 lg:grid-cols-2">
                <section class="rounded-2xl border border-line bg-bg-elev p-5">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="font-semibold text-content">Identity verification</h3>
                        <span class="{{ $identityState[1] }}">{{ $identityState[0] }}</span>
                    </div>
                    @if($kyc)
                        <dl class="mt-4 grid grid-cols-2 gap-3 text-sm">
                            <div><dt class="text-xs text-muted">Legal name</dt><dd class="mt-1 font-medium text-content">{{ $kyc->name }}</dd></div>
                            <div><dt class="text-xs text-muted">Nationality</dt><dd class="mt-1 font-medium text-content">{{ $kyc->nationality }}</dd></div>
                            <div><dt class="text-xs text-muted">Document type</dt><dd class="mt-1 font-medium text-content">{{ $kyc->id_type }}</dd></div>
                            <div><dt class="text-xs text-muted">Document number</dt><dd class="mt-1 font-medium text-content">{{ $kyc->id_no ?: '—' }}</dd></div>
                        </dl>
                    @endif
                    <div class="mt-4 rounded-xl border border-line bg-surface p-3">
                        @if($u_info->id_proof)
                            @if(strtolower(pathinfo($u_info->id_proof, PATHINFO_EXTENSION)) === 'pdf')
                                <a href="{{ asset($u_info->id_proof) }}" target="_blank" rel="noopener" class="btn-outline w-full">Open identity PDF</a>
                            @else
                                <a href="{{ asset($u_info->id_proof) }}" target="_blank" rel="noopener"><img src="{{ asset($u_info->id_proof) }}" alt="Identity document for {{ $u_info->name }}" class="max-h-64 w-full rounded-lg object-contain"></a>
                            @endif
                        @else
                            <p class="py-8 text-center text-sm text-muted">No identity document submitted.</p>
                        @endif
                    </div>
                    @if((int) $u_info->id_status === 1)
                        <div class="mt-4 grid grid-cols-2 gap-3">
                            <form action="/id_reject/{{ $u_info->id }}" method="POST">@csrf<button type="submit" class="btn w-full bg-negative/10 text-negative hover:bg-negative/20">Reject</button></form>
                            <form action="/id_approve/{{ $u_info->id }}" method="POST">@csrf<button type="submit" class="btn-primary w-full">Approve</button></form>
                        </div>
                    @endif
                </section>

                <section class="rounded-2xl border border-line bg-bg-elev p-5">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="font-semibold text-content">Address verification</h3>
                        <span class="{{ $addressState[1] }}">{{ $addressState[0] }}</span>
                    </div>
                    @if($kyc && $kyc->address)
                        <dl class="mt-4 grid grid-cols-2 gap-3 text-sm">
                            <div class="col-span-2"><dt class="text-xs text-muted">Street address</dt><dd class="mt-1 font-medium text-content">{{ $kyc->address }}</dd></div>
                            <div><dt class="text-xs text-muted">City / state</dt><dd class="mt-1 font-medium text-content">{{ $kyc->city }}, {{ $kyc->state }}</dd></div>
                            <div><dt class="text-xs text-muted">Postal code</dt><dd class="mt-1 font-medium text-content">{{ $kyc->code }}</dd></div>
                            <div><dt class="text-xs text-muted">Country</dt><dd class="mt-1 font-medium text-content">{{ $kyc->adrs_country }}</dd></div>
                            <div><dt class="text-xs text-muted">Nationality</dt><dd class="mt-1 font-medium text-content">{{ $kyc->adrs_nationality }}</dd></div>
                        </dl>
                    @endif
                    <div class="mt-4 rounded-xl border border-line bg-surface p-3">
                        @if($u_info->address_proof)
                            @if(strtolower(pathinfo($u_info->address_proof, PATHINFO_EXTENSION)) === 'pdf')
                                <a href="{{ asset($u_info->address_proof) }}" target="_blank" rel="noopener" class="btn-outline w-full">Open address PDF</a>
                            @else
                                <a href="{{ asset($u_info->address_proof) }}" target="_blank" rel="noopener"><img src="{{ asset($u_info->address_proof) }}" alt="Address document for {{ $u_info->name }}" class="max-h-64 w-full rounded-lg object-contain"></a>
                            @endif
                        @else
                            <p class="py-8 text-center text-sm text-muted">No address document submitted.</p>
                        @endif
                    </div>
                    @if((int) $u_info->add_status === 1)
                        <div class="mt-4 grid grid-cols-2 gap-3">
                            <form action="/address_reject/{{ $u_info->id }}" method="POST">@csrf<button type="submit" class="btn w-full bg-negative/10 text-negative hover:bg-negative/20">Reject</button></form>
                            <form action="/address_approve/{{ $u_info->id }}" method="POST">@csrf<button type="submit" class="btn-primary w-full">Approve</button></form>
                        </div>
                    @endif
                </section>
            </div>
        </div>
<section id="basic-form-layouts">
  <div class="row match-height">

   
  
      <div class="col-md-6">
          <div class="card">
             
              <div class="card-content collapse show">
                  <div class="card-body">
                      
                    <form class="form form-horizontal" action="/edit_user/{{ $u_info->id }}" method="post" enctype="multipart/form-data">
                        {{ csrf_field() }}
                        <div class="form-body">
                            <h4 class="form-section"><i class="ft-clipboard"></i> Details</h4>
                            <div class="form-group">
                                <label for="name">Full Name</label>
                                <input type="text" id="name" class="form-control" value="{{ $u_info->name }}"  name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" class="form-control" value="{{ $u_info->email }}"  name="email" required>
                            </div>
                            <div class="form-group">
                                <label for="username">User ID</label>
                                <input type="text" id="username" class="form-control" value="{{ $u_info->user_id }}"  name="user_id" readonly required>
                            </div>
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="text" id="password" class="form-control" value="{{ $u_info->password }}"  name="password" required>
                            </div>
                         
                            
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select id="status" name="status" class="form-control">
                                    <option value="Active" {{ $u_info->status == 'Active' ? 'selected' : '' }}>Active</option>

                                    <option value="Suspended" {{ $u_info->status == 'Suspended' ? 'selected' : '' }}>Suspended</option>
                                </select>
                            </div>
                           
                            {{-- <div class="form-group">
                                <label for="auto_withdraw">Auto-Withdrawal Enabled</label>
                                <select id="auto_withdraw" name="auto_withdraw" class="form-control">
                                    <option value="No" {{ $u_info->auto_withdraw == 'No' ? 'selected' : '' }}>No</option>
                                    <option value="Yes" {{ $u_info->auto_withdraw == 'Yes' ? 'selected' : '' }}>Yes</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="pay_earning">Pay Earnings Automatically</label>
                                <select id="pay_earning" name="pay_earning" class="form-control">
                                    <option value="No" {{ $u_info->pay_earning == 'No' ? 'selected' : '' }}>No</option>
                                    <option value="Yes" {{ $u_info->pay_earning == 'Yes' ? 'selected' : '' }}>Yes</option>
                                </select>
                            </div> --}}
                            
                            <div class="form-group">
                                <label for="max_withdraw">Country</label>
                                <input type="text" id="max_withdraw" class="form-control" name="country" value="{{ $u_info->country }}"  >
                            </div>

                            <div class="form-group">
                                <label for="max_withdraw">Phone</label>
                                <input type="text" id="max_withdraw" class="form-control" name="phone" value="{{ $u_info->phone }}"  >
                            </div>

                            <div class="form-group">
                                <label for="max_withdraw">DOB</label>
                                <input type="text" id="max_withdraw" class="form-control" name="dob" value="{{ $u_info->dob }}"  >
                            </div>

                            <div class="form-group">
                                <label for="admin_note">Admin Note</label>
                                <textarea id="admin_note" rows="5" class="form-control" name="admin_note"  required>
                                    {{ $u_info->admin_note }}
                                </textarea>
                            </div>
                           
                        </div>
                    
                        <div class="form-actions text-center">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-check-square-o"></i> Update Now
                            </button>
                        </div>
                    </form>
                      
                  </div>
              </div>
          </div>
      </div>

      <div class="col-md-6">
        <div class="form-group">
            <label for="max_withdraw">Wallet Balance</label>
            <input type="text" id="max_withdraw" class="form-control" name="country" value="Total Balance: {{ number_format($btcFundInUsd + $u_info->eth_fund  + $u_info->usdt_fund) }} USDT" readonly >
        </div>

        <br>
        <div class="form-group">
            <label for="max_withdraw">Admin Added Amount</label>
            @php
                
            @endphp
            <input type="text" id="max_withdraw" class="form-control" name="country" value="Total Balance: {{ number_format( $admin_amount) }} USDT" readonly >
        </div>
        <br>
        <div class="form-group">
            <label for="max_withdraw">Real Deposit Amount</label>
            <input type="text" id="max_withdraw" class="form-control" name="country" value="Total Balance: {{ number_format($real_amount) }} USDT" readonly >
        </div>
        <br>
        <div class="form-group">
            <label for="max_withdraw">Transfered Fund Amount</label>
            <input type="text" id="max_withdraw" class="form-control" name="country" value="Total Balance: {{ number_format($fund_transfer) }} USDT" readonly >
        </div>
        <hr>
        <?php
                                            
        use App\Models\Wallet;                             
                                            
        // Assuming you have access to the user ID
        $userId = $u_info->user_id; // Adjust this line as necessary
        
        // Fetch wallets for the user
        $wallets = Wallet::where('user_id', $userId)->get();
        
        // Prepare wallet data for easy access
        $walletData = [
            'btc' => $wallets->where('currency', 'btc')->first(),
            'eth' => $wallets->where('currency', 'eth')->first(),
            'usdt' => $wallets->where('currency', 'usdttrc20')->first(),
        ];
        
        ?>
        <br>
        <div id="message" style="display: none; padding: 10px; border-radius: 5px;"></div>
        <br>
        <div class="form-group">
            <label for="status">Currency Wallet Generator</label>
            <select class="form-select input-group-text flex-grow-0" id="currency"
            name="currency">
            <?php if (!$walletData['btc']): ?>
            <option value="btc">Bitcoin</option>
            <?php endif; ?>

            <?php if (!$walletData['eth']): ?>
            <option value="eth">Ethereum</option>
            <?php endif; ?>

            <?php if (!$walletData['usdt']): ?>
            <option value="usdttrc20">USDT TRC20</option>
            <?php endif; ?>
        </select>
        </div>
        <br>
        <i id="loading_ani" class="fa fa-spinner fa-spin" style="display: none;"></i>
                                    <div id="generate_button_box">
                                    
                                    <a href="javascript:void(0)"
                                        class="btn btn-primary"
                                        id="generate-btn">
                                        
                                        Generate
                                    </a>
                                    </div>
      </div>

      <div class="col-md-12">
        <div class="card">
           
            <div class="card-content collapse show">
                <div class="card-body">
                    <h2>Generated BTC Wallets</h2>
                    
                    <div class="table-responsive">
                        <table class="table ">
                           
                            <tbody>

                                @if ($data)
                                    
                               
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                           
                                            <th>Currency</th>
                                            <th>Wallet Balance</th>
                                            <th>Address</th>
                                            <th>QR Code</th>
                                            <th>Created At</th>
                                            <th>Updated At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data as $wallet)
                                        <tr>
                                            
                                            <td>{{ strtoupper($wallet->currency) }}</td>
                                            
                                            <td>
                                                @if (strtolower($wallet->currency) == 'btc')
                                                    {{ number_format($btcFundInUsd ) }} USDT
                                                @elseif (strtolower($wallet->currency) == 'eth')
                                                    {{ number_format($u_info->eth_fund) }} USDT
                                                @elseif (strtolower($wallet->currency) == 'usdttrc20')
                                                    {{ number_format($u_info->usdt_fund) }} USDT
                                                @else
                                                    0.00 USDT
                                                @endif
                                            </td>

                                            <td>{{ $wallet->address }}</td>
                                            <td><img src="{{ $wallet->qr }}" alt="QR Code" width="100" height="100"></td>
                                            <td>{{ $wallet->created_at }}</td>
                                            <td>{{ $wallet->updated_at }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                
                                
                              

                                @endif

                            </tbody>
                        </table>
                    </div>
                  
                   
                </div>
            </div>
        </div>
    </div>

      <div class="col-md-12">
        <div class="card">
           
            <div class="card-content collapse show">
                <div class="card-body">
                    <h2>All Generated ETH And USDT Wallets</h2>
                    
                    <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                        <table class="table ">
                           
                            <tbody>

                                @if ($all_wallets)
                                    
                               
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                           
                                            <th>Currency</th>
                                         
                                            <th>Address</th>
                                            
                                            <th>Created At</th>
                                          
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($all_wallets as $wallet)
                                        <tr>
                                            
                                            <td>{{ strtoupper($wallet->currency) }}</td>
                                            
                                           

                                            <td>{{ $wallet->address }}</td>
                                         
                                            <td>{{ $wallet->created_at }}</td>
                                           
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                
                                
                              

                                @endif

                               
                            </tbody>
                        </table>
                    </div>
                  
                   
                </div>
            </div>
        </div>
    </div>
  </div>

  

</section>
<!-- // Basic form layout section end -->
      </div>
    </div>
  </div>  
  
  


  <script>
    document.getElementById('generate-btn').addEventListener('click', function() {
        console.log('Hello');

        // Show the loading spinner and hide the generate button
        const generateButton = document.getElementById("generate_button_box");
        generateButton.style.display = "none"; // Hide the button
        document.getElementById('loading_ani').style.display = 'inline-block';

        let currency = document.getElementById('currency').value;
        let user_id = '{{ $u_info->user_id }}'; // getting user ID from Blade

        // Define the route based on the currency
        let apiUrl = '';
        if (currency === 'btc') {
            // URL for BTC
            apiUrl = "{{ route('btc.generate.wallet') }}";
        
        } else {
            // Default or other currencies
            apiUrl = "{{ route('generate.wallet') }}";
        }

        // Send fetch request
        fetch(apiUrl, {
            method: "POST",
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}' // Laravel's CSRF token for security
            },
            body: JSON.stringify({
                currency: currency,
                user_id: user_id
            })
        })
        .then(response => response.json())
        .then(data => {
            // Hide the loading spinner before showing the alert
            document.getElementById('loading_ani').style.display = 'none';

            const messageContainer = document.getElementById("message");
            messageContainer.style.display = "block"; // Show message

            if (data.success) {
                // Success message styling
                messageContainer.style.backgroundColor = "#d4edda"; // Light green background
                messageContainer.style.color = "#155724"; // Dark green text
                messageContainer.innerHTML = "Wallet generated successfully!";
            } else {
                // Error message styling
                messageContainer.style.backgroundColor = "#f8d7da"; // Light red background
                messageContainer.style.color = "#721c24"; // Dark red text
                messageContainer.innerHTML = "Error generating wallet!";
            }
        })
        .catch(error => {
            // Hide the loading spinner in case of an error as well
            document.getElementById('loading_ani').style.display = 'none';
            alert("An error occurred while generating the wallet!");
            console.error('Error:', error);
        });
    });
</script>
@endsection
