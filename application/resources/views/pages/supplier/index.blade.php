@extends('layout.wrapper')

@section('content')
  <div class="container-fluid">
    <div class="row page-titles">
      <x-heading-crumbs :page="$page" />
      <x-list-page-actions :page="$page" />
    </div>
    <div class="row">
      <div class="col-12">
        <div class="card" id="supplier_table_card">
          <div class="card-body">
            <div class="table-responsive supplier_table_wrapper">
              @include('supp::components.table')
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
