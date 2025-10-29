<div class="space-y-2">
    <h5 class="text-primary font-weight-600 text-[17px]">I. Thông tin chung</h5>
    <div class="grid grid-cols-2 gap-4">
        <x-form.input
            label="Tên cơ quan/đơn vị lập kết hoạch"
            name="agency_name"
            :required="true"
            placeholder="Tên cơ quan/đơn vị lập kết hoạch"
            :value="$_('agency_name')"
        />
        <x-form.input
            label="Mã số đơn vị"
            name="agency_code"
            :required="true"
            placeholder="Mã số đơn vị"
            :value="$_('agency_code')"
        />
        <x-form.input
            label="Địa chỉ liên hệ"
            name="agency_address"
            :required="true"
            placeholder="Địa chỉ liên hệ"
            :value="$_('agency_address')"
        />
        <x-form.input
            label="Người lập biểu"
            name="creator_name"
            :required="true"
            placeholder="Tên người lập biểu"
            :value="$_('creator_name')"
        />
        <x-form.input
            label="Chức vụ người lập biểu"
            name="creator_position"
            :required="true"
            placeholder="Chức vụ người lập biểu"
            :value="$_('creator_position')"
        />
        <x-form.input
            label="Số điện thoại liên hệ"
            name="contact_phone"
            :required="true"
            placeholder="Số điện thoại liên hệ"
            :value="$_('contact_phone')"
        />
        <x-form.input
            label="Email liên hệ"
            type="email"
            name="contact_email"
            :required="true"
            placeholder="Email liên hệ"
            :value="$_('contact_email')"
        />
    </div>
</div>
