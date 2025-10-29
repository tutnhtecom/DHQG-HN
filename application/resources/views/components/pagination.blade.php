@props([
    'currentPage' => 1,
    'totalPages'  => 1,
    'url'         => null,
    'maxLinks'    => 5,
    'placement'   => 'left',   // left | middle | right
    'onlyData'    => false
])

@php
  $buildUrl = function ($page) use ($url) {
      return buildUrlWithoutParams(null, ['page' => $page], $url);
  };

  $startPage = max(1, $currentPage - floor($maxLinks / 2));
  $endPage = min($totalPages, $startPage + $maxLinks - 1);

  if ($endPage - $startPage + 1 < $maxLinks) {
      $startPage = max(1, $endPage - $maxLinks + 1);
  }
@endphp

@php
  $ulStyle = [];
  if ($placement === 'left') {
      $ulStyle[] = 'justify-content: flex-start';
  }
  if ($placement === 'middle') {
      $ulStyle[] = 'justify-content: center';
  }
  if ($placement === 'right') {
      $ulStyle[] = 'justify-content: flex-end';
  }
@endphp

@if ($onlyData === false)
  <div id="nav-pagination">
@endif

<nav>
  <ul
    class="pagination mb-0"
    style="{{ implode('; ', $ulStyle) }}"
  >
    {{-- Previous Button --}}
    <li class="page-item {{ $currentPage == 1 ? 'disabled' : '' }}">
      <a
        class="page-link"
        href="{{ $currentPage > 1 ? $buildUrl($currentPage - 1) : '#' }}"
        aria-label="Previous"
      >
        <span aria-hidden="true">&laquo;</span>
        <span class="sr-only">Previous</span>
      </a>
    </li>

    {{-- First Page --}}
    @if ($startPage > 1)
      <li class="page-item">
        <a
          class="page-link"
          href="{{ $buildUrl(1) }}"
        >1</a>
      </li>
      @if ($startPage > 2)
        <li class="page-item disabled">
          <span class="page-link">...</span>
        </li>
      @endif
    @endif

    {{-- Page Numbers --}}
    @for ($i = $startPage; $i <= $endPage; $i++)
      <li class="page-item {{ $i == $currentPage ? 'active' : '' }}">
        <a
          class="page-link"
          href="{{ $buildUrl($i) }}"
        >
          {{ $i }}
          @if ($i == $currentPage)
            <span class="sr-only">(current)</span>
          @endif
        </a>
      </li>
    @endfor

    {{-- Last Page --}}
    @if ($endPage < $totalPages)
      @if ($endPage < $totalPages - 1)
        <li class="page-item disabled">
          <span class="page-link">...</span>
        </li>
      @endif
      <li class="page-item">
        <a
          class="page-link"
          href="{{ $buildUrl($totalPages) }}"
        >{{ $totalPages }}</a>
      </li>
    @endif

    {{-- Next Button --}}
    <li class="page-item {{ $currentPage == $totalPages ? 'disabled' : '' }}">
      <a
        class="page-link"
        href="{{ $currentPage < $totalPages ? $buildUrl($currentPage + 1) : '#' }}"
        aria-label="Next"
      >
        <span aria-hidden="true">&raquo;</span>
        <span class="sr-only">Next</span>
      </a>
    </li>
  </ul>
</nav>

@if ($onlyData === false)
  </div>
@endif
