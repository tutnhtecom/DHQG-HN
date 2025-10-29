@php
    $options = [
        '1' => __('lang.activate'),
        '0' => __('lang.not_activate'),
    ];
@endphp
<div class = "row">
    <div class = "col-lg-6 col-lg-6">
        <x-form.input
            label="{{ __('lang.role_name') }}"
            lable_classes="style_input_name"
            name="role_name"
            :required="true"
            placeholder="Nhập {{ __('lang.role_name') }}"
            value="{{ $roles->role_name ?? '' }}"
            input_classes="mt-1"
        />
        <x-form.input
            type="hidden"
            name="role_slug"
            :required="true"
            placeholder="Nhập {{ __('lang.role_slug') }}"
            value="{{ $roles->role_slug ?? '' }}"
            input_classes="mt-1"
        />
    </div>
    <div class="col-lg-6 col-md-6">
        <x-form.radio
            label="{{ __('lang.status') }}"
            name="role_status"
            :options="$options"
            value="{{ $roles->role_status ?? 1 }}"
        />
        <x-form.input
            type="hidden"
            name="input_role_status"
            placeholder="Nhập {{ __('lang.role_name') }}"
            value="{{ $roles->role_status ?? '' }}"
        />
    </div>
</div>
<style>
    #chkStatus {
        display: flex;
        justify-content: center;
    }

    #commonModalBody>.form-input-group>label {
        font-weight: bold;
    }
</style>
<script>
    // Thay đổi trạng thái
    document.querySelectorAll('input[name="role_status"]').forEach(el => {
        el.addEventListener('change', function() {            
            $('input[name="input_role_status"]').val(this.value);
        })
    })
    // Thay đổi tên vai trò
    document.querySelectorAll('input[name="role_name"]').forEach(el => {
        el.addEventListener('change', function() {
            let role_slug = strSlug(this.value, "_");            
            $('input[name="role_slug"]').val(role_slug)
        })
    })

    function slugify(str) {
        return str
            .toString()
            .normalize('NFD') // tách dấu
            .replace(/[\u0300-\u036f]/g, '') // xóa dấu
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\- ]/g, '') // bỏ ký tự đặc biệt
            .replace(/\s+/g, '-') // đổi khoảng trắng thành dấu -
            .replace(/-+/g, '-') // bỏ dấu - thừa
    }
function strSlug(str, delimiter = "_") {
    return str
        .normalize("NFD")                   // tách dấu
        .replace(/[\u0300-\u036f]/g, "")    // xóa dấu
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9]+/g, delimiter)  // thay ký tự đặc biệt bằng delimiter
        .replace(new RegExp(`\\${delimiter}+`, "g"), delimiter) // bỏ delimiter thừa
        .replace(new RegExp(`^\\${delimiter}|\\${delimiter}$`, "g"), ""); // bỏ đầu/cuối
}
</script>
