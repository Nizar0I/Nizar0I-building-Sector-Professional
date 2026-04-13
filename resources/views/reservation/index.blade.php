@extends('layouts.app')
 
@section('title', 'Data reservations')
 
@section('contents')
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Data reservations</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th>No</th>
              <th>Name </th>
              <th>email</th>
              <th>telephone</th>
              <th>ville</th>
              <th>option</th>
              <th>caracteristique</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @php($no = 1)
            @foreach ($reservation as $row)
              <tr>
                <th>{{ $no++ }}</th>
                <td>{{ $row->name }}</td>
                <td>{{ $row->email }}</td>
                <td>{{ $row->telephone }}</td>
                <td>{{ $row->ville }}</td>
                <td>{{ $row->option }}</td>
                <td>{{ $row->caracteristique }}</td>

                <td>
                  <a href="{{ route('reservation.edit', $row->id) }}" class="btn btn-warning">Edit</a>
                  <a href="{{ route('reservation.delete', $row->id) }}" class="btn btn-danger">Delete</a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection
