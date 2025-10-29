@extends('layout.wrapper')

@section('content')
    <!-- main content -->
    <div class="container-fluid">
        <div class="row page-titles">
            {{-- @include('misc.heading-crumbs')
            @include('pm::list-page-actions') --}}
            <x-heading-crumbs :page="$page"/>
            <x-list-page-actions :page="$page"/>
        </div>
        <div class="row">
            <div class="col-12">
                @include('pm::table')
            </div>
        </div>
    </div>
    <!--main content -->
@endsection
