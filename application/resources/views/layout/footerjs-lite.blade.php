<!--ALL THIRD PART JAVASCRIPTS-->
<script src="public/vendor/js/vendor-lite.footer.js?v={{ config('system.versioning') }}"></script>

<!--nextloop.core.js-->
<script src="public/js/core/ajax.js?v={{ config('system.versioning') }}"></script>

<!--MAIN JS - AT END-->
<script src="public/js/core/boot-lite.js?v={{ config('system.versioning') }}"></script>

<!--[modules] js includes-->
{!! config('js.modules') !!}

<!--Custom script-->
<script type="text/javascript" src="/public/js/autosize.min.js?v={{ config('system.versioning') }}"></script>
<script type="text/javascript" src="/public/js/app.js?v={{ config('system.versioning') }}"></script>
<script type="text/javascript" src="/public/js/project_management/vnu_custom.js?v={{ config('system.versioning') }}"></script>
