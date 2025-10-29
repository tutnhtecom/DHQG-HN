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
                <div
                    class="card"
                    id="roles_table_wrapper"
                >
                    <div class="card-body">
                        <div class="table-responsive roles_table_wrapper">
                            @include('ro::table.table')
                        </div>
                        {!! $paginate ?? '' !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--main content -->
@endsection
