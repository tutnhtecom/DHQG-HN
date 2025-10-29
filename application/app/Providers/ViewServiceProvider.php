<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::addNamespace('bid', resource_path('views/pages/bid_package'));
        View::addNamespace('fs', resource_path('views/pages/funding_sources'));
        View::addNamespace('po', resource_path('views/pages/project_owner'));        
        View::addNamespace('pm', resource_path('views/pages/project_management'));
        View::addNamespace('tf', resource_path('views/pages/test_flow'));
        View::addNamespace('bt', resource_path('views/pages/bank_treasury'));
        View::addNamespace('us', resource_path('views/pages/contacts'));
        View::addNamespace('ro', resource_path('views/pages/roles'));
        View::addNamespace('ntp', resource_path('views/pages/national_target_program'));
        View::addNamespace('acp', resource_path('views/pages/annual_capital_plan'));
        View::addNamespace('supp', resource_path('views/pages/supplier'));
    }

}
