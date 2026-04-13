@extends('layouts.app')

@section('title', 'Form user')

@section('contents')
  <form action="{{ isset($user) ? route('user.update', $user->id) : route('user.save') }}" method="post">
    @csrf
    <div class="row">
      <div class="col-12">
        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">{{ isset($user) ? 'Form Edit user' : 'Form add user' }}</h6>
          </div>
          <div class="card-body">
            <div class="form-group">
              <label for="nama">Name user</label>
              <input type="text" class="form-control" id="name" name="name" value="{{ isset($user) ? $user->name : '' }}">
            </div>
            <div class="form-group">
                <label for="nama">Email</label>
                <input type="text" class="form-control" id="email" name="email" value="{{ isset($user) ? $user->email : '' }}">
              </div>
          </div>
          <div class="card-footer">
            <button type="submit" class="btn btn-primary">Save</button>
          </div>
        </div>
      </div>
    </div>
  </form>
@endsection
