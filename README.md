# Khai báo đường dẫn view
    View::addNamespace('bid', resource_path('views/pages/funding_sources/components'));

# Gọi view
    @include('bid::components.table')
