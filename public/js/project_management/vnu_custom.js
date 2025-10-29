$(document).on('click', '.pm-details', function () {
  //variables
  var url = $(this).attr('data-url')
  var modal_title = $(this).attr('data-modal-title')
  var action_url = $(this).attr('data-action-url')
  var action_class = $(this).attr('data-action-ajax-class')
  var action_loading_target = $(this).attr('data-action-ajax-loading-target')
  var action_method = $(this).attr('data-action-method')
  var action_type = $(this).attr('data-action-type')
  var action_form_id = $(this).attr('data-action-form-id')
  var add_class = $(this).attr('data-add-class')
  var top_padding = $(this).attr('data-top-padding') //set to 'none'
  var button_loading_annimation = $(this).attr('data-button-loading-annimation')
  var data_max_size = $(this).attr('data-modal-max-size')

  if (data_max_size == '' || data_max_size == null) {
    data_max_size = '75%'
  }

  document
    .getElementById('modal-content')
    .setAttribute('style', 'width: ' + data_max_size)

  //modal-lg modal-sm modal-xl modal-xs
  var modal_size = $(this).attr('data-modal-size')
  if (modal_size == '' || modal_size == null) {
    modal_size = 'modal-xl'
  }

  //objects
  var $button = $('.commonModalSubmitButton')

  //enable button - incase it was previously disable by another function
  $button.prop('disabled', false)

  //set modal size
  $('#commonModalContainer').removeClass('modal-lg modal-sm modal-xl modal-xs')
  $('#commonModalContainer').addClass(modal_size)

  //update form style
  var form_style = $(this).attr('data-form-design')
  if (form_style != '') {
    //remove previous styles
    $('#commonModalForm').removeClass('form-material')
    $('#commonModalForm').addClass(form_style)
  }

  //add custom class
  if (add_class != '') {
    $('#commonModalContainer').addClass(add_class)
  }

  //change title
  $('#commonModalTitle').html(modal_title)
  //reset body
  $('#commonModalBody').html('')
  //hide footer
  $('#commonModalFooter').hide()
  //change form action
  $('#commonModalForm').attr('action', action_url)

  //[submit button] - reset
  $button.show()
  $button.removeClass('js-ajax-ux-request')
  $button.addClass(action_class)
  $button.attr('data-form-id', 'commonModalBody')

  //defaults
  $('#commonModalHeader').show()
  $('#commonModalFooter').show()
  $('#commonModalCloseButton').show()
  $('#commonModalCloseIcon').show()
  $('#commonModalExtraCloseIcon').hide()

  //remove classes
  $('#commonModalCloseIcon').removeClass('on-close-reload-parent')
  $('#commonModalCloseButton').removeClass('on-close-reload-parent')

  //hidden elements
  if ($(this).attr('data-header-visibility') == 'hidden') {
    $('#commonModalHeader').hide()
  }
  if ($(this).attr('data-footer-visibility') == 'hidden') {
    $('#commonModalFooter').hide()
  }
  if ($(this).attr('data-close-button-visibility') == 'hidden') {
    $('#commonModalCloseButton').hide()
  }
  if ($(this).attr('data-header-close-icon') == 'hidden') {
    $('#commonModalCloseIcon').hide()
  }
  if ($(this).attr('data-header-extra-close-icon') == 'visible') {
    $('#commonModalExtraCloseIcon').show()
  }
  //reload parent when modal is closed
  if ($(this).attr('data-on-close-reload-parent') == 'yes') {
    $('#commonModalCloseIcon').addClass('on-close-reload-parent')
    $('#commonModalCloseButton').addClass('on-close-reload-parent')
  }

  //remove top padding
  if (top_padding == 'none') {
    $('#commonModalBody').addClass('p-t-0')
  } else {
    $('#commonModalBody').removeClass('p-t-0')
  }

  //[submit button] - update attributes etc (if provided)
  //$button.addClass(action_class);
  $button.attr('data-url', action_url)
  $button.attr('data-loading-target', action_loading_target)
  $button.attr('data-ajax-type', action_method)

  //add loading annimation on button
  if (button_loading_annimation == 'yes') {
    $button.attr('data-button-loading-annimation', 'yes')
  }

  //form post
  if (action_type == 'form') {
    $button.attr('data-type', 'form')
    $button.attr('data-form-id', action_form_id)
  }
})

$(document).on('click', '.create-add-modal-button', function () {
  //variables
  var url = $(this).attr('data-url')
  var modal_title = $(this).attr('data-modal-title')
  var action_url = $(this).attr('data-action-url')
  var action_class = $(this).attr('data-action-ajax-class')
  var action_loading_target = $(this).attr('data-action-ajax-loading-target')
  var action_method = $(this).attr('data-action-method')
  var action_type = $(this).attr('data-action-type')
  var action_form_id = $(this).attr('data-action-form-id')
  var add_class = $(this).attr('data-add-class')
  var top_padding = $(this).attr('data-top-padding') //set to 'none'
  var button_loading_annimation = $(this).attr('data-button-loading-annimation')
  var data_max_size = $(this).attr('data-modal-max-size')
  var data_create = $(this).attr('data-create')

  $('#commonModalBody').each(function () {
    if (data_create == 'active') {
      $(this).addClass('create_project_inc')
    }
  })
  if (data_max_size == '' || data_max_size == null) {
    data_max_size = '100%'
  }

  document
    .getElementById('modal-content')
    .setAttribute('style', 'width: ' + data_max_size)

  //modal-lg modal-sm modal-xl modal-xs
  var modal_size = $(this).attr('data-modal-size')
  if (modal_size == '' || modal_size == null) {
    modal_size = 'modal-xl'
  }

  //objects
  var $button = $('.commonModalSubmitButton')

  //enable button - incase it was previously disable by another function
  $button.prop('disabled', false)

  //set modal size
  $('#commonModalContainer').removeClass('modal-lg modal-sm modal-xl modal-xs')
  $('#commonModalContainer').addClass(modal_size)

  //update form style
  var form_style = $(this).attr('data-form-design')
  if (form_style != '') {
    //remove previous styles
    $('#commonModalForm').removeClass('form-material')
    $('#commonModalForm').addClass(form_style)
  }

  //add custom class
  if (add_class != '') {
    $('#commonModalContainer').addClass(add_class)
  }

  //change title
  $('#commonModalTitle').html(modal_title)
  //reset body
  $('#commonModalBody').html('')
  //hide footer
  $('#commonModalFooter').hide()
  //change form action
  $('#commonModalForm').attr('action', action_url)

  //[submit button] - reset
  $button.show()
  $button.removeClass('js-ajax-ux-request')
  $button.addClass(action_class)
  $button.attr('data-form-id', 'commonModalBody')

  //defaults
  $('#commonModalHeader').show()
  $('#commonModalFooter').show()
  $('#commonModalCloseButton').show()
  $('#commonModalCloseIcon').show()
  $('#commonModalExtraCloseIcon').hide()

  //remove classes
  $('#commonModalCloseIcon').removeClass('on-close-reload-parent')
  $('#commonModalCloseButton').removeClass('on-close-reload-parent')

  //hidden elements
  if ($(this).attr('data-header-visibility') == 'hidden') {
    $('#commonModalHeader').hide()
  }
  if ($(this).attr('data-footer-visibility') == 'hidden') {
    $('#commonModalFooter').hide()
  }
  if ($(this).attr('data-close-button-visibility') == 'hidden') {
    $('#commonModalCloseButton').hide()
  }
  if ($(this).attr('data-header-close-icon') == 'hidden') {
    $('#commonModalCloseIcon').hide()
  }
  if ($(this).attr('data-header-extra-close-icon') == 'visible') {
    $('#commonModalExtraCloseIcon').show()
  }
  //reload parent when modal is closed
  if ($(this).attr('data-on-close-reload-parent') == 'yes') {
    $('#commonModalCloseIcon').addClass('on-close-reload-parent')
    $('#commonModalCloseButton').addClass('on-close-reload-parent')
  }

  //remove top padding
  if (top_padding == 'none') {
    $('#commonModalBody').addClass('p-t-0')
  } else {
    $('#commonModalBody').removeClass('p-t-0')
  }

  //[submit button] - update attributes etc (if provided)
  //$button.addClass(action_class);
  $button.attr('data-url', action_url)
  $button.attr('data-loading-target', action_loading_target)
  $button.attr('data-ajax-type', action_method)

  //add loading annimation on button
  if (button_loading_annimation == 'yes') {
    $button.attr('data-button-loading-annimation', 'yes')
  }

  //form post
  if (action_type == 'form') {
    $button.attr('data-type', 'form')
    $button.attr('data-form-id', action_form_id)
  }
})

$(document).on('click', '.edit-modal-button', function () {
  //variables
  var url = $(this).attr('data-url')
  var modal_title = $(this).attr('data-modal-title')
  var action_url = $(this).attr('data-action-url')
  var action_class = $(this).attr('data-action-ajax-class')
  var action_loading_target = $(this).attr('data-action-ajax-loading-target')
  var action_method = $(this).attr('data-action-method')
  var action_type = $(this).attr('data-action-type')
  var action_form_id = $(this).attr('data-action-form-id')
  var add_class = $(this).attr('data-add-class')
  var top_padding = $(this).attr('data-top-padding') //set to 'none'
  var button_loading_annimation = $(this).attr('data-button-loading-annimation')
  var data_max_size = $(this).attr('data-modal-max-size')
  var data_create = $(this).attr('data-create')

  $('#commonModalBody').each(function () {
    if (data_create == 'active') {
      $(this).addClass('create_project_inc')
    }
  })

  if (data_max_size == '' || data_max_size == null) {
    data_max_size = '100%'
  }

  document
    .getElementById('modal-content')
    .setAttribute('style', 'width: ' + data_max_size)

  //modal-lg modal-sm modal-xl modal-xs
  var modal_size = $(this).attr('data-modal-size')
  if (modal_size == '' || modal_size == null) {
    modal_size = 'modal-xl'
  }

  //objects
  var $button = $('.commonModalSubmitButton')

  //enable button - incase it was previously disable by another function
  $button.prop('disabled', false)

  //set modal size
  $('#commonModalContainer').removeClass('modal-lg modal-sm modal-xl modal-xs')
  $('#commonModalContainer').addClass(modal_size)

  //update form style
  var form_style = $(this).attr('data-form-design')
  if (form_style != '') {
    //remove previous styles
    $('#commonModalForm').removeClass('form-material')
    $('#commonModalForm').addClass(form_style)
  }

  //add custom class
  if (add_class != '') {
    $('#commonModalContainer').addClass(add_class)
  }

  //change title
  $('#commonModalTitle').html(modal_title)
  //reset body
  $('#commonModalBody').html('')
  //hide footer
  $('#commonModalFooter').hide()
  //change form action
  $('#commonModalForm').attr('action', action_url)

  //[submit button] - reset
  $button.show()
  $button.removeClass('js-ajax-ux-request')
  $button.addClass(action_class)
  $button.attr('data-form-id', 'commonModalBody')

  //defaults
  $('#commonModalHeader').show()
  $('#commonModalFooter').show()
  $('#commonModalCloseButton').show()
  $('#commonModalCloseIcon').show()
  $('#commonModalExtraCloseIcon').hide()

  //remove classes
  $('#commonModalCloseIcon').removeClass('on-close-reload-parent')
  $('#commonModalCloseButton').removeClass('on-close-reload-parent')

  //hidden elements
  if ($(this).attr('data-header-visibility') == 'hidden') {
    $('#commonModalHeader').hide()
  }
  if ($(this).attr('data-footer-visibility') == 'hidden') {
    $('#commonModalFooter').hide()
  }
  if ($(this).attr('data-close-button-visibility') == 'hidden') {
    $('#commonModalCloseButton').hide()
  }
  if ($(this).attr('data-header-close-icon') == 'hidden') {
    $('#commonModalCloseIcon').hide()
  }
  if ($(this).attr('data-header-extra-close-icon') == 'visible') {
    $('#commonModalExtraCloseIcon').show()
  }
  //reload parent when modal is closed
  if ($(this).attr('data-on-close-reload-parent') == 'yes') {
    $('#commonModalCloseIcon').addClass('on-close-reload-parent')
    $('#commonModalCloseButton').addClass('on-close-reload-parent')
  }

  //remove top padding
  if (top_padding == 'none') {
    $('#commonModalBody').addClass('p-t-0')
  } else {
    $('#commonModalBody').removeClass('p-t-0')
  }

  //[submit button] - update attributes etc (if provided)
  //$button.addClass(action_class);
  $button.attr('data-url', action_url)
  $button.attr('data-loading-target', action_loading_target)
  $button.attr('data-ajax-type', action_method)

  //add loading annimation on button
  if (button_loading_annimation == 'yes') {
    $button.attr('data-button-loading-annimation', 'yes')
  }

  //form post
  if (action_type == 'form') {
    $button.attr('data-type', 'form')
    $button.attr('data-form-id', action_form_id)
  }
})
// Upload file
$(document).on('change', '.input_upload_file', function (e) {
  // Lấy phần tử input file hiện tại
  const fileInput = $(this)

  // Lấy index từ id, ví dụ: legal_documents[2] => 2
  const id = fileInput.attr('id') // "legal_documents[2]"
  const match = id.match(/\[(\d+)\]/)
  if (!match) return
  const index = match[1]

  // Lấy tên file được chọn
  const file = fileInput[0].files[0]
  // Kiểm tra lỗi
  set_errors(file)

  const fileName = file ? file.name : ''

  // Tìm input text tương ứng
  const urlInput = $(`#upload_file_url_\\[${index}\\]`)

  // Gán giá trị tên file vào input text
  const full_file_name = 'storage/files/' + fileName
  // Thực hiện upload file
  let data = {
    url: 'project-management/upload-file',
    method: 'POST'
  }
  upload_file(urlInput, file, data)
})

$(document).on('change', '#avatar_filename', function (e) {
  const file = e.target.files[0]
  set_image_errors(file)
  const formData = new FormData()
  formData.append('file', file)
  let full_file_name = 'storage/avatars/system/' + file.name
  const urlInput = $(`#upload_file_url`)
  let data = {
    url: 'users/upload-file',
    method: 'POST',
    full_file_name: full_file_name
  }
  upload_file(urlInput, file, data)
})

$(document).on('change', '#avatar_filename', function (e) {
  const file = e.target.files[0]
  set_image_errors(file)
  const formData = new FormData()
  formData.append('file', file)
  let full_file_name = 'storage/avatars/system/' + file.name
  const urlInput = $(`#upload_file_url`)
  let data = {
    url: 'users/upload-file',
    method: 'POST',
    full_file_name: full_file_name
  }
  upload_file(urlInput, file, data)
})

$(document).on('change', '#avatar_filename', function (e) {
  const file = e.target.files[0]
  set_image_errors(file)
  const formData = new FormData()
  formData.append('file', file)
  let full_file_name = 'storage/avatars/system/' + file.name
  const urlInput = $(`#upload_file_url`)
  let data = {
    url: 'users/upload-file',
    method: 'POST',
    full_file_name: full_file_name
  }
  upload_file(urlInput, file, data)
})

$(document).on('change', '#users_type', function (e) {
  const optValue = e.target.value
  const client_id = document.getElementById('clientid')
  if (optValue === 'client') {
    client_id.removeAttribute('disabled') // bật lại
  } else {
    if (client_id) {
      client_id.setAttribute('disabled', 'disabled') // disable
      client_id.val('')
    }
  }
})



// --------------------------------------------------------------------------------------

function upload_file (urlInput, file, params) {
  // Tạo FormData để gửi file
  let formData = new FormData()
  formData.append('file', file)
  formData.append('_token', $('meta[name="csrf-token"]').attr('content'))

  // Gửi file lên server bằng AJAX
  $.ajax({
    url: params.url, // Thay đổi URL của server
    type: params.method,
    data: formData,
    contentType: false,
    processData: false,
    beforeSend: function () {},
    success: function (res) {
      let data = null
      data = JSON.parse(res)
      urlInput.val(data.filePath)
      NX.notification({
        type: 'success',
        message: data.message
      })
    },
    error: function (error) {
      NX.notification({
        type: 'error',
        message: error.message
      })
    }
  })
}
function set_errors (file) {
  // Kiểm tra xem có file được chọn không
  if (!file) {
    NX.notification({
      type: 'error',
      message: 'Vui lòng chọn tệp upload'
    })
    return
  }

  // Kiểm tra kích thước file (ví dụ: tối đa 10MB)
  let maxSize = 20 * 1024 * 1024 // 20MB
  if (file.size > maxSize) {
    NX.notification({
      type: 'error',
      message: 'File quá lớn. Kích thước tối đa là 200MB'
    })
    return
  }

  // Kiểm tra loại file (ví dụ: chỉ cho phép PDF, DOC, DOCX)
  let allowedTypes = [
    'application/pdf',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
  ]
  if (!allowedTypes.includes(file.type)) {
    NX.notification({
      type: 'error',
      message: 'Loại file không được hỗ trợ. Vui lòng chọn file PDF hoặc Word'
    })
    return
  }
}
function set_image_errors (file) {
  // Kiểm tra xem có file được chọn không
  if (!file) {
    NX.notification({
      type: 'error',
      message: 'Vui lòng chọn tệp hình ảnh để upload'
    })
    return
  }

  // Kiểm tra kích thước file (tối đa 20MB)
  let maxSize = 20 * 1024 * 1024 // 20MB
  if (file.size > maxSize) {
    NX.notification({
      type: 'error',
      message: 'Hình ảnh quá lớn. Kích thước tối đa là 20MB'
    })
    return
  }

  // Kiểm tra loại file (chỉ cho phép các định dạng hình ảnh)
  let allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp']
  if (!allowedTypes.includes(file.type)) {
    NX.notification({
      type: 'error',
      message: 'Chỉ được phép tải lên các tệp hình ảnh (JPG, PNG, GIF, WEBP)'
    })
    return
  }
}

function set_image_errors (file) {
  // Kiểm tra xem có file được chọn không
  if (!file) {
    NX.notification({
      type: 'error',
      message: 'Vui lòng chọn tệp hình ảnh để upload'
    })
    return
  }

  // Kiểm tra kích thước file (tối đa 20MB)
  let maxSize = 20 * 1024 * 1024 // 20MB
  if (file.size > maxSize) {
    NX.notification({
      type: 'error',
      message: 'Hình ảnh quá lớn. Kích thước tối đa là 20MB'
    })
    return
  }

  // Kiểm tra loại file (chỉ cho phép các định dạng hình ảnh)
  let allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp']
  if (!allowedTypes.includes(file.type)) {
    NX.notification({
      type: 'error',
      message: 'Chỉ được phép tải lên các tệp hình ảnh (JPG, PNG, GIF, WEBP)'
    })
    return
  }
}
