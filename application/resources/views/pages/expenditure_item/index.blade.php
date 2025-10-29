@extends('layout.wrapper')

@section('content')
<!-- main content -->
<div class="container-fluid">

    <!-- page heading -->
    <div class="row page-titles">
        <!-- heading & crumbs -->
        @include('misc.heading-crumbs')
        <!-- list page actions -->
        @include('pages.expenditure_item.list-page-actions')
    </div>
    <!-- /page heading -->

    <!-- page content -->
    <div class="row">
        <div class="col-12">
            <!-- expenditure item table -->
            @include('pages.expenditure_item.table')
        </div>
    </div>
    <!-- /page content -->

</div>
<!-- /main content -->
@endsection