<div class="row my-4">
    <div class="col-lg-12 col-md-12">        
        {{-- Thông tin đơn vị --}}
        {{-- --------------------------------------------------------------------------------------------------------------------- --}}
        <div class="row">
            <div class="col-lg-12 col-md-12 add_title">
                <h5 class=""><strong>Thông tin nguồn vốn</strong></h5>
            </div>
        </div>
        <div class="row my-6" style="margin-top:1rem;">
            {{-- Tên nguồn vốn --}}
            <div class="col-lg-6 col-md-6">
                <x-form.input label="{{ __('lang.funding_name') }}" name="name" :required="true"
                    placeholder="Nhập {{ __('lang.funding_name') }}" value="{{ $data->name ?? '' }}" />
            </div>
            {{-- Mã nguồn vốn --}}
            <div class="col-lg-6 col-md-6">
                <x-form.input label="{{ __('lang.funding_code') }}" name="code" :required="true"
                    placeholder="Nhập {{ __('lang.funding_code') }}" value="{{ $data->code ?? '' }}" />
            </div>
        </div>
        <div class="row my-6" style="margin-top:0.5rem;">
            <div class="col-lg-6 col-md-6">
                <x-form.select label="{{ __('lang.funding_types') }}" name="types" :required="true"
                    :options="config('data.funding_types')" placeholder="-- Chọn loại nguồn vốn --" 
                    value="{{ $data->types ?? '' }}" />
            </div>
            <div class="col-lg-6 col-md-6">
                <x-form.select label="{{ __('lang.funding_plan_year') }}" name="plan_year" :required="true" :options="collect(range(now()->year - 10, now()->year + 50))
                    ->mapWithKeys(fn($year) => [$year => $year])
                    ->toArray()"
                    placeholder="-- Chọn {{ __('lang.funding_plan_year') }} --" value="{{ $data->plan_year ?? '' }}" />
            </div>
        </div>
        <hr class="mt-4">
        <div class="row my-4">
            <div class="col-lg-12 col-md-12 add_title">
                <h5 class=""><strong>{{ __('lang.funding_decision') }}</strong></h5>
            </div>
        </div>
        <div class="row my-6" style="margin-top:0.5rem;">           
            <div class="col-lg-6 col-md-6">
                <x-form.input label="{{ __('lang.funding_decision_number') }}" name="decision_number" :required="true"
                    placeholder="Nhập {{ __('lang.funding_decision_number') }}"
                    value="{{ $data->decision_number ?? '' }}" />
            </div>
            <div class="col-lg-6 col-md-6">
                <x-form.input label="{{ __('lang.funding_decision_date') }}" name="decision_date" :required="true" type="date"
                    placeholder="Nhập {{ __('lang.funding_decision_date') }}"
                    value="{{ $data->decision_date ?? '' }}" />
            </div>
        </div>
        <div class="row my-6" style="margin-top:0.5rem;">
            <div class="col-lg-6 col-md-6">                
                <x-form.input label="{{ __('lang.funding_issuing_authority') }}" name="issuing_authority"
                    :required="true" placeholder="Nhập {{ __('lang.funding_issuing_authority') }}"
                    value="{{ $data->issuing_authority ?? '' }}" />
            </div>
            <div class="col-lg-6 col-md-6 padding-2">                
                <x-form.input label="{{ __('lang.funding_decision_file') }}" name="decision_file" :required="false"
                    type="file" input_classes="_documents" placeholder="Nhập {{ __('lang.funding_decision_file') }}"
                    value="{{ $data->decision_file ?? '' }}" />
            </div>
             <div class="col-lg-12 col-md-12 padding-2 hidden" >                
                <x-form.input label="{{ __('lang.funding_decision_file') }}" name="upload_url" :required="false" id="upload_url"
                    type="hidden" placeholder="Nhập {{ __('lang.funding_decision_file') }}" value="{{ $data->decision_file ?? '' }}" :readonly="true" />                    
            </div>
        </div>
        <hr class="mt-4">
        <div class="row my-6" style="margin-top:0.5rem;">
            {{-- Tổng số vống được phân bổ --}}
            <div class="col-lg-6 col-md-6">
                <x-form.input label="{{ __('lang.funding_total_allocated_amount') }}" name="total_allocated_amount" :is_price_input="true"
                    :required="true" placeholder="Nhập {{ __('lang.funding_total_allocated_amount') }}"
                    value="{{ $data->total_allocated_amount ?? '' }}" />
            </div>
            {{-- Trạng thái --}}
            <div class="col-lg-6 col-md-6">
                <x-form.select label="{{ __('lang.funding_status') }}" name="status" :required="true"
                    :options="config('data.funding_status')" placeholder="-- Chọn trạng thái --" 
                    value="{{ $data->status ?? '' }}" />
            </div>
        </div>
        <div class="row my-6 {{ (!isset($data->status) || $data->status !== 'da_giai_ngan') ? 'hidden' : '' }}" style="margin-top:0.5rem;" id="amounts">
            {{-- Số tiền đã giải ngân --}}
            <div class="col-lg-6 col-md-6">
                <x-form.input label="{{ __('lang.funding_disbursed_amount') }} (VND)" name="disbursed_amount" :is_price_input="true"
                    :required="true" placeholder="Nhập {{ __('lang.funding_disbursed_amount') }}"
                    value="{{ $data->disbursed_amount ?? '' }}" />
            </div>
            {{-- Số tiền còn lại --}}
            <div class="col-lg-6 col-md-6 padding-2">
                <x-form.input label="{{ __('lang.funding_remaining_amount') }} (VND)" name="remaining_amount" :is_price_input="true"
                    :required="true" placeholder="Nhập {{ __('lang.funding_remaining_amount') }}"
                    value="{{ $data->remaining_amount ?? '' }}" />
            </div>
        </div>
        <div class="row my-6" style="margin-top:0.5rem;">
            {{-- Mục đích sử dụng vốn --}}
                        <div class="col-lg-12 col-md-12">
                <x-form.textarea label="{{ __('lang.funding_purpose') }}" 
                name="purpose" textarea_classes="auto-resize" :required="true" rows="4" 
                value="{{ $data->purpose ?? ''}}"/>
            </div>
            {{-- Đơn vị quản lý nguồn vốn --}}
            <div class="col-lg-12 col-md-12">
                <x-form.input label="{{ __('lang.funding_management_unit') }}" name="management_unit" type="text"
                :required="true" placeholder="Nhập {{ __('lang.funding_management_unit') }}"
                value="{{ $data->management_unit ?? '' }}" />
            </div>
            {{-- Ghi chú --}}
            <div class="col-lg-12 col-md-12">
                <x-form.textarea label="{{ __('lang.funding_notes') }}" 
                name="notes" textarea_classes="auto-resize" :required="true" rows="4" 
                value="{{ $data->notes ?? '' }}"/>
            </div>
        </div>
    </div>
</div>

<script>
    // Lắng nghe sự kiện thay đổi của select status
// Lắng nghe sự kiện thay đổi của select status
document.getElementById('status').addEventListener('change', function() {
    const amountsDiv = document.getElementById('amounts');
    if (this.value === 'da_giai_ngan') {        
        amountsDiv.classList.remove('hidden');    
    } else {        
        amountsDiv.classList.add('hidden');       
    }
});

// Nếu cần xử lý khi trang vừa load
document.addEventListener('DOMContentLoaded', function() {
    const statusSelect = document.getElementById('status');
    const amountsDiv = document.getElementById('amounts');
    
    // Kiểm tra giá trị hiện tại của status khi load trang
    if (statusSelect.value === 'da_giai_ngan') {
        amountsDiv.classList.remove('hidden');
    } else {
        amountsDiv.classList.add('hidden');
    }
});

// Input file thay đổi
$('#decision_file').on('change', function() {
    let file = this.files[0];   
    // Kiểm tra xem có file được chọn không
    if (!file) {
        NX.notification({
            'type': 'error',            
            'message': 'Vui lòng chọn tệp upload',
        });          
        return;
    }
    
    // Kiểm tra kích thước file (ví dụ: tối đa 10MB)
    let maxSize = 20 * 1024 * 1024; // 20MB
    if (file.size > maxSize) {
        NX.notification({
            'type': 'error',            
            'message': 'File quá lớn. Kích thước tối đa là 200MB',
        });        
        return;
    }    
   
    // Kiểm tra loại file (ví dụ: chỉ cho phép PDF, DOC, DOCX)
    let allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
    if (!allowedTypes.includes(file.type)) {
        NX.notification({
            'type': 'error',            
            'message': 'Loại file không được hỗ trợ. Vui lòng chọn file PDF hoặc Word',
        });             
        return;
    }
    
    // Tạo FormData để gửi file
    let formData = new FormData();
    formData.append('decision_file', file);
    formData.append('_token', $('meta[name="csrf-token"]').attr('content')); // Nếu dùng Laravel       
    const input = document.querySelector('#upload_url');
    
    // Gửi file lên server bằng AJAX
    $.ajax({
        url: '/funding-source/upload-file', // Thay đổi URL của server
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        beforeSend: function() {
                        
        },
        success: function(res) {        
            let data = null;
            data = JSON.parse(res);                                    
            input.setAttribute('value', data.filePath);
            NX.notification({
                'type': 'success',            
                'message': data.message,
            });
        },
        error: function(error) {
            NX.notification({
                'type': 'error',            
                'message': error.message,
            });
        }        
    });
});

</script>


