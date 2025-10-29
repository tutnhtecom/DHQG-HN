<div class="space-y-2">
    <h5 class="text-primary font-weight-600 text-[17px]">V. Tổng hợp nguồn vốn</h5>
    <div class="grid grid-cols-2 gap-4">
        <x-form.input
            label="Dự kiến tổng số vốn đầu tư"
            name="total_investment"
            :required="true"
            placeholder="0.00"
            :value="formatMoney($_('total_investment'))"
        />
        <x-form.input
            label="Vốn ngân sách trung ương"
            name="central_budget"
            placeholder="0.00"
            :value="formatMoney($_('central_budget'))"
        />
        <x-form.input
            label="Vốn ngân sách địa phương"
            name="local_budget"
            placeholder="0.00"
            :value="formatMoney($_('local_budget'))"
        />
        <x-form.input
            label="Vốn ODA và vay ưu đãi"
            name="oda_loan"
            placeholder="0.00"
            :value="formatMoney($_('oda_loan'))"
        />
    </div>

    <div class="mb-2">
        <h6 class="text-primary font-weight-500 text-[15px]">Phân tích khả năng huy động các nguồn vốn</h6>
        <x-form.textarea
            name="capital_analysis"
            textarea_classes="auto-resize"
            rows="4"
            placeholder="Phân tích khả năng huy động các nguồn vốn"
            :value="$_('capital_analysis')"
        />
    </div>

    <div class="mb-2">
        <h6 class="text-primary font-weight-500 text-[15px]">Các nguồn vốn khác</h6>
        <div class="multi-row-form" data-default-value="{{ json_encode($defaultOtherCapitals) }}">
            <div class="grid grid-cols-2 gap-2">
                <x-form.input
                    label="Nguồn vốn"
                    name="other_capitals[0][source]"
                    :required="true"
                    placeholder="Tên nguồn vốn"
                />
                <x-form.input
                    label="Số tiền"
                    name="other_capitals[0][amount]"
                    :required="true"
                    placeholder="0.00"
                />
            </div>
        </div>
    </div>
</div>
