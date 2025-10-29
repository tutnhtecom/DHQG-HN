<div class="space-y-5 pb-5">

    {{-- I. Thông tin về người lập khoản mục chi --}}
    <section>
        <h5 class="text-primary font-weight-600 text-[17px]">
            Thông tin về người lập khoản mục chi
        </h5>
        <div class="grid grid-cols-2 gap-4 mt-2">
            <x-form.input label="Họ tên người lập" name="creator_name"
                          :value="auth()->user()->first_name . ' ' . auth()->user()->last_name"
                          readonly :required="true"/>
            <x-form.input type="date" label="Ngày lập" name="created_date"
                          :value="\Carbon\Carbon::now()->format('Y-m-d')" readonly :required="true"/>
        </div>
    </section>

    <hr>

    {{-- II. Thông tin chung --}}
    <section>
        <h5 class="text-primary font-weight-600 text-[17px]">
            Thông tin chung về khoản mục chi
        </h5>

        <div class="grid grid-cols-2 gap-4 mt-2">
            <x-form.input label="Tên khoản mục chi" name="item_name" :required="true"/>
            <x-form.input label="Mã khoản mục chi" name="item_code" :required="true"/>
        </div>

        {{-- Loại khoản mục chi --}}
        <x-form.select label="Loại khoản mục chi" name="item_type"
                       placeholder="-- Chọn loại khoản mục chi --" :required="true"
                       :options="[
                'chi_phi_xay_dung' => 'Chi phí xây dựng (bao gồm nhân công, vật liệu, máy thi công)',
                'chi_phi_thiet_bi' => 'Chi phí thiết bị (máy móc, thiết bị lắp đặt)',
                'chi_phi_quan_ly_du_an' => 'Chi phí quản lý dự án',
                'chi_phi_tu_van_dau_tu_xay_dung' => 'Chi phí tư vấn đầu tư xây dựng (thiết kế, giám sát)',
                'chi_phi_khac' => 'Chi phí khác (bồi thường, dự phòng, phát sinh)']"/>

        {{-- Dự án liên quan --}}
        <x-form.select
                label="Dự án liên quan"
                name="project_id"
                :value="$data->project_id ?? ''"
                :options="$projects ?? []"
                placeholder="-- Chọn dự án --"
                :required="true"
        />

        {{-- Đơn vị thực hiện --}}
        <x-form.radio
                label="Đơn vị thực hiện"
                name="execution_unit_visible"
                :required="true"
                :options="['investor' => 'Nhà đầu tư', 'contractor' => 'Nhà thầu']"
                group_classes="radio-group-row"
        />

        {{-- Hidden field thật dùng để submit --}}
        <input type="hidden" name="execution_unit" value="">

        {{-- Nhà đầu tư --}}
        <div class="investor-section mt-2" style="display:none;">
            <x-form.select label="Chọn nhà đầu tư" name="investor_id"
                           :options="$investors ?? []" placeholder="-- Chọn nhà đầu tư --"/>
        </div>

        {{-- Nhà thầu --}}
        <div class="contractor-section mt-2" style="display:none;">
            <div class="contractor-section mt-2" style="display:none;">
                <x-form.select label="Chọn nhà thầu" name="contractor_id"
                               :options="$contractors ?? []"
                               placeholder="-- Chọn nhà thầu --"/>
            </div>
        </div>
    </section>

    <hr>

    {{-- III. Thông tin kỹ thuật và khối lượng --}}
    <section>
        <h5 class="text-primary font-weight-600 text-[17px]">Thông tin kỹ thuật và khối lượng</h5>

        <x-form.textarea label="Mô tả chi tiết công việc" name="description" :required="true" rows="4"/>
        <div class="grid grid-cols-2 gap-4">
            <x-form.input type="number" label="Khối lượng công việc" name="work_volume" :required="true"/>
            <x-form.select label="Đơn vị tính" name="unit"
                           :options="[ 'm3'=>'m³','m2'=>'m²','m'=>'m','kg'=>'kg','tan'=>'tấn','lit'=>'lít','cong'=>'công','gio'=>'giờ','bo'=>'bộ','chiec'=>'chiếc','lan'=>'lần','%' => '%' ]"
                           placeholder="-- Chọn đơn vị tính --" :required="true"/>
        </div>
        <x-form.textarea label="Định mức sử dụng" name="usage_standard" rows="3"/>
        <h5 class="text-primary font-weight-600 text-[17px]">Tài liệu đính kèm</h5>
        <div id="attachments-wrapper" class="multi-row-form my-2">
            <div class="grid grid-cols-1 gap-4">
                <x-form.input type="file"
                              label="Chọn file đính kèm"
                              input_classes="documents input_upload_file"
                              id="attachments[0]"
                              name="attachments[0]"
                              placeholder="Chọn file..."/>
                <x-form.input type="hidden"
                              input_classes="documents input_upload_file"
                              id="upload_file_url_[0]"
                              name="upload_file_url_[0]"/>
            </div>
        </div>
    </section>

    <hr>

    {{-- IV. Chi phí dự toán --}}
    <section>
        <h5 class="text-primary font-weight-600 text-[17px]">Chi phí dự toán</h5>

        <div class="grid grid-cols-2 gap-4">
            <x-form.input label="Đơn giá nhân công/vật liệu" name="unit_price" type="number" step="0.01"/>
            <x-form.input label="Chi phí trực tiếp" name="direct_cost" type="number" step="0.01"/>
        </div>

        <div class="grid grid-cols-2 gap-4 mt-2">
            <x-form.input label="Chi phí gián tiếp" name="indirect_cost" type="number" step="0.01"/>
            <x-form.input label="Chi phí dự phòng" name="reserve_cost" type="number" step="0.01"/>
        </div>

        <x-form.input label="Tổng dự toán (tự động tính)" name="total_estimate" readonly/>

        <x-form.select label="Phương pháp xác định chi phí" name="cost_method"
                       :options="[ 'dinh_muc_don_gia'=>'Định mức + đơn giá', 'du_toan_chi_tiet'=>'Dự toán chi tiết', 'ty_le_phan_tram'=>'Tỷ lệ phần trăm', 'khac'=>'Khác' ]"
                       placeholder="-- Chọn phương pháp xác định chi phí --" :required="true"/>

        <div class="other-method-section mt-2" style="display:none;">
            <x-form.textarea label="Nội dung phương pháp khác" name="other_method_detail" rows="3"/>
        </div>
    </section>

    <hr>

    {{-- V. Tài liệu chứng minh định mức --}}
    <section>
        <h5 class="text-primary font-weight-600 text-[17px]">Tài liệu chứng minh định mức</h5>
        <div id="proof-wrapper" class="multi-row-form my-2">
            <div class="grid grid-cols-1 gap-4">
                <x-form.input type="file"
                              label="Chọn file chứng minh"
                              input_classes="documents input_upload_file"
                              id="proof_files[0]"
                              name="proof_files[0]"
                              placeholder="Chọn file..."/>
                <x-form.input type="hidden"
                              input_classes="documents input_upload_file"
                              id="proof_file_url_[0]"
                              name="proof_file_url_[0]"/>
            </div>
        </div>
    </section>

    <hr>

    {{-- VI. Cam kết --}}
    <section>
        <x-form.checkbox name="is_confirmed" :required="true"
                         label="Cam kết tuân thủ Nghị định 10/2021/NĐ-CP và các thông tư hướng dẫn về quản lý chi phí đầu tư xây dựng."/>
    </section>
</div>

<script>
    window.multiRowForm?.init();
    window.vnuForm?.initValidate('#commonModalForm', '#commonModalSubmitButton');
    document.addEventListener('shown.bs.modal', NXExpenditureItemCreate);
    document.addEventListener('DOMContentLoaded', NXExpenditureItemCreate);

    function NXExpenditureItemCreate() {
        const container = document.querySelector('#commonModalBody') || document;

        const investorSection = container.querySelector('.investor-section');
        const contractorSection = container.querySelector('.contractor-section');
        const investorSelect = container.querySelector('select[name="investor_id"]');
        const contractorSelect = container.querySelector('select[name="contractor_id"]');
        const visibleRadios = container.querySelectorAll('input[name="execution_unit_visible"]');
        const hiddenUnit = container.querySelector('input[name="execution_unit"]');
        const form = container.querySelector('#commonModalForm');

        // ================== I. Xử lý chọn nhà đầu tư / nhà thầu ==================
        visibleRadios.forEach(radio => {
            radio.addEventListener('change', e => {
                hiddenUnit.value = e.target.value;
                if (e.target.value === 'investor') {
                    investorSection.style.display = 'block';
                    contractorSection.style.display = 'none';
                    investorSelect.disabled = false;
                    contractorSelect.disabled = true;
                    contractorSelect.value = '';
                } else {
                    investorSection.style.display = 'none';
                    contractorSection.style.display = 'block';
                    investorSelect.disabled = true;
                    contractorSelect.disabled = false;
                    investorSelect.value = '';
                }
            });
        });

        investorSelect?.addEventListener('change', () => {
            if (investorSelect.value) {
                hiddenUnit.value = 'investor';
                visibleRadios.forEach(r => (r.checked = r.value === 'investor'));
                investorSection.style.display = 'block';
                contractorSection.style.display = 'none';
                investorSelect.disabled = false;
                contractorSelect.disabled = true;
            }
        });

        contractorSelect?.addEventListener('change', () => {
            if (contractorSelect.value) {
                hiddenUnit.value = 'contractor';
                visibleRadios.forEach(r => (r.checked = r.value === 'contractor'));
                contractorSection.style.display = 'block';
                investorSection.style.display = 'none';
                contractorSelect.disabled = false;
                investorSelect.disabled = true;
            }
        });

        form?.addEventListener('submit', () => {
            if (!hiddenUnit.value) {
                if (investorSelect.value) hiddenUnit.value = 'investor';
                else if (contractorSelect.value) hiddenUnit.value = 'contractor';
            }
        });

        investorSelect.disabled = true;
        contractorSelect.disabled = true;

        // ================== II. Tự động tính tổng chi phí ==================
        const inputs = ['direct_cost', 'indirect_cost', 'reserve_cost'].map(
            name => container.querySelector(`input[name="${name}"]`)
        );
        const total = container.querySelector('input[name="total_estimate"]');

        function calcTotal() {
            const sum = inputs.reduce((acc, el) => acc + (parseFloat(el?.value || 0)), 0);
            if (total) total.value = sum.toLocaleString('vi-VN');
        }

        inputs.forEach(el => el && el.addEventListener('input', calcTotal));
        calcTotal();

        // ================== III. Hiển thị phần "phương pháp khác" ==================
        const methodSelect = container.querySelector('select[name="cost_method"]');
        const otherSection = container.querySelector('.other-method-section');
        if (methodSelect && otherSection) {
            methodSelect.addEventListener('change', () => {
                otherSection.style.display = (methodSelect.value === 'khac') ? 'block' : 'none';
            });
            if (methodSelect.value === 'khac') otherSection.style.display = 'block';
        }

        // ================== IV. Upload file (đính kèm & chứng minh) ==================
        $(document).on('change', '.input_upload_file', function (e) {
            const fileInput = $(this);
            const id = fileInput.attr('id');
            const match = id.match(/\[(\d+)\]/);
            if (!match) return;
            const index = match[1];

            const file = fileInput[0].files[0];
            if (!file) return;

            set_errors(file);

            const urlInput = $(`#upload_file_url_\\[${index}\\]`);
            const data = {
                url: "/expenditure-item/upload-file",
                method: "POST"
            };

            upload_file(urlInput, file, data);
        });

        function upload_file(urlInput, file, params) {
            const formData = new FormData();
            formData.append('file', file);
            formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

            $.ajax({
                url: params.url,
                type: params.method,
                data: formData,
                processData: false,
                contentType: false,
                success: function (res) {
                    let data = null;
                    try {
                        data = typeof res === 'string' ? JSON.parse(res) : res;
                    } catch (e) {
                        console.error('⚠️ Parse JSON error:', e);
                    }

                    if (data?.success) {
                        urlInput.val(data.filename);
                        NX.notification({
                            type: 'success',
                            message: data.message || 'Upload thành công!'
                        });
                    } else {
                        NX.notification({
                            type: 'error',
                            message: data?.message || 'Không thể tải file lên'
                        });
                    }
                },
                error: function (xhr) {
                    NX.notification({
                        type: 'error',
                        message: 'Lỗi upload: ' + (xhr.responseText || xhr.statusText)
                    });
                }
            });
        }

        function set_errors(file) {
            if (!file) {
                NX.notification({type: 'error', message: 'Vui lòng chọn tệp upload'});
                return;
            }

            const maxSize = 20 * 1024 * 1024;
            if (file.size > maxSize) {
                NX.notification({type: 'error', message: 'File quá lớn (tối đa 20MB)'});
                return;
            }

            const allowedTypes = [
                'application/pdf',
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
            ];
            if (!allowedTypes.includes(file.type)) {
                NX.notification({type: 'error', message: 'Chỉ cho phép file PDF hoặc Word'});
                return;
            }
        }
    }
</script>
