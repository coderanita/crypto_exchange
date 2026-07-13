@php
  use App\Models\Wallet;
 
  use App\Models\User;
  
@endphp

@extends('admin.layout.main')
@section('title', 'Users')
@section('main-container')
<div class="app-content content">
    <div class="content-wrapper">
      
      <div class="content-detached content-right">
       
  <div class="col-12">
    <!-- resources/views/user/index.blade.php -->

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
      <div class="card">
          <div class="card-head">
              <div class="card-header">
                  <h4 class="card-title">All Users</h4>
                  <a class="heading-elements-toggle"><i class="ft-ellipsis-h font-medium-3"></i></a>
                  <div class="heading-elements">
                      
                      <a href="/add_user" class="btn btn-primary btn-sm"><i class="ft-plus white"></i> Add User</a>
                      {{-- <span class="dropdown">
                          <button id="btnSearchDrop1" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" class="btn btn-warning dropdown-toggle dropdown-menu-right btn-sm"><i class="ft-download-cloud white"></i></button>
                          <span aria-labelledby="btnSearchDrop1" class="dropdown-menu mt-1 dropdown-menu-right">
                              <a href="#" class="dropdown-item"><i class="ft-upload"></i> Import</a>
                              <a href="#" class="dropdown-item"><i class="ft-download"></i> Export</a>
                              <a href="#" class="dropdown-item"><i class="ft-shuffle"></i> Find Duplicate</a>
                          </span>
                      </span> --}}
                      
                  </div>
              </div>
          </div>
          
          
          <div class="card-header">
   
    <input type="text" id="search" class="form-control" placeholder="Search by name">
    <a class="heading-elements-toggle"><i class="ft-ellipsis-h font-medium-3"></i></a>
    <div class="heading-elements">
        <a href="/add_user" class="btn btn-primary btn-sm"><i class="ft-plus white"></i> Add User</a>
    </div>
</div>


          <div class="card-content">
              <div class="card-body">
                  <!-- Task List table -->
                  <div class="table-responsive">
                      <table id="users-contacts" class="table table-white-space table-bordered row-grouping display no-wrap icheck table-middle" >
                          <thead>
                              <tr>
                                  <th>User Id</th>
                                  <th>Name</th>
                                  <th>Email</th>
                                  <th>Current Balance</th>
                                  <th>Status</th>
                                  <th>Verification</th>
                                 
                                  <th>Actions</th>
                              </tr>
                          </thead>
                          <tbody style="padding-bottom:200px"  id="user-list"> 
                            @foreach ($users as $user)
                            <tr>
                              <td>{{ $user->user_id }}</td>
                              <td>
                                <div class="media">
                                  @if (!empty($user->photo))
                                    <div class="media-left pr-1">
                                      <span class="avatar avatar-sm avatar-online rounded-circle">
                                        <img src="{{ asset($user->photo) }}" width="40px" height="40px" alt="avatar">
                                        <i></i>
                                      </span>
                                    </div>
                                  @else
                                    <div class="media-left pr-1">
                                      <span class="avatar avatar-sm avatar-online rounded-circle">
                                        <img src="{{ asset('default/man.png') }}" width="40px" height="40px" alt="avatar">
                                        <i></i>
                                      </span>
                                    </div>
                                  @endif
                                  <div class="media-body media-middle">{{ $user->name }}</div>
                                </div>
                              </td>
                              <td class="text-center">
                                {{ $user->email }}
                              </td>
                              <td class="text-center">
                                ${{ number_format($user->btc_fund + $user->eth_fund + $user->usdt_fund) }}
                              </td>
                              <td>
                                @if ($user->status == 'Active')
                                  <span style="color: green">{{ $user->status }}</span>
                                @else
                                  <span style="color:red">{{ $user->status }}</span>
                                @endif
                              </td>
                              <td>
                                @if((int) $user->id_status === 1 || (int) $user->add_status === 1)
                                  <a href="/veiw_user/{{ $user->id }}" class="inline-flex flex-col gap-1 rounded-lg border border-warning/30 bg-warning/10 px-3 py-2 text-xs font-semibold text-warning">
                                    <span>Review required</span>
                                    <span class="font-normal text-muted">
                                      @if((int) $user->id_status === 1) Identity @endif
                                      @if((int) $user->id_status === 1 && (int) $user->add_status === 1) + @endif
                                      @if((int) $user->add_status === 1) Address @endif
                                    </span>
                                  </a>
                                @elseif($user->isKycVerified())
                                  <span class="badge-positive">Verified</span>
                                @elseif((int) $user->id_status === 3 || (int) $user->add_status === 3)
                                  <span class="badge-negative">Rejected</span>
                                @else
                                  <span class="badge-muted">Not submitted</span>
                                @endif
                              </td>
                              <td>
                                <span class="dropdown">
                                  <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" class="btn btn-primary dropdown-toggle dropdown-menu-right">
                                    <i class="ft-settings"></i>
                                  </button>
                                  <span aria-labelledby="btnSearchDrop2" class="dropdown-menu mt-1 dropdown-menu-right">
                                    <a href="/veiw_user/{{ $user->id }}" class="dropdown-item"><i class="ft-edit-2 success"></i> Manage</a>
                                    <a href="javascript:void(0)" class="dropdown-item" data-toggle="modal" data-target="#fundsModal-{{ $user->user_id }}">
                                      <i class="ft-plus-circle primary"></i> Funds
                                    </a>
                                    @if ($user->status == 'Suspended')
                                      <a href="/activate_user/{{ $user->id }}" class="dropdown-item"><i class="ft-heart success"></i> Activate</a>
                                    @else
                                      <a href="/block_suspend/{{ $user->id }}" class="dropdown-item"><i class="ft-alert-octagon danger"></i> Block</a>
                                    @endif
                                    <a href="javascript:void(0)" class="dropdown-item" onclick="confirmDelete('{{ $user->id }}')">
                                      <i class="ft-trash-2 danger"></i> Delete
                                  </a>
                                  
                                  <script>
                                      function confirmDelete(userId) {
                                          if (confirm('Are you sure you want to delete this user?')) {
                                              window.location.href = '/delete_user/' + userId;
                                          }
                                      }
                                  </script>
                                  </span>
                                </span>
                              </td>
                            </tr>
                          
                            @php $wallets = $user->wallets; @endphp
                          
                            <!-- Modal for each user -->
                            <div class="modal fade" id="fundsModal-{{ $user->user_id }}" tabindex="-1" role="dialog" aria-labelledby="fundsModalLabel-{{ $user->user_id }}" aria-hidden="true">
                              <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="fundsModalLabel-{{ $user->user_id }}">Add funds to user wallet</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <div class="modal-body">
                                    <form action="/update_funds/{{ $user->id }}" method="POST">
                                      @csrf
                                      
                                      <div class="row">
                                        <div class="col-md-6">
                                          {{-- Loop through wallet data --}}
                                          @if ($wallets->isEmpty())
                                          <h5 style="color: red">This user has no wallet.</h5>
                                        @else
                                          @foreach ($wallets as $wallet)
                                            @if (strtolower($wallet->currency) == 'btc')
                                              <div class="form-group">
                                                <label for="btc_fund">BTC Funds (USD):<br>
                                                  <span style="font-size:10px"> (Enter Amount In BTC Form Ex- 0.001)</span></label>
                                                <input class="form-control border-primary" type="text" value="" id="btc_fund" name="btc_fund">
                                              </div>
                                            @elseif (strtolower($wallet->currency) == 'eth')
                                              <div class="form-group">
                                                <label for="eth_fund">ETH Funds (USD):</label>
                                                <input class="form-control border-primary" type="text" value="" id="eth_fund" name="eth_fund">
                                              </div>
                                            @elseif (strtolower($wallet->currency) == 'usdttrc20')
                                              <div class="form-group">
                                                <label for="usdt_fund">USDT Funds (USD):</label>
                                                <input class="form-control border-primary" type="text" value="" id="usdt_fund" name="usdt_fund">
                                              </div>
                                            @endif
                                          @endforeach
                                        @endif
                                        </div>
                                      </div>
                                      <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">Update Funds</button>
                                      </div>
                                    </form>
                                  </div>
                                </div>
                              </div>
                            </div>
                          @endforeach
                            
                          </tbody>
                         
                      </table>
                     
                  </div>
                  <nav aria-label="Page navigation" class="my-4">
                    <ul class="pagination justify-content-center">
                        {{ $users->links('pagination::bootstrap-4') }}
                    </ul>
                </nav>
              </div>
             
            
          </div>
      </div>
  </div>
</section>
        </div>
      </div>

    </div>
  </div>








<script>
document.getElementById('search').addEventListener('input', function() {
    const searchTerm = this.value;

    fetch(`{{ route('search.users') }}?search=${searchTerm}`)
        .then(response => response.json())
        .then(data => {
            const userList = document.getElementById('user-list');
            userList.innerHTML = ''; // Clear the current user list

             
             data.users.data.forEach(user => {
    let verificationStatus = '<span class="badge-muted">Not submitted</span>';
    if (Number(user.id_status) === 1 || Number(user.add_status) === 1) {
        let pendingChecks = [];
        if (Number(user.id_status) === 1) pendingChecks.push('Identity');
        if (Number(user.add_status) === 1) pendingChecks.push('Address');
        verificationStatus = `<a href="/veiw_user/${user.id}" class="inline-flex flex-col gap-1 rounded-lg border border-warning/30 bg-warning/10 px-3 py-2 text-xs font-semibold text-warning"><span>Review required</span><span class="font-normal text-muted">${pendingChecks.join(' + ')}</span></a>`;
    } else if (Number(user.id_status) === 2 && Number(user.add_status) === 2) {
        verificationStatus = '<span class="badge-positive">Verified</span>';
    } else if (Number(user.id_status) === 3 || Number(user.add_status) === 3) {
        verificationStatus = '<span class="badge-negative">Rejected</span>';
    }

    let walletFields = '';
    if (user.wallets.length > 0) {
        user.wallets.forEach(wallet => {
            if (wallet.currency.toLowerCase() === 'btc') {
                walletFields += `
                    <div class="form-group">
                        <label for="btc_fund">BTC Funds (USD):</label>
                        <input class="form-control border-primary" type="text" value="" id="btc_fund" name="btc_fund">
                    </div>`;
            } else if (wallet.currency.toLowerCase() === 'eth') {
                walletFields += `
                    <div class="form-group">
                        <label for="eth_fund">ETH Funds (USD):</label>
                        <input class="form-control border-primary" type="text" value="" id="eth_fund" name="eth_fund">
                    </div>`;
            } else if (wallet.currency.toLowerCase() === 'usdttrc20') {
                walletFields += `
                    <div class="form-group">
                        <label for="usdt_fund">USDT Funds (USD):</label>
                        <input class="form-control border-primary" type="text" value="" id="usdt_fund" name="usdt_fund">
                    </div>`;
            }
        });
    } else {
        walletFields = '<h5 style="color: red">This user has no wallet.</h5>';
    }

    const row = `
        <tr style = 'height:200px'>
            <td>${user.user_id}</td>
            <td>${user.name}</td>
            <td>${user.email}</td>
<td>$${Number(user.btc_fund) + Number(user.eth_fund) + Number(user.usdt_fund)}</td>
            <td>${user.status}</td>
            <td>${verificationStatus}</td>
          
            <td>
                <span class="dropdown">
                  <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" class="btn btn-primary dropdown-toggle dropdown-menu-right">
                    <i class="ft-settings"></i>
                  </button>
                  <span aria-labelledby="btnSearchDrop2" class="dropdown-menu mt-1 dropdown-menu-right">
                    <a href="/veiw_user/${user.id}" class="dropdown-item"><i class="ft-edit-2 success"></i> Manage</a>
                    <a href="javascript:void(0)" class="dropdown-item" data-toggle="modal" data-target="#fundsModal-${user.user_id}">
                      <i class="ft-plus-circle primary"></i> Funds
                    </a>
                    <a href="/activate_user/${user.id}" class="dropdown-item"><i class="ft-heart success"></i> Activate</a>
                    <a href="javascript:void(0)" class="dropdown-item" onclick="confirmDelete('${user.id}')">
                      <i class="ft-trash-2 danger"></i> Delete
                    </a>
                  </span>
                </span>
            </td>
        </tr>

        <!-- Modal for each user -->
        <div class="modal fade" id="fundsModal-${user.user_id}" tabindex="-1" role="dialog" aria-labelledby="fundsModalLabel-${user.user_id}" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="fundsModalLabel-${user.user_id}">Add funds to user wallet</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <form action="/update_funds/${user.id}" method="POST">
                 <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').content}">
                  <div class="row">
                    <div class="col-md-6">
                      ${walletFields}
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update Funds</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
    `;
    
    // Append the row to the table
    document.getElementById('user-list').insertAdjacentHTML('beforeend', row);

            });
        })
        .catch(error => console.error('Error:', error));
});
</script>


 <script>
                                      function confirmDelete(userId) {
                                          if (confirm('Are you sure you want to delete this user?')) {
                                              window.location.href = '/delete_user/' + userId;
                                          }
                                      }
                                  </script>
  

  


@endsection
