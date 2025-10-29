<?php

namespace App\Services\Roles;

use Illuminate\Support\Str;
use App\Repositories\SysRoleRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RolesServices implements RolesInteface
{
    protected $role_repository;
    public function __construct(
        SysRoleRepository $role_repository
    ) {
        $this->role_repository = $role_repository;
    }

    public function index(){
        request()->merge([
            'type' => 'client',
            'status' => 'active',
        ]);
        $users  = $this->role_repository->search();
        $data   = $users->paginate(config('system.settings_system_pagination_limits'));        
        $headers = $this->get_headers();
        $payload = [
            'page'      => $this->pageSettings('contacts'),
            'roles'     => $data,
            'headers'   => $headers
        ];
        return $payload;
    }
    public function show($id)
    {
        $contact = $this->role_repository->search('id', $id)->first();
        $payload = [
            'page' => $this->pageSettings('contacts'),
            'contact' => $contact,
        ];
        return $payload;
    }
    public function create(){
        $page = $this->pageSettings('create');
        $roles  = $this->role_repository->search()->get()->pluck('role_name', 'role_id')->toArray();
        $payload = [
            'page'  => $page,
            'role'  => $roles
        ];

        return $payload;
    }
    public function store($params){        
        try {    
            DB::beginTransaction();        
            $dem = $this->role_repository->search($params)->count();
            $params["role_slug"] = Str::slug( $params["role_name"] , '_');            
            if ($dem > 0) {
                abort(409);
            }

            $data = [
                "role_name"    => $params["role_name"] ?? '',
                "role_slug"    => $params["role_slug"] ?? '',
                "role_status"  => $params["input_role_status"] ?? '',
                "created_by"   => Auth::user()->id
            ];            
            $roles_id = $this->role_repository->create($data);            
            $roles    = $this->role_repository->filter($roles_id)->first();
            
            $pay_load = [
                "roles"     => $roles,                
            ];
            
            DB::commit();
            return $pay_load;
        } catch (\Throwable | \Exception $th) {
            DB::rollBack();
            return [
                'status'    => false,
                'message'   => $th->getMessage()
            ];
        }
    }
    public function edit($id){
        //page settings
        $page = $this->pageSettings('edit');
        //the user        
        $roles  = $this->role_repository->filter($id)->first();
        
        //reponse payload
        $payload = [
            'page' => $page,            
            'roles' => $roles
        ];
        return $payload;
    }
    public function update($params, $id)
    {        
        try {
            DB::beginTransaction();
            $dem = $this->role_repository->filter($id)->count();            
            if ($dem <= 0) {
                abort(409);
            }

            $data = [
                "role_name"    => $params["role_name"] ?? '',
                "role_slug"    => $params["role_slug"] ?? '',
                "role_status"  => $params["input_role_status"] ?? '',
                "updated_by"   => Auth::user()->id
            ];
            $roles= $this->role_repository->update($data, $id);
            DB::commit();            
            //reponse payload
            $payload = [
                'page'  => $this->pageSettings('update'),
                'roles' => $roles
            ];
            return $payload;
        } catch (\Throwable | \Exception $th) {
            DB::rollBack();
            return [
                'status'    => false,
                'message'   => "Có lỗi xảy ra! Vui lòng kiểm tra"
            ];
        }
    }
    public function delete($id){
        try {            
            DB::beginTransaction();
            if (!$id) {
                abort(409);
            }
            $delete = $this->role_repository->delete($id);            
            DB::commit();
            if ($delete) {
                $payload = [
                    'type'      => 'remove-basic',
                    'element'   => "#role_$id",
                    'id'        => $id,
                ];
            } else {
                $payload = [
                    'id' => null,
                ];
            }

            return $payload;
        } catch (\Throwable | \Exception $th) {
            DB::rollBack();
            return [
                'status'    => false,
                'message'   => $th->getMessage()
            ];
        }
    }
    public function upload_file()
    {
        try {
            // Cấu hình upload
            $uploadDir = "storage/avatars/system/"; // Thư mục lưu file
            $maxFileSize = 20 * 1024 * 1024; // Giới hạn 20MB
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
            $allowedMimes = ['image/jpeg', 'image/png', 'image/gif'];

            // Tạo thư mục nếu chưa tồn tại
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $response = [
                'success' => false,
                'message' => '',
                'filename' => '',
                'filePath' => ''
            ];

            // Kiểm tra request và file
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
                $file = $_FILES['file'];

                // Kiểm tra lỗi upload
                if ($file['error'] !== UPLOAD_ERR_OK) {
                    $response['message'] = 'Upload error: ' . $file['error'];
                    return json_encode($response);
                }

                // Kiểm tra dung lượng file
                if ($file['size'] > $maxFileSize) {
                    $response['message'] = __('lang.file_size_exceeds_limit') . ' ' . __('lang.max_file_size_20');
                    return json_encode($response);
                }

                // Lấy extension và MIME type
                $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $mimeType = mime_content_type($file['tmp_name']);

                // Kiểm tra định dạng file
                if (!in_array($fileExt, $allowedExtensions)) {
                    $response['message'] = __('lang.file_type_not_allowed') . ': ' . implode(', ', $allowedExtensions);
                    return json_encode($response);
                }

                // Kiểm tra MIME type hợp lệ
                if (!in_array($mimeType, $allowedMimes)) {
                    $response['message'] = __('lang.file_type_not_allowed');
                    return json_encode($response);
                }

                // Tạo tên file mới (tránh trùng)
                $filename = pathinfo($file['name'], PATHINFO_FILENAME);
                $newFilename = $filename . '.' . $fileExt;

                if (file_exists($uploadDir . $newFilename)) {
                    $random = substr(md5(time()), 0, 4);
                    $newFilename = $random . '_' . $filename . '.' . $fileExt;
                }

                $filePath = $uploadDir . $newFilename;

                // Upload file
                if (move_uploaded_file($file['tmp_name'], $filePath)) {
                    chmod($filePath, 0755);

                    $response['success'] = true;
                    $response['message'] = __('lang.upload_success');
                    $response['filename'] = $newFilename;
                    $response['filePath'] = $filePath;
                } else {
                    $response['message'] = __('lang.upload_error');
                }
            } else {
                $response['message'] = __('lang.no_file_uploaded');
            }

            return json_encode($response);
        } catch (\Throwable | \Exception $th) {
            return json_encode([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }
    // ------------------------------------------------------------------------------------------------------------------
    private function pageSettings($section = '', $data = [])
    {
        $page = [
            'crumbs' => [
                __('lang.funding_source')
            ],
            'crumbs_special_class'          => 'main-pages-crumbs',
            'page'                          => 'roles',
            'meta_title'                    => __('lang.roles'),
            'heading'                       => __('lang.roles'),
            'data_modal_max_size'           => '968px',
            'system_management'             => 'active',
            'submenu_system_management_sm_roles'   => 'active',
        ];

        //default modal settings (modify for sepecif sections)
        $page += [
            'add_modal_title' => __('lang.add_role'),
            'add_modal_create_url' => url('roles/create'),
            'add_modal_action_url' => url('roles'),
            'add_modal_action_ajax_class' => '',
            'add_modal_action_ajax_loading_target' => 'commonModalBody',
            'add_modal_action_method' => 'POST',
        ];

        config([
            //visibility - add project buttton
            'visibility.list_page_actions_add_button' => true,
        ]);
        return $page;
    }
    private function get_headers() {
        $headers = [            
            'role_name'    => ['label' => cleanLang(__('lang.role_name'))],
            'role_slug'    => ['label' => cleanLang(__('lang.role_slug'))],
            'role_status'  => ['label' => cleanLang(__('lang.role_status'))],
            'role_created' => ['label' => cleanLang(__('lang.created_at'))],
            'role_action'  => ['label' => cleanLang(__('lang.action'))],
        ];
        return $headers;
    }

}
