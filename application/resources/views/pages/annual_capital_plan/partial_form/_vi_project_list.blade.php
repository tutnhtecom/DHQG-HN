<div class="space-y-2">
    <h5 class="text-primary font-weight-600 text-[17px]">VI. Danh mục dự án, chương trình, nhiệm vụ</h5>
    <div class="multi-row-form" data-default-value="{{ json_encode($defaultProjects) }}">
        <div class="grid grid-cols-1">
            <x-form.input 
                label="Tên dự án/chương trình/nhiệm vụ" 
                name="projects[0][name]" 
                :required="true"
                placeholder="Tên dự án" 
            />
            
            <x-form.textarea 
                label="Mục tiêu" 
                name="projects[0][objective]" 
                textarea_classes="auto-resize"
                rows="2" placeholder="Mục tiêu dự án" 
            />
            <x-form.input 
                label="Quy mô" 
                name="projects[0][scale]" 
                placeholder="Quy mô dự án" 
            />
            <x-form.input 
                label="Tổng mức đầu tư" 
                name="projects[0][total_investment]"
                placeholder="0.00" />
            <x-form.input 
                label="Nguồn vốn" 
                name="projects[0][capital_source]" 
                placeholder="Nguồn vốn" 
            />
            <x-form.input 
                label="Thời gian thực hiện" 
                name="projects[0][duration]"
                placeholder="VD: 2025-2027" 
            />
            <x-form.input 
                label="Mức vốn bố trí năm kế hoạch" 
                name="projects[0][allocation]"
                placeholder="0.00" 
            />
            <x-form.textarea 
                label="Ghi chú" 
                name="projects[0][note]" 
                textarea_classes="auto-resize"
                rows="2" placeholder="Ghi chú" 
            />
        </div>
    </div>
</div>
