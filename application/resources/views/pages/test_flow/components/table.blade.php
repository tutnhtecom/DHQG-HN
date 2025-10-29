<div class="card" id="test-flow-table-wrapper" id="test-flow-table-wrapper">
  <div class="card-body">
    <div class="table-responsive list-table-wrapper">
      @if (!$data->isEmpty())
        {!! json_encode($data) !!}
      @else
        @include('notifications.no-results-found')
      @endif
    </div>
  </div>
</div>
