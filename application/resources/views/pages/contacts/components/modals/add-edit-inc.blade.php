@php
    $select_yes_no = [
        '' => '-- ' . __('lang.select') . ' --',
        'yes' => __('lang.yes'),
        'no' => __('lang.no'),
    ];
    $data_type = [
        '' => '-- ' . __('lang.select') . ' --',
        'client' => __('lang.client'),
        'team' => __('lang.team'),
        'contact' => __('lang.contact'),
    ];
    $data_status = [
        '' => '-- ' . __('lang.select') . ' --',
        'active' => __('lang.active'),        
    ];

    if(isset($user->id)) {
        $data_status [ 'suspended'] = __('lang.suspended');
        $data_status [ 'deleted']   = __('lang.deleted');        
    }

@endphp
<div class="row">
    <div class="col-lg-12">        
        {{-- Họ và tên --}}
        <div class="row">
            <div class="col-lg-6 col-md-6">
                <x-form.input
                    label="{{ __('lang.first_name') }}"
                    name="first_name"
                    placeholder="Nhập {{ __('lang.first_name') }}"
                    value="{{ $user->first_name ?? '' }}"
                />
            </div>
            <div class="col-lg-6 col-md-6">
                <x-form.input
                    label="{{ __('lang.last_name') }}"
                    name="last_name"
                    placeholder="Nhập {{ __('lang.last_name') }}"
                    value="{{ $user->last_name ?? '' }}"
                />
            </div>
        </div>
        {{-- Mã định danh + avatar --}}
        <div class="row">
            <div class="col-lg-6 col-md-6">
                <x-form.input
                    label="{{ __('lang.position') }}"
                    name="position"
                    placeholder="Nhập {{ __('lang.position') }}"
                    value="{{ $user->position ?? '' }}"
                />
            </div>
            <div class="col-lg-6 col-md-6">
                <x-form.input
                    label="{{ __('lang.avatar_filename') }}"
                    type="file"
                    name="avatar_filename"
                    placeholder="Nhập {{ __('lang.file_name') }}"
                    value="{{ $user->avatar_filename ?? '' }}"
                    input_classes="documents"
                    accept="image/*"
                />
                <x-form.input
                    type="hidden"
                    name="upload_file_url"
                    placeholder="Nhập {{ __('lang.file_name') }}"
                    value="{{ $user->avatar_filename ?? '' }}"
                    input_classes="documents"
                    :readonly="true"
                />
            </div>           
        </div>
        {{-- Email + Phone --}}
        <div class="row">
            <div class="col-lg-6 col-md-6">
                <x-form.input
                    label="{{ __('lang.email') }}"
                    input_classes="pt-0 mt-0"
                    name="email"
                    :required="true"
                    placeholder="Nhập {{ __('lang.email') }}"
                    value="{{ $user->email ?? '' }}"
                />
            </div>
            <div class="col-lg-6 col-md-6">
                <x-form.input
                    label="{{ __('lang.phone') }}"
                    name="phone"
                    placeholder="Nhập {{ __('lang.phone') }}"
                    value="{{ $user->phone ?? '' }}"
                />
            </div>
        </div>
        {{-- Quyền quản trị viên  + Chủ tài khoản --}}
        <div class="row">
            <div class="col-lg-6 col-md-6">
                <x-form.select
                    label="{{ __('lang.primary_admin') }}"
                    name="primary_admin"
                    :options="$select_yes_no"
                    value="{{ $user->primary_admin ?? 'no' }}"
                />
            </div>
            <div class="col-lg-6 col-md-6">
                <x-form.select
                    label="{{ __('lang.account_owner') }}"
                    name="account_owner"
                    :options="$select_yes_no"
                    value="{{ $user->account_owner ?? 'no' }}"
                    
                />
            </div>
        </div>
        {{-- Loại khách hàng  + mã khách hàng --}}
        <div class="row">
            <div class="col-lg-6 col-md-6">
                <x-form.select
                    label="{{ __('lang.type') }}"
                    name="type"
                    id="users_type"
                    :options="$data_type"
                    value="{{ $user->type ?? 'client' }}"
                />
            </div>
            <div class="col-lg-6 col-md-6">
                <x-form.input
                    label="{{ __('lang.clientid') }}"
                    name="clientid"
                    placeholder="Nhập {{ __('lang.clientid') }}"
                    value="{{ $user->clientid ?? '' }}"
                    :disabled="isset($user->type) && $user->type == 'client' ? false : true"
                />
            </div>
        </div>
        {{-- Tình trạng + Vai trò --}}
        <div class="row">
            <div class="col-lg-6 col-md-6">
                <x-form.select
                    label="{{ __('lang.status') }}"
                    name="status"
                    :options="$data_status"
                    value="{{ $user->status ?? 'active' }}"
                />
            </div>
            <div class="col-lg-6 col-md-6">
                <x-form.select
                    label="{{ __('lang.roles') }}"
                    name="role_id"
                    :options="$role ?? []"
                    value="{{ $user->role_id ?? '' }}"
                />
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6 col-md-6">
                <x-form.select
                    label="{{ __('lang.dashboard_access') }}"
                    name="dashboard_access"
                    :options="$select_yes_no"
                    value="{{ $user->dashboard_access ?? 'no' }}"
                />
            </div>
            <div class="col-lg-6 col-md-6">
                <x-form.select
                    label="{{ __('lang.welcome_email_sent') }}"
                    name="welcome_email_sent"
                    :options="$select_yes_no"
                    value="{{ $user->welcome_email_sent ?? 'no' }}"
                />
            </div>
        </div>
    </div>
</div>
