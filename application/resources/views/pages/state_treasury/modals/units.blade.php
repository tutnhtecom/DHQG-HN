<div class="row">
    <div class="col-lg-12 col-md-12 add_title">
        <h5 class=""><strong>Thông tin đơn vị</strong></h5>
    </div>
</div>
<div class="row my-6" style="margin-top:1rem;">
    <div class="col-lg-6 col-md-6">
        <label class="text-left control-label col-form-label required">Tên cơ quan/ đơn vị *</label>
        <div>
            <input type="text" class="form-control form-control-sm" name="unit_name" value="{{ $data->unit_name ?? '' }}">
        </div>
    </div>
    <div class="col-lg-6 col-md-6">
        <label class="text-left control-label col-form-label">Mã số đơn vị</label>
        <div>
            <input type="text" class="form-control form-control-sm" name="unit_code" value="{{ $data->unit_code ?? '' }}">
        </div>
    </div>
    <div class="col-lg-12">
        <label class="text-left control-label col-form-label required">Địa chỉ </label>
        <div>
            <input type="text" class="form-control form-control-sm" name="unit_address" value="{{ $data->unit_address ?? '' }}">
        </div>
    </div>
</div>
