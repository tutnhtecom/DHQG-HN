<?php
use App\Models\Supplier;

$typeOptions = Supplier::TYPE;
$legalStatusOptions = Supplier::LEGAL_STATUS;

$_ = fn($name, $default = '') => $data->get($name, $default);

$__ = fn($name) => ($value = $data->get($name)) ? date('Y-m-d', strtotime($value)) : '';

$typeValue = $_('type', 'individual');
?>

<div class="space-y-2 pb-5">
  <div class="space-y-2">
    <h5 class="text-primary font-weight-600 text-[17px]">I. Thông tin chung</h5>
    <div class="grid grid-cols-2 gap-4">
      <x-form.input
        label="Tên nhà cung cấp"
        name="name"
        :required="true"
        :value="$_('name')"
      />
      <x-form.input
        label="Mã nhà cung cấp"
        name="code"
        :required="true"
        :value="$_('code')"
      />
    </div>
    <x-form.select
      label="Loại nhà cung cấp"
      name="type"
      :required="true"
      :options="$typeOptions"
      :value="$typeValue"
    />
    <x-form.select
      label="Tình trạng pháp lý"
      name="legal_status"
      :required="true"
      :options="$legalStatusOptions"
      placeholder="--Chọn tình trạng pháp lý--"
      :value="$_('legal_status')"
    />
    <x-form.textarea
      label="Địa chỉ trụ sở chính"
      name="head_office_address"
      textarea_classes="auto-resize"
      :required="true"
      rows="2"
      :value="$_('head_office_address')"
    />
  </div>

  <div
    class="organization-section"
    style="{{ in_array($typeValue, ['organization', 'business']) ? '' : 'display: none;' }}"
  >
    <hr />
    <div class="space-y-2">
      <h5 class="text-primary font-weight-600 text-[17px]">
        II.1 Thông tin Tổ chức / Doanh nghiệp
      </h5>
      <x-form.input
        label="Số Giấy chứng nhận ĐKKD / giấy phép hoạt động"
        name="registration_number"
        :value="$_('registration_number')"
      />
      <div class="grid grid-cols-2 gap-4">
        <x-form.date
          label="Ngày cấp"
          name="registration_issue_date"
          :value="$_('registration_issue_date')"
        />
        <x-form.input
          label="Nơi cấp"
          name="registration_issue_place"
          :value="$_('registration_issue_place')"
        />
      </div>
      <x-form.textarea
        label="Ngành nghề kinh doanh / chức năng nhiệm vụ"
        name="business_field"
        textarea_classes="auto-resize"
        rows="3"
        :value="$_('business_field')"
      />
    </div>
  </div>

  <!-- 3b. Doanh nghiệp - Người đại diện -->
  <div
    class="business-section"
    style="{{ in_array($typeValue, ['organization', 'business']) ? '' : 'display: none;' }}"
  >
    <hr />
    <div class="space-y-2">
      <h5 class="text-primary font-weight-600 text-[17px]">
        II.2 Người đại diện theo pháp luật
      </h5>
      <div class="grid grid-cols-2 gap-4">
        <x-form.input
          label="Họ tên người đại diện theo pháp luật"
          name="legal_representative_name"
          :value="$_('legal_representative_name')"
        />
        <x-form.input
          label="Chức vụ"
          name="legal_representative_position"
          :value="$_('legal_representative_position')"
        />
      </div>
      <div class="grid grid-cols-2 gap-4">
        <x-form.input
          label="Số điện thoại liên hệ"
          name="legal_representative_contact_phone"
          :value="$_('legal_representative_contact_phone')"
        />
        <x-form.input
          label="Email"
          name="legal_representative_contact_email"
          type="email"
          :value="$_('legal_representative_contact_email')"
        />
      </div>
    </div>
  </div>

  <!-- 3c. Cá nhân -->
  <div
    class="individual-section"
    style="{{ $typeValue === 'individual' ? '' : 'display: none;' }}"
  >
    <hr />
    <div class="space-y-2">
      <h5 class="text-primary font-weight-600 text-[17px]">
        II. Thông tin cá nhân
      </h5>
      <div class="grid grid-cols-2 gap-4">
        <x-form.input
          label="Số CMND/CCCD/Hộ chiếu"
          name="id_card_number"
          :value="$_('id_card_number')"
        />
        <x-form.date
          label="Ngày sinh"
          name="dob"
          :value="$_('dob')"
        />
      </div>
      <x-form.input
        label="Địa chỉ thường trú"
        name="permanent_address"
        :value="$_('permanent_address')"
      />
      <x-form.textarea
        label="Trình độ chuyên môn / nghiệp vụ"
        name="education_background"
        textarea_classes="auto-resize"
        rows="3"
        :value="$_('education_background')"
      />
      <div class="grid grid-cols-2 gap-4">
        <x-form.radio
          label="Năng lực hành vi dân sự"
          name="military_status"
          :required="true"
          group_classes="radio-group-row"
          :value="$_('military_status', 'sufficient')"
          :options="['sufficient' => 'Đủ', 'insufficient' => 'Không đủ']"
        />
        <x-form.radio
          label="Có bị truy cứu trách nhiệm hình sự không?"
          name="has_criminal_record"
          :required="true"
          group_classes="radio-group-row"
          :value="$_('has_criminal_record', false) ? '1' : '0'"
          :options="['1' => 'Có', '0' => 'Không']"
        />
      </div>
    </div>
  </div>

  <hr />
  <div class="space-y-2">
    <h5 class="text-primary font-weight-600 text-[17px]">
      III. Năng lực và kinh nghiệm
    </h5>
    <h5 class="text-primary font-weight-500">
      1. Doanh thu bình quân 3 năm gần nhất
    </h5>
    <div class="multi-row-form">
      <div class="grid grid-cols-3 gap-4">
        <x-form.input
          label="Năm"
          name="financial_summary[0][year]"
          placeholder="VD: 2023"
        />
        <x-form.input
          label="Doanh thu (VND)"
          name="financial_summary[0][revenue]"
          :is_price_input="true"
        />
        <x-form.input
          label="Tổng tài sản (VND)"
          name="financial_summary[0][total_assets]"
          :is_price_input="true"
        />
      </div>
      <div class="grid grid-cols-1 gap-4">
        <x-form.input
          label="Nợ phải trả (VND)"
          name="financial_summary[0][liabilities]"
          :is_price_input="true"
        />
      </div>
    </div>

    <x-form.file
      label="2. Báo cáo tài chính kiểm toán"
      name="financial_reports[]"
      :multiple="true"
    />

    <div class="mt-4">
      <h5 class="text-primary font-weight-500">
        3. Kinh nghiệm thực hiện
      </h5>
      <div class="multi-row-form">
        <div class="grid grid-cols-2 gap-4">
          <x-form.input
            label="Tên dự án/công trình"
            name="experiences[0][project_name]"
          />
          <x-form.input
            label="Giá trị (VND)"
            name="experiences[0][price_value]"
            :is_price_input="true"
          />
        </div>
        <div class="grid grid-cols-2 gap-4">
          <x-form.input
            label="Chủ đầu tư"
            name="experiences[0][investor]"
          />
          <x-form.input
            label="Thời gian hoàn thành"
            name="experiences[0][completion_time]"
            placeholder="VD: 01/2023 - 12/2023"
          />
        </div>
        <x-form.input
          label="Biên bản nghiệm thu"
          name="experiences[0][evidence_files][]"
          type="file"
          :multiple="true"
        />
      </div>
    </div>

    <x-form.input
      label="4. Chứng chỉ, giấy phép"
      name="certificates[]"
      type="file"
      :multiple="true"
    />
  </div>

  <hr />
  <div>
    <h5 class="text-primary font-weight-600 text-[17px]">IV. Ghi chú</h5>
    <x-form.textarea
      name="notes"
      :rows="4"
      textarea_classes="auto-resize"
      :value="$_('notes')"
    />
  </div>
</div>

<script>
  window.multiRowForm?.init();
  window.vnuForm?.initValidate('#commonModalForm', '#commonModalSubmitButton');

  // Toggle sections based on supplier type
  $('select[name="type"]').on('change', function() {
    const type = $(this).val();

    // Organization section
    if (type === 'organization' || type === 'business') {
      if (!$('.organization-section').is(':visible')) {
        $('.organization-section').slideDown();
      }
      if (!$('.business-section').is(':visible')) {
        $('.business-section').slideDown();
      }
    } else {
      if ($('.organization-section').is(':visible')) {
        $('.organization-section').slideUp();
      }
      if ($('.business-section').is(':visible')) {
        $('.business-section').slideUp();
      }
    }

    // Individual section
    if (type === 'individual') {
      if (!$('.individual-section').is(':visible')) {
        $('.individual-section').slideDown();
      }
    } else {
      if ($('.individual-section').is(':visible')) {
        $('.individual-section').slideUp();
      }
    }
  });
</script>
