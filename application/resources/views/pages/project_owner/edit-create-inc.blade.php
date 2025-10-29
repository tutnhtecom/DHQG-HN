<div class="row ">
    <div class="col-lg-12 col-md-12">
        {{-- Thông tin về nhà đầu tư --}}
        {{-- --------------------------------------------------------------------------------------------------------------------- --}}
        <div class="row">
            <div class="col-lg-12 col-md-12 add_title" style="margin-top:1rem;">
                <h5 class=""><strong>{{ __('lang.project_owner_info') }}</strong></h5>
            </div>
        </div>
        <div class="row my-6" style="margin-top:1rem;">
            <div class="col-lg-6 col-md-6" id="project_owner_investor_name">
                <label class="text-left control-label col-form-label required">                    
                    {{__('lang.investor_name')}}
                    <span style="color:red">*</span>
                </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="investor_name"
                        value="{{ $data->investor_name ?? '' }}" required placeholder="Nhập tên nhà đầu tư">
                </div>
                <p class="error-input mt-2"></p>
            </div>

            <div class="col-lg-6 col-md-6" id="project_owner_investor_type">
                <label class="text-left control-label col-form-label required">
                    {{__('lang.investor_type')}}
                     <span style="color:red">*</span>
                </label>
                <div>                    
                    <select class="form-control form-control-sm" name="investor_type" required>
                        <option value="">-- {{ __('lang.select') }} {{ __('lang.investor_type') }} --</option>
                        <option value="doanh_nghiep_viet_nam" {{ ($data->investor_type ?? '') == 'doanh_nghiep_viet_nam' ? 'selected' : '' }}>
                            {{ __('lang.vietnamese_enterprise') }}
                        </option>
                        <option value="nha_dau_tu_nuoc_ngoai" {{ ($data->investor_type ?? '') == 'nha_dau_tu_nuoc_ngoai' ? 'selected' : '' }}>
                            {{ __('lang.foreign_investor') }}
                        </option>
                        <option value="to_chuc_kinh_te_co_von_dau_tu_nuoc_ngoai" {{ ($data->investor_type ?? '') == 'to_chuc_kinh_te_co_von_dau_tu_nuoc_ngoai' ? 'selected' : '' }}>
                            {{ __('lang.foreign_invested_economic_organization') }}
                        </option>
                        <option value="ca_nhan_viet_nam" {{ ($data->investor_type ?? '') == 'ca_nhan_viet_nam' ? 'selected' : '' }}>
                            {{ __('lang.vietnamese_individual') }}
                        </option>
                        <option value="ca_nhan_nuoc_ngoai" {{ ($data->investor_type ?? '') == 'ca_nhan_nuoc_ngoai' ? 'selected' : '' }}>
                            {{ __('lang.foreign_individual') }}
                        </option>
                        <option value="lien_danh_nha_dau_tu" {{ ($data->investor_type ?? '') == 'lien_danh_nha_dau_tu' ? 'selected' : '' }}>
                            {{ __('lang.consortium_of_investors') }}
                        </option>
                    </select>

                </div>
                <p class="error-input mt-2"></p>
            </div>

            <div class="col-lg-6 col-md-6" id="project_owner_business_code">
                <label class="text-left control-label col-form-label required">
                     {{__('lang.business_code')}}                    
                    <span style="color:red">*</span>
                </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="business_code" value="{{ $data->business_code ?? '' }}" required 
                    placeholder="Nhập mã số doanh nghiệp hoặc mã số thuế">
                </div>
                <p class="error-input mt-2"></p>
            </div>

            <div class="col-lg-6 col-md-6" id="project_owner_head_office_address">
                <label class="text-left control-label col-form-label required">
                    {{__('lang.head_office_address')}}
                     <span style="color:red">*</span>
                </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="head_office_address"
                        value="{{ $data->head_office_address ?? '' }}" required placeholder="Nhập địa chỉ trụ sở chính">
                </div>
                <p class="error-input mt-2"></p>
            </div>

            <div class="col-lg-6 col-md-6" id="project_owner_contact_person">
                <label class="text-left control-label col-form-label required">
                    {{__('lang.contact_phone')}}
                    <span style="color:red">*</span>
                </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="contact_phone"
                        value="{{ $data->contact_phone ?? '' }}" required placeholder="Nhập số điện thoại liên hệ">
                </div>
                 <p class="error-input mt-2"></p>
            </div>

            <div class="col-lg-6 col-md-6" id="project_owner_contact_email">
                <label class="text-left control-label col-form-label required">
                    {{__('lang.contact_email')}}
                     <span style="color:red">*</span>
                </label>
                <div>
                    <input type="email" class="form-control form-control-sm" name="contact_email"
                        value="{{ $data->contact_email ?? '' }}" required placeholder="Nhập email liên hệ">
                </div>
                <p class="error-input mt-2"></p>
            </div>

            <div class="col-lg-12 col-md-12" id="project_owner_legal_documents">
                <label class="text-left control-label col-form-label col-form-label-attatch-file">
                    {{__('lang.legal_documents')}}
                </label>
                <div>                                        
                    <input type="file" class="form-control form-control-sm documents" 
                           name="legal_documents" accept=".pdf,.doc,.docx,.jpg,.png"
                           value="{{ $data->legal_documents ?? '' }}">                    
                </div>
                <p class="error-input mt-2"></p>
            </div>
        </div>

        {{-- --------------------------------------------------------------------------------------------------------------------- --}}
        <hr style="margin-top:1.5rem;">
        <!-- Phần năng lực tài chính -->
        <div class="row">
            <div class="col-lg-12 col-md-12 add_title" style="margin-top:1rem;">
                <h5 class="">
                    <strong> {{__('lang.financial_capacity_section')}}</strong>
                </h5>
            </div>
        </div>
        <div class="row my-6" style="margin-top:1rem;">
            <div class="col-lg-6 col-md-6" id="project_owner_bank_name">
                <label class="text-left control-label col-form-label required">
                    {{__('lang.equity_capital')}}
                    <span style="color:red">*</span>
                </label>
                <div>
                    <input type="number" step="0.01" class="form-control form-control-sm" name="equity_capital" required  placeholder="Nhập vốn chủ sở hữu"  value="{{ $data->equity_capital ?? '' }}"> 
                </div>
                <p class="error-input mt-2"></p>
            </div>
            <div class="col-lg-6 col-md-6" id="project_owner_bank_account">
                <label class="text-left control-label col-form-label col-form-label-attatch-file"> {{__('lang.financial_documents')}}</label>                
                <input type="file" class="form-control form-control-sm custom-file documents" name="financial_documents" accept=".pdf,.doc,.docx,.jpg,.png">                
                <p class="error-input mt-2"></p>
            </div>            
            <div class="col-lg-12 col-md-12" id="project_owner_capital_mobilization_plan">
                <label class="text-left control-label col-form-label">{{__('lang.capital_mobilization_plan')}}</label>
                <textarea class="form-control form-control-sm" name="capital_mobilization_plan" rows="3" placeholder="Nhập kế hoạch huy động vốn">{{$data->capital_mobilization_plan ?? ''}}</textarea>
                <p class="error-input mt-2"></p>
            </div>
        </div>

        {{-- -------------------------------------------------------------------------------------------------------------------------- --}}
        <hr style="margin-top:1.5rem;">
        {{-- <!-- Phần kinh nghiệm thực hiện dự án --> --}}
        <div class="row">
            <div class="col-lg-12 col-md-12 add_title" style="margin-top:1rem;">
                <h5 class=""><strong>{{ __('lang.project_experience_section') }}</strong></h5>
            </div>
        </div>
        <div class="row my-6" style="margin-top:1rem;">
            <div class="col-lg-6 col-md-6" id="project_owner_similar_projects_count">
                <label class="text-left control-label col-form-label">{{ __('lang.similar_projects_count') }}</label>
                <input type="number" min="0" class="form-control form-control-sm" name="similar_projects_count" placeholder="Nhập số lượng dự án tương tự">
                <p class="error-input mt-2"></p>
            </div>
            <div class="col-lg-6 col-md-6" id="project_owner_experience_documents">
                <label class="text-left control-label col-form-label col-form-label-attatch-file">{{ __('lang.experience_documents') }}</label>
                <input type="file" class="form-control form-control-sm documents" name="experience_documents" accept=".pdf,.doc,.docx,.jpg,.png">
                <p class="error-input mt-2"></p>
            </div>
            <div class="col-lg-12 col-md-12" id="project_owner_experience_description">
                <label class="text-left control-label col-form-label">{{ __('lang.experience_documents') }}</label>                
                <textarea class="form-control form-control-sm" name="experience_description" rows="3" placeholder="Nhập mô tả kinh nghiệm"></textarea>
                <p class="error-input mt-2"></p>
            </div>
        </div>
    </div>
</div>
