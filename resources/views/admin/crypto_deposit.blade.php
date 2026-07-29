 
 @php
 use App\Models\User;

@endphp


@extends('admin.layout.main')
@section('title', 'Cryprto Deposit')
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

      <div class="card" >
          <div class="card-head">
              <div class="card-header">
                  <h4 class="card-title">All Real Crypto Deposit</h4>
                  
              </div>
          </div>

          <div class="card-header">
   
            <input type="text" id="search" class="form-control" placeholder="Search by address">
            <a class="heading-elements-toggle"><i class="ft-ellipsis-h font-medium-3"></i></a>
            <div class="heading-elements">
                <a href="/add_user" class="btn btn-primary btn-sm"><i class="ft-plus white"></i> Add User</a>
            </div>
        </div>

          <div class="card-content">
              <div class="card-body">
                  <!-- Task List table -->
                  <div class="table-responsive" style="padding-bottom:100px ">
                      <table id="users-contacts" class="table table-white-space table-bordered row-grouping display no-wrap icheck table-middle">
                          <thead>
                              <tr>
                                 
                                  <!--<th>User Id</th>-->
                                  <th>Name</th>
                                  <th>Amount</th>
                                  <th>Address</th>
                                  <th>Transaction Id</th>
                                  
                                  <th>Currency</th>
                                  <th>Date/Time</th>
                              </tr>
                          </thead>
                          <tbody  id="user-list">
                            @foreach ($datas as $data)
                              <tr>
                                  {{-- <td>{{ $data->user_id }}</td> --}}
                                 {{-- {{ $data->user_id }} --}}
                                 <td>
    {{ $data->user?->name ?? 'NULL' }}
</td>
                                  <td>{{ number_format($data->amount) }} USDT</td>
                                  <td>{{ $data->sent_from }}</td> 
                                  <td>{{ $data->tr_id }}</td>
                                  
                                  <td>{{ $data->currency }}</td> 
                                  <td>{{ $data->created_at }}</td> 
                                 
                                 
                                 
                              </tr>
                            @endforeach  
                          </tbody>
                         
                      </table>
                  </div>
                 
              </div>
          </div>
      </div>
  </div>

  <nav aria-label="Page navigation" class="my-4">
    <ul class="pagination justify-content-center">
        {{ $datas->links('pagination::bootstrap-4') }}
    </ul>
</nav>

</section>
        </div>
      </div>

    </div>
  </div>

  <script>
    document.getElementById('search').addEventListener('input', function() {
        const searchTerm = this.value;
    
        fetch(`{{ route('search.deposit') }}?search=${searchTerm}`)
            .then(response => response.json())
            .then(data => {
                const userList = document.getElementById('user-list');
                userList.innerHTML = ''; // Clear the current user list
    
                // Populate the user list with the new data
                data.users.data.forEach(user => {
                    const formattedAmount = parseFloat(user.amount).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                    const row = `
                       <tr>
            <td>${user.user_name}</td>
            <td>$${formattedAmount}</td>
            <td>${user.sent_from}</td>
            <td>${user.tr_id}</td>
          
            <td>${user.currency}</td>
            <td>${user.created_at}</td>
        </tr>

                    `;
                    userList.insertAdjacentHTML('beforeend', row);
                });
            })
            .catch(error => console.error('Error:', error));
    });
    </script> 

@endsection
