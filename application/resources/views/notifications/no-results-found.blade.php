<div class="page-notification">
  <img src="{{ url('/') }}/public/images/no-results-found.png" alt="404" />
  @if (isset($page['no_results_message']) && $page['no_results_message'])
    <div class="title">{{ $page['no_results_message'] ?? '' }}</div>
  @else
    <div class="title">Ooops - No records were found</div>
  @endif
  @if (isset($page['no_results_sub_message']) && $page['no_results_sub_message'])
    <div class="sub-title">{{ $page['no_results_sub_message'] ?? '' }}</div>
  @else
    <div class="sub-title">{{ cleanLang(__('lang.try_a_differet_search')) }}</div>
  @endif
</div>
