<div class="space-y-2">
    <h5 class="text-primary font-weight-600 text-[17px]">IV. Định hướng đầu tư công</h5>
    <div class="mb-2">
        <h6 class="text-primary font-weight-500 text-[15px]">1. Định hướng đầu tư công năm kế hoạch</h6>
        <x-form.textarea
            name="investment_orientation"
            textarea_classes="auto-resize"
            :required="true"
            rows="4"
            placeholder="Định hướng đầu tư công năm kế hoạch"
            :value="$_('investment_orientation')"
        />
    </div>

    <div class="mb-2">
        <h6 class="text-primary font-weight-500 text-[15px]">2. Mục tiêu đầu tư công năm kế hoạch</h6>
        <x-form.textarea
            name="investment_goals"
            extarea_classes="auto-resize"
            :required="true"
            rows="4" placeholder="Mục tiêu đầu tư công năm kế hoạch"
            :value="$_('investment_goals')"
        />
    </div>
</div>
