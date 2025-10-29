@extends('layout.wrapper') @section('content')
<!-- main content -->
<div class="container-fluid">
    <div class="row page-titles">        
        @include('misc.heading-crumbs')
        @include('fs::list-page-actions')
    </div>    
    <div class="row">
        <div class="col-12">          
            @include('fs::table')
        </div>
    </div>
    
</div>
<!--main content -->
@endsection
