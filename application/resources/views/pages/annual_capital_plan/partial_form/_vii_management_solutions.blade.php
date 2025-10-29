<div class="space-y-2">
    <h5 class="text-primary font-weight-600 text-[17px]">VII. Giải pháp điều hành và tổ chức thực hiện</h5>
    <div class="mb-2">
        <h6 class="text-primary font-weight-500 text-[15px]">1. Các chỉ tiêu dự kiến kết quả đạt được</h6>
        <div class="multi-row-form" data-default-value="{{ json_encode($defaultExpectedResults) }}">
            <div class="grid grid-cols-2 gap-2">
                <x-form.input
                    label="Chỉ tiêu"
                    name="expected_results[0][indicator]"
                    :required="true"
                    placeholder="Tên chỉ tiêu"
                />
                <x-form.input
                    label="Giá trị dự kiến"
                    name="expected_results[0][expected_value]"
                    placeholder="Giá trị dự kiến đạt được"
                />
            </div>
        </div>
    </div>

    <div class="mb-2">
        <h6 class="text-primary font-weight-500 text-[15px]">2. Các giải pháp điều hành, tổ chức thực hiện</h6>
        <x-form.textarea
            name="management_solutions"
            textarea_classes="auto-resize"
            rows="4"
            placeholder="Các giải pháp điều hành, tổ chức thực hiện kế hoạch"
            :value="$_('management_solutions')"
        />
    </div>
</div>
