@extends('layout.wrapper')

@section('content')
  <div class="container-fluid">
    <div class="row page-titles">
      <x-heading-crumbs :page="$page" />
      <x-list-page-actions :page="$page" />
    </div>
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-body">
            <div class="table-responsive">
              @include('ntp::components.table')
              {!! $paginate ?? '' !!}
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
