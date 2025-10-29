@php
    use App\Models\Modules\AnnualCapitalPlan\ACPPlan;

    $_ = fn($name, $default = '') => $data->get($name, $default);

    $defaultTargets = $_('targets', []);
    $defaultOtherCapitals = array_map(function($item) {
        $item['amount'] = formatMoney($item['amount'] ?? 0);
        return $item;
    }, $_('other_capitals', []));

    $defaultProjects = array_map(function($item) {
        if (isset($item['total_investment'])) {
            $item['total_investment'] = formatMoney($item['total_investment']);
        }
        if (isset($item['allocation'])) {
            $item['allocation'] = formatMoney($item['allocation']);
        }
        return $item;
    }, $_('projects', []));

    $defaultExpectedResults = $_('expected_results', []);
@endphp

@csrf()

<div class="space-y-2 pb-5">
    @include('pages.annual_capital_plan.partial_form._i_general_info')
    <hr/>
    @include('pages.annual_capital_plan.partial_form._ii_plan_period')
    <hr/>
    @include('pages.annual_capital_plan.partial_form._iii_previous_plan_summary')
    <hr/>
    @include('pages.annual_capital_plan.partial_form._iv_investment_direction')
    <hr/>
    @include('pages.annual_capital_plan.partial_form._v_capital_summary')
    <hr/>
    @include('pages.annual_capital_plan.partial_form._vi_project_list')
    <hr/>
    @include('pages.annual_capital_plan.partial_form._vii_management_solutions')
    <hr/>
    @include('pages.annual_capital_plan.partial_form._viii_proposals')
    <hr/>
    @include('pages.annual_capital_plan.partial_form._attachments')
</div>

<script>
    window.multiRowForm?.init();

    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {},
        submitHandler: function (form) {
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
</script>
