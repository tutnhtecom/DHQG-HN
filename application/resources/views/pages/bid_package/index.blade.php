@extends('layout.wrapper')

@section('content')
  <div class="container-fluid">
    <div class="row page-titles">
      <x-heading-crumbs :page="$page" />
      <x-list-page-actions :page="$page" />
    </div>
    <div class="row">
      <div class="col-12">
        <div class="card" id="bid_package_table_card">
          <div class="card-body">
            <div class="table-responsive bid_package_table_wrapper">
              @include('bid::components.table')
            </div>
            {!! $paginate ?? '' !!}
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
