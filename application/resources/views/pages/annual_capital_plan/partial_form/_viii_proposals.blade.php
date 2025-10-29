<div class="space-y-2">
    <h5 class="text-primary font-weight-600 text-[17px]">VIII. Đề xuất, kiến nghị (nếu có)</h5>
    <div class="mb-2">
        <h6 class="text-primary font-weight-500 text-[15px]">1. Khó khăn, vướng mắc</h6>
        <x-form.textarea
            name="difficulties"
            textarea_classes="auto-resize"
            rows="3"
            placeholder="Các khó khăn, vướng mắc trong quá trình thực hiện" :value="$_('difficulties')" />
    </div>
    <div class="mb-2">
        <h6 class="text-primary font-weight-500 text-[15px]">2. Đề xuất giải pháp xử lý</h6>
        <x-form.textarea
            name="proposed_solutions"
            textarea_classes="auto-resize"
            rows="3"
            placeholder="Đề xuất các giải pháp xử lý"
            :value="$_('proposed_solutions')"
        />
    </div>
    <div class="mb-2">
        <h6 class="text-primary font-weight-500 text-[15px]">3. Đề xuất, kiến nghị khác</h6>
        <x-form.textarea
            name="proposals"
            textarea_classes="auto-resize"
            rows="3"
            placeholder="Các đề xuất, kiến nghị khác"
            :value="$_('proposals')"
        />
    </div>
</div>
