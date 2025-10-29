@props([
  'headers' => [
    // column => [
    //  label => string
    //]
    //
    //
    //
    //
  ],
  'dontSort' => [
    // column key  
  ],
])

@php
  $id = unique_code();
  $currentOrderBy = request('orderby', '');
  $currentOrder = request('sortorder', '');
@endphp

<thead>
  <tr>
    @foreach ($headers as $column => $head)
      @php
        $isShowOrder = $currentOrderBy === $column;
        $isDontSort = str_starts_with($column, '__empty') || in_array($column, $dontSort);
      @endphp
      <th class="{{ "col_{$id}_$column" }}">
        <div
          class="{{ $isDontSort ? '' : 'js-ajax-ux-request js-list-sorting' }}  {{ !empty($head['classes']) ? cleanLang(__($head['classes'])) : '' }}"
          id="{{ "{$id}_$column" }}"
          {{ $isDontSort ? '' : 'data-url=' . sortUrl($column) }}
        >
          {{ !empty($head['label']) ? cleanLang(__($head['label'])) : '' }}
          @if ($isShowOrder)
            @if ($currentOrder === 'asc')
              <span class="sorting-icons">
                <i class="ti-arrow-down"></i>
              </span>
            @endif
            @if ($currentOrder === 'desc')
              <span class="sorting-icons">
                <i class="ti-arrow-up"></i>
              </span>
            @endif
          @endif
        </div>
      </th>
    @endforeach
  </tr>
</thead>
