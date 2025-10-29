@extends('layout.wrapper')
@section('content')
    <!-- main content -->
    <div class="container-fluid">
        <div class="row page-titles">
            <x-heading-crumbs :page="$page" />
            <x-list-page-actions :page="$page" />
        </div>
        <div class="row">
            <div class="col-12">                
                <div  class="card count-{{ @count($contacts ?? []) }}" id="contacts-table-wrapper">                    
                    <div  class="card-body bid_package_table_wrapper" id="users_table_card">
                        @include('us::components.table.table')
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--main content -->
@endsection
