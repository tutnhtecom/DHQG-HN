@csrf()

<div class="space-y-2 pb-5">
  <div class="space-y-2">
    <h5 class="text-primary font-weight-600 text-[17px]">Thông tin chung</h5>
    <x-form.input label="Category" name="category" :required="true" />
    <x-form.input label="Name" name="name" :required="true" />
  </div>
  <hr />
  <div class="mt-4">
    <h5 class="text-primary font-weight-600 text-[17px]">1. Giá ước tính cho từng giai đoạn</h5>
    <div class="multi-row-form">
      <div class="grid grid-cols-2 gap-4">
        <x-form.input label="Tiêu đề của giai đoạn" name="phases[0].title" :required="true" />
        <x-form.input label="Giá của giai đoạn" name="phases[0].price" :required="true" />
      </div>
    </div>
  </div>
  <hr />
  <div class="mt-4">
    <h5 class="text-primary font-weight-600 text-[17px]">2. Giá ước tính cho từng giai đoạn</h5>
    <div class="multi-row-form">
      <div class="grid grid-cols-2 gap-4">
        <x-form.input label="Tiêu đề của giai đoạn" name="phases_2[0].title" id="phases_2_title" :required="true" />
        <x-form.input label="Giá của giai đoạn" name="phases_2[0].price" id="phases_2_price" :required="true" />
      </div>
    </div>
  </div>
  <hr />
  <div class="mt-4">
    <h5 class="text-primary font-weight-600 text-[17px]">Something 1</h5>
    <div class="multi-row-form">
      <x-form.input label="Something 1 title" name="something_1[0]" :required="true" />
    </div>
  </div>
  <hr />
  <div class="mt-4">
    <h5 class="text-primary font-weight-600 text-[17px]">Something 2</h5>
    <div class="multi-row-form">
      <x-form.input label="Something 2 title" name="something_2[0]" id="something_2" :required="true" />
    </div>
  </div>
</div>

<script>
  window.multiRowForm?.init();

  $("#commonModalForm").validate().destroy();
  $("#commonModalForm").validate({
    rules: {},
    submitHandler: function(form) {
      nxAjaxUxRequest($("#commonModalSubmitButton"));
    }
  });
</script>
