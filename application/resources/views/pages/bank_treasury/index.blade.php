@extends('layout.wrapper') @section('content')
<!-- main content -->
<div class="container-fluid">

    <!--page heading-->
    <div class="row page-titles">
        @include('misc.heading-crumbs')                
        @include('bt::list-page-actions')
        <!-- action buttons -->

    </div>
    <!--page heading-->

    <!-- page content -->
    <div class="row">
        <div class="col-12">
            <!--bank_treasury table-->
            @include('bt::table')
            <!--bank_treasury table-->
        </div>
    </div>
    <!--page content -->
</div>
<!--main content -->
@endsection
