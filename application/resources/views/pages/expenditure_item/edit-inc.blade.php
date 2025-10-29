@csrf()
{{-- I. Thông tin về người lập khoản mục chi --}}
<section>
    <h5 class="text-primary font-weight-600 text-[17px]">
        Thông tin về người lập khoản mục chi
    </h5>
    <div class="grid grid-cols-2 gap-4 mt-2">
        <x-form.input label="Họ tên người lập" name="creator_name"
                      :value="$data->creator_name ?? (auth()->user()->first_name . ' ' . auth()->user()->last_name)"
                      readonly :required="true"/>
        <x-form.input type="date" label="Ngày lập" name="created_date"
                      :value="isset($data->created_date)? $data->created_date->format('Y-m-d'): \Carbon\Carbon::now()->format('Y-m-d')"
                      readonly :required="true"/>
    </div>
</section>

<hr>

{{-- II. Thông tin chung --}}
<section>
    <h5 class="text-primary font-weight-600 text-[17px]">
        Thông tin chung về khoản mục chi
    </h5>

    <div class="grid grid-cols-2 gap-4 mt-2">
        <x-form.input label="Tên khoản mục chi" name="item_name"
                      :value="$data->item_name" :required="true"/>
        <x-form.input label="Mã khoản mục chi" name="item_code"
                      :value="$data->item_code" :required="true"/>
    </div>

    <x-form.select label="Loại khoản mục chi" name="item_type"
                   :value="$data->item_type"
                   :options="[
                        'chi_phi_xay_dung' => 'Chi phí xây dựng',
                        'chi_phi_thiet_bi' => 'Chi phí thiết bị',
                        'chi_phi_quan_ly_du_an' => 'Chi phí quản lý dự án',
                        'chi_phi_tu_van_dau_tu_xay_dung' => 'Chi phí tư vấn đầu tư xây dựng',
                        'chi_phi_khac' => 'Chi phí khác']"
                   placeholder="-- Chọn loại khoản mục chi --" :required="true"/>

    <x-form.select label="Dự án liên quan" name="project_id"
                   :value="$data->project_id"
                   :options="$projects" placeholder="-- Chọn dự án --" :required="true"/>

    <x-form.radio label="Đơn vị thực hiện" name="execution_unit"
                  :value="$data->execution_unit"
                  :options="['investor' => 'Nhà đầu tư', 'contractor' => 'Nhà thầu']"
                  group_classes="radio-group-row" :required="true"/>

    {{-- Hidden field thật dùng để submit --}}
    <input type="hidden" id="execution_unit_hidden" name="execution_unit" value="{{ $data->execution_unit }}">


    {{-- Nhà đầu tư --}}
    <div class="investor-section mt-2" style="{{ $data->execution_unit == 'investor' ? '' : 'display:none;' }}">
        <x-form.select label="Chọn nhà đầu tư" name="investor_id"
                       :value="$data->investor_id"
                       :options="$investors ?? []" placeholder="-- Chọn nhà đầu tư --"/>
    </div>

    {{-- Nhà thầu --}}
    <div class="contractor-section mt-2" style="{{ $data->execution_unit == 'contractor' ? '' : 'display:none;' }}">
        <x-form.select label="Chọn nhà thầu" name="contractor_id"
                       :value="$data->contractor_id"
                       :options="$contractors ?? []" placeholder="-- Chọn nhà thầu --"/>
    </div>
</section>

<hr>

{{-- III. Thông tin kỹ thuật --}}
<section>
    <h5 class="text-primary font-weight-600 text-[17px]">Thông tin kỹ thuật và khối lượng</h5>

    <x-form.textarea label="Mô tả chi tiết công việc" name="description"
                     :value="$data->description" :required="true" rows="4"/>
    <div class="grid grid-cols-2 gap-4">
        <x-form.input type="number" label="Khối lượng công việc"
                      name="work_volume" :value="$data->work_volume" :required="true"/>
        <x-form.select label="Đơn vị tính" name="unit"
                       :value="$data->unit"
                       :options="[ 'm3'=>'m³','m2'=>'m²','m'=>'m','kg'=>'kg','tan'=>'tấn','lit'=>'lít','cong'=>'công','gio'=>'giờ','bo'=>'bộ','chiec'=>'chiếc','lan'=>'lần','%' => '%' ]"
                       placeholder="-- Chọn đơn vị tính --" :required="true"/>
    </div>
    <x-form.textarea label="Định mức sử dụng" name="usage_standard"
                     :value="$data->usage_standard" rows="3"/>
    <h5 class="text-primary font-weight-600 text-[17px] mt-3">Tài liệu đính kèm</h5>

    {{-- Hiển thị file cũ --}}
    <div id="existing-attachments">
        @if(isset($data->files) && count($data->files))
            @foreach($data->files as $file)
                <div class="existing-file flex items-center justify-between mb-2" data-id="{{ $file->id }}">
                    <a href="{{ asset('storage/files/'.$file->file_name) }}" target="_blank" class="text-blue-600">
                        📄{{ $file->file_name }}
                    </a>
                    <button type="button" class="btn btn-sm btn-danger remove-existing-file" data-id="{{ $file->id }}">Xóa
                    </button>
                    <input type="hidden" name="keep_file_ids[]" value="{{ $file->id }}">
                </div>
            @endforeach
        @endif
    </div>

    {{-- Upload file mới --}}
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

{{-- IV. Chi phí --}}
<section>
    <h5 class="text-primary font-weight-600 text-[17px]">Chi phí dự toán</h5>
    <x-form.input label="Đơn giá nhân công/vật liệu" name="unit_price" type="number"
                  :value="$data->unit_price" step="0.01"/>
    <x-form.input label="Chi phí trực tiếp" name="direct_cost" type="number"
                  :value="$data->direct_cost" step="0.01"/>
    <x-form.input label="Chi phí gián tiếp" name="indirect_cost" type="number"
                  :value="$data->indirect_cost" step="0.01"/>
    <x-form.input label="Chi phí dự phòng" name="reserve_cost" type="number"
                  :value="$data->reserve_cost" step="0.01"/>

    <x-form.input label="Tổng dự toán" name="total_estimate"
                  :value="$data->total_estimate" readonly/>

    <x-form.select label="Phương pháp xác định chi phí" name="cost_method"
                   :value="$data->cost_method"
                   :options="[ 'dinh_muc_don_gia'=>'Định mức + đơn giá', 'du_toan_chi_tiet'=>'Dự toán chi tiết', 'ty_le_phan_tram'=>'Tỷ lệ phần trăm', 'khac'=>'Khác' ]"
                   placeholder="-- Chọn phương pháp --" :required="true"/>

    <div class="other-method-section mt-2"
         style="{{ $data->cost_method == 'khac' ? '' : 'display:none;' }}">
        <x-form.textarea label="Nội dung phương pháp khác"
                         name="other_method_detail" :value="$data->other_method_detail" rows="3"/>
    </div>
</section>

<hr>

{{-- V. Tài liệu chứng minh định mức --}}
<section>
    <h5 class="text-primary font-weight-600 text-[17px]">Tài liệu chứng minh định mức</h5>

    {{-- File cũ --}}
    <div id="existing-proofs">
        @if(isset($data->proofFiles) && count($data->proofFiles))
            @foreach($data->proofFiles as $proof)
                <div class="existing-proof flex items-center justify-between mb-2" data-id="{{ $proof->id }}">
                    <a href="{{ asset('storage/files/'.$proof->file_name) }}" target="_blank" class="text-blue-600">
                        📑 {{ $proof->file_name }}
                    </a>
                    <button type="button" class="btn btn-sm btn-danger remove-existing-proof" data-id="{{ $proof->id }}">Xóa
                    </button>
                    <input type="hidden" name="keep_proof_ids[]" value="{{ $proof->id }}">
                </div>
            @endforeach
        @endif
    </div>

    {{-- Upload file mới --}}
    <div id="proof-wrapper" class="multi-row-form my-2">
        <div class="grid grid-cols-1 gap-4">
            <x-form.input type="file"
                          label="Chọn file chứng minh định mức"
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
    <x-form.checkbox name="is_confirmed"
                     :checked="$data->is_confirmed"
                     label="Cam kết tuân thủ Nghị định 10/2021/NĐ-CP..."/>
</section>


<script>
    window.vnuForm?.initValidate('#commonModalForm', '#commonModalSubmitButton');

    if (typeof NXExpenditureItemEdit === 'function') {
        NXExpenditureItemEdit();
    } else {
        document.addEventListener('DOMContentLoaded', () => NXExpenditureItemEdit());
    }

    function NXExpenditureItemEdit() {
        const container = document.querySelector('#commonModalBody') || document;

        const investorSection = container.querySelector('.investor-section');
        const contractorSection = container.querySelector('.contractor-section');
        const radios = container.querySelectorAll('input[name="execution_unit"]');
        const hiddenInput = container.querySelector('#execution_unit_hidden');

        radios.forEach(radio => {
            radio.addEventListener('change', e => {
                if (e.target.value === 'investor') {
                    investorSection.style.display = 'block';
                    contractorSection.style.display = 'none';
                } else {
                    investorSection.style.display = 'none';
                    contractorSection.style.display = 'block';
                }

                hiddenInput.value = e.target.value;
            });
        });

        const selected = container.querySelector('input[name="execution_unit"]:checked');
        if (selected) {
            if (selected.value === 'investor') {
                investorSection.style.display = 'block';
                contractorSection.style.display = 'none';
            } else if (selected.value === 'contractor') {
                investorSection.style.display = 'none';
                contractorSection.style.display = 'block';
            }
        }

        const fields = ['direct_cost', 'indirect_cost', 'reserve_cost'];
        const total = container.querySelector('input[name="total_estimate"]');

        function calcTotal() {
            let sum = 0;
            fields.forEach(name => {
                const el = container.querySelector(`input[name="${name}"]`);
                if (el) sum += parseFloat(el.value || 0);
            });
            if (total) total.value = sum.toLocaleString('vi-VN');
        }

        fields.forEach(name => {
            const el = container.querySelector(`input[name="${name}"]`);
            if (el) el.addEventListener('input', calcTotal);
        });
        calcTotal();

        const methodSelect = container.querySelector('select[name="cost_method"]');
        const otherSection = container.querySelector('.other-method-section');
        if (methodSelect && otherSection) {
            const toggle = () => {
                otherSection.style.display = (methodSelect.value === 'khac') ? 'block' : 'none';
            };
            methodSelect.addEventListener('change', toggle);
            toggle();
        }

        console.log('✅ NXExpenditureItemEdit() đã khởi động lại sau khi load AJAX');

        $(document).off('change', '.input_upload_file').on('change', '.input_upload_file', function (e) {
            const fileInput = $(this);
            const id = fileInput.attr('id');
            const match = id.match(/\[(\d+)\]/);
            if (!match) return;
            const index = match[1];
            const file = fileInput[0].files[0];
            if (!file) return;

            const urlInput = $(`#upload_file_url_\\[${index}\\]`);
            upload_file(urlInput, file);
        });

        function upload_file(urlInput, file) {
            const formData = new FormData();
            formData.append('file', file);
            formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

            $.ajax({
                url: "/expenditure-item/upload-file",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function (res) {
                    const data = typeof res === 'string' ? JSON.parse(res) : res;
                    if (data?.success) {
                        urlInput.val(data.filename);
                        NX.notification({type: 'success', message: data.message || 'Upload thành công!'});
                    } else {
                        NX.notification({type: 'error', message: data?.message || 'Không thể tải file lên'});
                    }
                },
                error: function (xhr) {
                    NX.notification({type: 'error', message: 'Lỗi upload: ' + (xhr.responseText || xhr.statusText)});
                }
            });
        }

        $(document).off('click', '.remove-existing-file').on('click', '.remove-existing-file', function (e) {
            e.preventDefault();
            const id = $(this).data('id');
            $(this).closest('.existing-file').remove();
            $(`input[name="keep_file_ids[]"][value="${id}"]`).remove();
        });
        $(document).off('click', '.remove-existing-proof').on('click', '.remove-existing-proof', function (e) {
            e.preventDefault();
            const id = $(this).data('id');
            $(this).closest('.existing-proof').remove();
            $(`input[name="keep_proof_ids[]"][value="${id}"]`).remove();
        });

    }

</script>