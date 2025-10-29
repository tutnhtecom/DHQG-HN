@extends('layout.wrapper') @section('content')
<!-- main content -->
<div class="container-fluid">        
    <div class="row page-titles">        
        @include('misc.heading-crumbs')
        @include('po::list-page-actions')        
    </div>
    <!--page heading-->

    <!-- page content -->
    <div class="row">
        <div class="col-12">
            @include('po::table')
        </div>
    </div>
    <!--page content -->
</div>
<!--main content -->
@endsection
