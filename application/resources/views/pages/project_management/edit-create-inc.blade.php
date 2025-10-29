<div
    class = "row"
    id    = "create_edit_inc"
>
    <div
        class = "col-md-4 left-column mt-3"
        id    = "left-column"
    >
        @include('pm::components.create_info_left')
    </div>

    <!-- CỘT 2: 3 Tabs (Thông tin, Tiến độ, Hồ sơ) -->
    <div
        class = "col-md-8 right-column"
        id    = "right-column"
    >
        @include('pm::components.create_info_right')
    </div>
</div>

<script>
    window.multiRowForm?.init();   
</script>
