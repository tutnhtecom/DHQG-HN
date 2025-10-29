<div class="space-y-2">
    <h5 class="text-primary font-weight-600 text-[17px]">II. Thông tin về kỳ kế hoạch</h5>
    <div class="grid grid-cols-2 gap-4">
        <x-form.select
            label="Năm kế hoạch"
            name="plan_year"
            :required="true"
            :options="getYearOptions(100)"
            placeholder="--Năm kế hoạch--"
            select_classes="select2-basic-with-search" :value="$_('plan_year')"
        />
        <x-form.input
            label="Ngày lập kế hoạch"
            type="date"
            name="plan_created_date"
            :required="true"
            placeholder="Ngày lập kế hoạch"
            :value="$_('plan_created_date')"
        />
    </div>
</div>
