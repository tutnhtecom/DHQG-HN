class VnuForm {
  initValidate(formSelector, buttonSubmitSelector, rules = {}) {
    $(formSelector).validate().destroy();
    $(formSelector).validate({
      rules,
      submitHandler: function(form) {
        nxAjaxUxRequest($(buttonSubmitSelector));
      }
    });
  }
}

if (typeof window.vnuForm === 'undefined') {
  window.vnuForm = new VnuForm();
}
