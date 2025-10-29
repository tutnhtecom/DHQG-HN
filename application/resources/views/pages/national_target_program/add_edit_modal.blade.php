<div class="space-y-2 pb-5">
  <div class="space-y-2">
    <h5 class="text-primary font-weight-600 text-[17px]">Thông tin chung</h5>
    <div class="grid grid-cols-2 gap-4">
      <x-form.input
        label="Tên chương trình"
        name="name"
        :required="true"
      />
      <x-form.input
        label="Mã chương trình"
        name="code"
        :required="true"
      />
    </div>
    <div class="grid grid-cols-2 gap-4">
      <x-form.input
        label="Số quyết định"
        name="e_tbmt"
        :required="true"
      />
      <x-form.date
        label="Ngày quyết định"
        name="start_date"
        :required="true"
      />
    </div>
    <div class="grid grid-cols-2 gap-4">
      <x-form.select
        label="Cơ quan ban hành"
        name="capital_source"
        :required="true"
        :options="[
            '1' => 'Thủ tướng Chính phủ',
            '2' => 'Bộ Kế hoạch và Đầu tư',
        ]"
        placeholder="--Cơ quan ban hành--"
      />
      <x-form.date
        label="File quyết định"
        type="file"
        name="start_date_1"
      />
    </div>
    <x-form.textarea
      label="Mục tiêu chính"
      name="content"
      textarea_classes="auto-resize"
      :required="true"
      rows="4"
    />
    <x-form.textarea
      label="Phạm vi thực hiện"
      name="content"
      textarea_classes="auto-resize"
      :required="true"
      rows="4"
    />
    <div>
      <h5 class="mb-0 text-primary font-weight-500">
        Thời gian thực hiện
      </h5>
      <div class="grid grid-cols-2 gap-4">
        <x-form.date
          label="Từ ngày"
          name="evaluation_start_date"
          label_classes="pb-0"
          :required="true"
        />
        <x-form.date
          label="Đến ngày"
          name="evaluation_end_date"
          label_classes="pb-0"
          :required="true"
        />
      </div>
    </div>
    <div class="mt-4">
      <h5 class="text-primary font-weight-600 text-[17px]">
        Nguồn vốn thực hiện
      </h5>
      <div class="multi-row-form">
        <div class="grid grid-cols-2 gap-4">
          <x-form.input
            label="Tên nguồn vốn"
            name="phases[0][title]"
            :required="true"
          />
          <x-form.input
            label="Giá trị"
            name="phases[0][price]"
            :required="true"
            :is_price_input="true"
          />
        </div>
      </div>
    </div>
    <x-form.input
      label="Cơ quan quản lý"
      name="phases[0][title]"
      placeholder="Ban Dân tộc tỉnh [tên tỉnh], Bộ Nông nghiệp và Phát triển nông thôn, ..."
      :required="true"
    />
    <x-form.select
      label="Tài khoản nhận vốn"
      name="capital_source"
      :required="true"
      :options="[]"
      placeholder="--Chọn từ danh sách nguồn vốn--"
    />
    <div class="mt-4">
      <h5 class="text-primary font-weight-600 text-[17px]">
        Các dự án thành phần
      </h5>
      <div class="multi-row-form">
        <x-form.input
            label="Tên dự án"
            name="phases[0][sadsad]"
            :required="true"
          />
      </div>
    </div>
  </div>
</div>

<script>
  window.multiRowForm?.init();
  window.vnuForm?.initValidate('#commonModalForm', '#commonModalSubmitButton');
</script>
