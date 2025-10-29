@php
  $page = $page ?? [];
@endphp

@extends(user() ? 'layout.wrapper' : 'layout.wrapperplain')

@section('content')
  <div class="p-4">
    <div class="container-fluid bg-white rounded-lg">
      <div class="x-message"><h2>{{ $error['message'] ?? __('lang.error_not_found') }}</h2></div>
    </div>
  </div>
@endsection
