<div class="space-y-2">
    <h5 class="text-primary font-weight-600 text-[17px]">III. Tình hình thực hiện kế hoạch đầu tư công năm trước</h5>
    <div class="mb-2">
        <h6 class="text-primary font-weight-500 text-[15px]">1. Tóm tắt tình hình thực hiện kế hoạch năm trước</h6>
        <x-form.textarea
            name="previous_summary"
            textarea_classes="auto-resize"
            :required="true"
            rows="4" placeholder="Tóm tắt tình hình thực hiện kế hoạch năm trước"
            :value="$_('previous_summary')"
        />
    </div>

    <div class="mb-2">
        <h6 class="text-primary font-weight-500 text-[15px]">2. Các chỉ tiêu, kết quả đạt được</h6>
        <div class="multi-row-form" data-default-value="{{ json_encode($defaultTargets) }}">
            <div class="grid grid-cols-1 gap-2">
                <x-form.input
                    label="Tiêu đề chỉ tiêu"
                    name="targets[0][title]"
                    :required="true"
                    placeholder="Nhập tiêu đề chỉ tiêu"
                />
                <x-form.textarea
                    label="Kết quả đạt được"
                    name="targets[0][result]"
                    textarea_classes="auto-resize"
                    :required="true" rows="3"
                    placeholder="Mô tả kết quả đạt được"
                />
            </div>
        </div>
    </div>

    <div class="mb-2">
        <h6 class="text-primary font-weight-500 text-[15px]">3. Đánh giá tồn tại, hạn chế</h6>
        <x-form.textarea
            name="previous_limitations"
            textarea_classes="auto-resize"
            rows="4"
            placeholder="Đánh giá các tồn tại, hạn chế trong thực hiện kế hoạch năm trước"
            :value="$_('previous_limitations')"
        />
    </div>
</div>
