@extends('layout.wrapper')

@section('content')
    <div class="container-fluid">
        <div class="row page-titles">
            <x-heading-crumbs :page="$page" />
            <x-list-page-actions :page="$page" />
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card" id="annual_capital_plan_table_card">
                    <div class="card-body">
                        <div class="table-responsive annual_capital_plan_table_wrapper">
                            @include('acp::components.table')
                            {!! $paginate ?? '' !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
