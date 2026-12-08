@extends('layouts.app')

@section('content')
  <div class="container-sm my-5">
    <div class="row justify-content-center">
      <div class="p-5 bg-light rounded-3 col-xl-4 border">
        <div class="mb-3 text-center">
          <i class="bi-person-circle fs-1"></i>
          <h4>{{ $pageTitle }}</h4>
        </div>
        <hr>
        <div class="mb-3">
          <label class="form-label">Name</label>
          <h5>{{ $user->name }}</h5>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <h5>{{ $user->email }}</h5>
        </div>
      </div>
    </div>
  </div>
@endsection
