<div class="modal overflow-hidden" role="dialog" aria-labelledby="foo" id="commonModal" {!! clean(runtimeAllowCloseModalOptions()) !!}>
    <div class="modal-dialog" id="commonModalContainer">
        <form action="" method="post" id="commonModalForm" class="form-horizontal">
            <div class="modal-content" id="modal-content">
                <div class="modal-header" id="commonModalHeader">
                    <div class="commonModalHeader__node">
                        <h4 class="modal-title" id="commonModalTitle"></h4>
                        <button type="button" class="close" data-dismiss="modal" id="commonModalCloseIcon">
                            <i class="ti-close"></i>
                        </button>
                        <span class="close x-extra-close-icon" data-dismiss="modal" id="commonModalExtraCloseIcon">
                            <i class="ti-close"></i>
                        </span>
                    </div>
                </div>
                <div class="" style="max-height: 78vh; overflow-y: auto;">
                    <div class="modal-body" id="commonModalBody" style="margin-top:0;"></div>
                </div>
                <div class="modal-footer" id="commonModalFooter">
                    <button type="button" id="commonModalCloseButton"
                        class="btn btn-rounded-x btn-secondary waves-effect text-left" data-dismiss="modal">
                        {{ cleanLang(__('lang.close')) }}
                    </button>
                    <button type="submit" id="commonModalSubmitButton"
                        class="btn btn-rounded-x btn-primary waves-effect text-left commonModalSubmitButton"
                        data-url="" data-loading-target="" data-ajax-type="POST"
                        data-on-start-submit-button="disable">
                        {{ cleanLang(__('lang.submit')) }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
