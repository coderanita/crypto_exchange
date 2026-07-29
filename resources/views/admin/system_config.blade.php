@extends('admin.layout.main')
@section('title', 'System Config')
@section('main-container')

<div class="app-content content">
    <div class="content-wrapper">
      <div class="content-header row">
        <div class="content-header-left col-md-8 col-12 mb-2 breadcrumb-new">

         
        </div>
        
      </div>
      <div class="content-body"><!-- Basic form layout section start -->
<section id="horizontal-form-layouts">
  <div class="row">
      <div class="col-md-12">
        @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
          <div class="card">
             
              <div class="card-content collpase show">
                  <div class="card-body">
                     
                    <form class="form form-horizontal"  action="/system_config" method="post" enctype="multipart/form-data">
                      {{ csrf_field() }}
                        <div class="form-body">
                          <h4 class="form-section"><i class="ft-clipboard"></i> System Config</h4>
                            <div class="form-group row">
                                <label class="col-md-3 label-control" for="projectinput1">Company Name</label>
                                <div class="col-md-9">
                                  <input type="text" id="complaintinput1" class="form-control" value="{{$cfg->name}}"  name="name" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-3 label-control" for="projectinput2">Company URL</label>
                                <div class="col-md-9">
                                  <input type="text" id="complaintinput2" class="form-control "  value="{{$cfg->url}}" name="url" required>
                                </div>
                            </div>

                            <div class="form-group row">
                              <label class="col-md-3 label-control" for="projectinput4">Company Phone</label>
                              <div class="col-md-9">
                                <input type="text" id="complaintinput3" class="form-control " value="{{$cfg->phone}}" name="phone" required>
                              </div>
                          </div>

                        <div class="form-group row">
                            <label class="col-md-3 label-control" for="projectinput4">Company Address</label>
                            <div class="col-md-9">
                              <input type="text" id="complaintinput3" class="form-control " value="{{$cfg->address}}" name="address" required>
                            </div>
                        </div>

                          <div class="form-group row">
                              <label class="col-md-3 label-control" for="projectinput4" >Company Email</label>
                              <div class="col-md-9">
                                <input type="email" id="complaintinput4" class="form-control " value="{{$cfg->email}}"  name="email" required>
                              </div>
                          </div>

                          <div class="form-group row">
                            <label class="col-md-3 label-control" for="projectinput4" >Licence Key</label>
                            <div class="col-md-9">
                              <input type="text" id="complaintinput4" class="form-control " value="{{$cfg->licence_key}}"  name="key" required>
                            </div>
                        </div>

                          <div class="form-group row">
                              <label class="col-md-3 label-control" for="projectinput4">Company Logo</label>
                              <div class="col-md-9">
                                <img src="{{$cfg->logo}}" width="200" alt="">
                                <br>
                                <br>
                                <input type="file" id="complaintinput4" class="form-control " placeholder="supervisor name" name="company_logo">
                              </div>
                          </div>

                          <div class="form-group row">
                            <label class="col-md-3 label-control" for="projectinput4">Favicon</label>
                            <div class="col-md-9">
                              <img src="{{$cfg->favicon}}" width="200" alt="">
                              <br>
                              <br>
                              <input type="file" id="complaintinput4" class="form-control " placeholder="supervisor name" name="favicon">
                            </div>
                        </div>


                          <div class="form-actions" style="text-align: center">
                           
                            <button type="submit" class="btn btn-primary">
                                <i class  ="fa fa-check-square-o"></i> Save Now
                            </button>
                          </div>
                    </form>
                  </div>
              </div>
          </div>
      </div>
  </div>

  <div class="row mt-4">
      <div class="col-md-12">
          <div class="card border-danger" style="border: 1px solid #ff4961;">
              <div class="card-header bg-danger text-white" style="background-color: #ff4961 !important;">
                  <h4 class="card-title text-white mb-0" style="color: #fff !important;"><i class="fa fa-exclamation-triangle"></i> Fresh Build / Danger Zone</h4>
              </div>
              <div class="card-content collapse show">
                  <div class="card-body">
                      <p class="text-danger font-weight-bold" style="color: #ff4961;">
                          <strong>Warning:</strong> Clearing the database will wipe all registered user accounts, transaction histories, deposits, withdrawals, and KYC verifications. Admin login credentials and company settings will remain intact for a fresh client installation.
                      </p>
                      
                      <form action="/admin/reset_database" method="post" id="reset-db-form">
                          @csrf
                          <button type="button" class="btn btn-danger" onclick="confirmDatabaseReset()" style="background-color: #ff4961; border-color: #ff4961;">
                              <i class="fa fa-trash"></i> Reset Database for Fresh Build
                          </button>
                      </form>
                  </div>
              </div>
          </div>
      </div>
  </div>

  <script>
      function confirmDatabaseReset() {
          if (confirm("ATTENTION: Are you sure you want to RESET THE DATABASE for a fresh build?\n\nThis will permanently remove all users, deposits, withdrawals, and transaction records.")) {
              if (confirm("FINAL CONFIRMATION:\n\nThis action cannot be undone. Click OK to wipe user/transactional data and create a fresh build.")) {
                  document.getElementById('reset-db-form').submit();
              }
          }
      }
  </script>

</section>
<!-- // Basic form layout section end -->
      </div>
    </div>
  </div>

@endsection