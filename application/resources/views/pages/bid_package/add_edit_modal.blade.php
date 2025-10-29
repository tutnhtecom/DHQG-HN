<?php
use App\Models\BidPackageManagement;

$selectionMethodOptions = BidPackageManagement::SELECTION_METHODS;
$contractTypeOptions = BidPackageManagement::CONTRACT_TYPES;
$contractorSelectionMethodOptions = BidPackageManagement::CONSTRACTOR_SELECTION_METHODS;

$_ = fn($name, $default = '') => $data->get($name, $default);

$__ = fn($name) => ($value = $data->get($name))
    ? date('Y-m-d', strtotime($value))
    : '';

$defaultPhases = array_map(function($item) {
  $item['price'] = formatMoney($item['price']);
  return $item;
}, $_('phases', []));

$defaultAdditionalPurchases = array_map(function($item) {
    $item['estimated_price'] = formatMoney($item['estimated_price']);
    return $item;
}, $_('additional_purchases', []));

$defaultTechnicalRequirements = $_('technical_requirements', []);
?>

<div class="space-y-2 pb-5">
  <div class="space-y-2">
    <h5 class="text-primary font-weight-600 text-[17px]">Thông tin chung</h5>
    <div class="grid grid-cols-2 gap-4">
      <x-form.input
        label="Tên gói thầu"
        name="name"
        :required="true"
        :value="$_('name')"
      />
      <x-form.input
        label="Số hiệu gói thầu"
        name="code"
        :required="true"
        :value="$_('code')"
      />
    </div>
    <div class="grid grid-cols-2 gap-4">
      <x-form.input
        label="Số E-TBMT"
        name="e_tbmt"
        :required="true"
        :value="$_('e_tbmt')"
      />
      <x-form.input
        label="Dự án"
        name="project"
        :required="true"
        :value="$_('project')"
      />
    </div>
    <x-form.textarea
      label="Nội dung, phạm vi công việc của gói thầu"
      name="content"
      textarea_classes="auto-resize"
      :required="true"
      rows="4"
      :value="$_('content')"
    />
    <x-form.input
      label="Giá gói thầu"
      name="price"
      :required="true"
      :is_price_input="true"
      :value="formatMoney($_('price'))"
    />
    <div class="grid grid-cols-2 gap-4">
      <x-form.select
        label="Nguồn vốn"
        name="capital_source"
        :required="true"
        :options="['1' => 'Nguồn vốn 1', '2' => 'Nguồn vốn 2']"
        placeholder="--Nguồn vốn--"
        :value="$_('capital_source')"
      />
      <x-form.select
        label="Loại hợp đồng"
        name="contract_type"
        :required="true"
        :options="$contractTypeOptions"
        placeholder="--Loại hợp đồng--"
        :value="$_('contract_type')"
      />
    </div>
    <div class="grid grid-cols-2 gap-4">
      <x-form.select
        label="Hình thức lựa chọn nhà thầu"
        name="selection_method"
        :required="true"
        :options="$selectionMethodOptions"
        placeholder="--Nguồn vốn--"
        :value="$_('selection_method')"
      />
      <x-form.select
        label="Phương thức lựa chọn nhà thầu"
        name="contractor_selection_method"
        :required="true"
        :options="$contractorSelectionMethodOptions"
        placeholder="--Phương thức lựa chọn nhà thầu--"
        :value="$_('contractor_selection_method')"
      />
    </div>
  </div>
  <hr />
  <div class="mt-4">
    <h5 class="text-primary font-weight-600 text-[17px]">
      Giá ước tính cho từng giai đoạn
    </h5>
    <div class="multi-row-form" data-default-value="{{ json_encode($defaultPhases) }}">
      <div class="grid grid-cols-2 gap-4">
        <x-form.input
          label="Tiêu đề của giai đoạn"
          name="phases[0][title]"
          :required="true"
        />
        <x-form.input
          label="Giá của giai đoạn"
          name="phases[0][price]"
          :required="true"
          :is_price_input="true"
        />
      </div>
    </div>
  </div>
  <hr />
  <div class="mt-4">
    <h5 class="text-primary font-weight-600 text-[17px]">
        Thời gian thực hiện gói thầu
    </h5>
    <div class="grid grid-cols-2 gap-4">
      <x-form.date
        label="Từ ngày"
        name="start_date"
        :required="true"
        :value="$_('start_date')"
      />
      <x-form.date
        label="Đến ngày"
        name="end_date"
        :required="true"
        :value="$_('end_date')"
      />
    </div>
  </div>
  <hr />
  <div class="grid grid-cols-2 gap-4">
    <x-form.radio
      label="Giám sát hoạt động đấu thầu"
      name="is_monitored"
      :required="true"
      group_classes="radio-group-row"
      :value="$_('is_monitored', true) ? '1' : '0'"
      :options="['1' => 'Có', '0' => 'Không']"
    />
    <x-form.radio
      label="Có tùy chọn mua thêm không?"
      name="has_additional_purchase"
      :required="true"
      group_classes="radio-group-row"
      :value="$_('has_additional_purchase', false) ? '1' : '0'"
      :options="['1' => 'Có', '0' => 'Không']"
    />
  </div>
  <div
    class="additional-purchase-section"
    style="{{ $_('has_additional_purchase', false) ? '' : 'display: none;'  }}"
  >
    <hr />
    <div class="mt-4">
      <h5 class="mb-0 text-primary font-weight-600 text-[17px]">
          Nội dung mua thêm
      </h5>
      <div class="multi-row-form" data-default-value="{{ json_encode($defaultAdditionalPurchases) }}">
        <div class="grid grid-cols-2 gap-4">
          <x-form.input
            label="Nội dung"
            name="additional_purchases[0][content]"
          />
          <x-form.input
            label="Giá trị ước tính"
            name="additional_purchases[0][]"
            :is_price_input="true"
          />
        </div>
      </div>
    </div>
  </div>
  <hr />
  <div class="mt-4">
    <h5 class="mb-0 text-primary font-weight-600 text-[17px]">
        Yêu cầu về kỹ thuật
    </h5>
    <div class="multi-row-form" data-default-value="{{ json_encode($defaultTechnicalRequirements) }}">
      <div class="grid grid-cols-5 gap-4">
        <x-form.input
          label="Tiêu đề yêu cầu"
          classes="col-span-2"
          name="technical_requirements[0][title]"
          :required="true"
        />
        <div class="col-span-3">
          <x-form.textarea
            label="Nội dung yêu cầu"
            name="technical_requirements[0][content]"
            :rows="2"
            textarea_classes="auto-resize mb-1"
          />
          <x-form.input
            name="technical_requirements[0][file_path]"
            type="file"
          />
        </div>
      </div>
    </div>
  </div>
  <hr />
  <div class="space-y-4">
    <h5 class="mb-0 text-primary font-weight-600">
      Thông tin quy trình thực hiện
    </h5>
    <div class="space-y-4">
      <div>
        <h5 class="mb-0 text-primary font-weight-500">
          Lập kế hoạch lựa chọn nhà thầu
        </h5>
        <div class="grid grid-cols-2 gap-4">
          <x-form.date
            label="Từ ngày"
            name="plan_start_date"
            label_classes="pb-0"
            :required="true"
            :value="$_('plan_start_date')"
          />
          <x-form.date
            label="Đến ngày"
            name="plan_end_date"
            label_classes="pb-0"
            :required="true"
            :value="$_('plan_end_date')"
          />
        </div>
      </div>
      <div>
        <h5 class="mb-0 text-primary font-weight-500">
          Chuẩn bị hồ sơ mời thầu
        </h5>
        <div class="grid grid-cols-2 gap-4">
          <x-form.date
            label="Từ ngày"
            name="prepare_start_date"
            label_classes="pb-0"
            :required="true"
            :value="$_('prepare_start_date')"
          />
          <x-form.date
            label="Đến ngày"
            name="prepare_end_date"
            label_classes="pb-0"
            :required="true"
            :value="$_('prepare_end_date')"
          />
        </div>
      </div>
      <div>
        <h5 class="mb-0 text-primary font-weight-500">
          Phát hành hồ sơ mời thầu
        </h5>
        <div class="grid grid-cols-2 gap-4">
          <x-form.date
            label="Từ ngày"
            name="release_start_date"
            label_classes="pb-0"
            :required="true"
            :value="$_('release_start_date')"
          />
          <x-form.date
            label="Đến ngày"
            name="release_end_date"
            label_classes="pb-0"
            :required="true"
            :value="$_('release_end_date')"
          />
        </div>
      </div>
      <div>
        <h5 class="mb-0 text-primary font-weight-500">
          Nhận hồ sơ dự thầu
        </h5>
        <div class="grid grid-cols-2 gap-4">
          <x-form.date
            label="Hạn chót - ngày"
            name="submission_deadline"
            label_classes="pb-0"
            :required="true"
            :value="$_('submission_deadline')"
          />
          <x-form.time
            label="Hạn chót - giờ"
            name="submission_time"
            label_classes="pb-0"
            :required="true"
            :value="$_('submission_time')"
          />
        </div>
      </div>
      <div class="grid grid-cols-2 gap-4">
        <x-form.date
          label="Mở thầu"
          name="opening_date"
          label_classes="text-[16px]"
          :required="true"
          :value="$_('opening_date')"
        />
      </div>
      <div>
        <h5 class="mb-0 text-primary font-weight-500">
          Đánh giá hồ sơ dự thầu
        </h5>
        <div class="grid grid-cols-2 gap-4">
          <x-form.date
            label="Từ ngày"
            name="evaluation_start_date"
            label_classes="pb-0"
            :required="true"
            :value="$_('evaluation_start_date')"
          />
          <x-form.date
            label="Đến ngày"
            name="evaluation_end_date"
            label_classes="pb-0"
            :required="true"
            :value="$_('evaluation_end_date')"
          />
        </div>
      </div>
      <div class="grid grid-cols-2 gap-4">
        <x-form.date
          label="Phê duyệt kết quả lựa chọn nhà thầu"
          name="approval_date"
          label_classes="text-[16px]"
          :required="true"
          :value="$_('approval_date')"
        />
      </div>
    </div>
  </div>
  <hr />
  <div>
    <h5 class="text-primary font-weight-600 text-[17px]">Ghi chú</h5>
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

  $('input[name="has_additional_purchase"]').on('change', function() {
    if ($(this).val() == '1') {
      $('.additional-purchase-section').slideDown();
    } else {
      $('.additional-purchase-section').slideUp();
    }
  });
</script>
