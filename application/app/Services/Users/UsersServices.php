<?php

namespace App\Services\Users;

use App\Helpers\PageSettingHelper;
use App\Models\User;
use App\Repositories\CategoryRepository;
use App\Repositories\ClientRepository;
use App\Repositories\RoleRepository;
use App\Repositories\UserRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class UsersServices implements UsersInteface{
    protected $userrepo;
    protected $categoryrepo;
    protected $clientrepo;
    protected $roles;
    public function __construct(
        UserRepository $userrepo,
        CategoryRepository $categoryrepo,
        ClientRepository $clientrepo,
        RoleRepository $roles
    ) {
        $this->userrepo = $userrepo;
        $this->categoryrepo = $categoryrepo;
        $this->clientrepo = $clientrepo;
        $this->roles = $roles;
    }
    public function index()
    {
        request()->merge([
            // 'type' => 'client',
            'status' => 'active',
        ]);
        $users  = $this->userrepo->search();
        $data   = $users->paginate(config('system.settings_system_pagination_limits'));
        $payload = [
            'page'  => $this->pageSettings('contacts'),
            'data'  => $data
        ];

        return $payload;
    }
    public function show($id)
    {
        $contact = $this->userrepo->search('id', $id)->first();
        $payload = [
            'page' => $this->pageSettings('contacts'),
            'contact' => $contact,
        ];
        return $payload;
    }
    public function create()
    {
        $page = $this->pageSettings('create');
        $roles  = $this->roles->search()->get()->pluck('role_name', 'role_id')->toArray();
        $payload = [
            'page'  => $page,
            'role'  => $roles
        ];

        return $payload;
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
    public function store($params)
    {

        $ip = get_client_ip();
        $new_date_time = Carbon::now();
        $password = str_random(9);

        $dem = $this->userrepo->filter($params)->count();

        if ($dem > 0) {
            abort(409);
        }

        $data = [
            "unique_id"         => str_unique(),
            "created"           => $new_date_time,
            "creatorid"         => auth()->user()->id,
            "email"             => $params["email"] ?? '',
            "password"          => bcrypt($password),
            "first_name"        => $params["first_name"] ?? '',
            "last_name"         => $params["last_name"] ?? '',
            "phone"             => $params["phone"] ?? '',
            "position"          => $params["position"] ?? '',
            "clientid"          => $params["clientid"] ?? '',
            "account_owner"     => $params["account_owner"] ?? 'no',
            "primary_admin"     => $params["primary_admin"] ?? 'no',
            "avatar_directory"  => $params["avatar_directory"] ?? 'storage/avatars/system',
            "avatar_filename"   => $params["upload_file_url"] ?? '',
            "type"              => $params["type"] ?? 'client',
            "status"            => $params["status"] ?? '',
            "role_id"           => $params["role_id"] ?? '',
            "last_seen"         => $new_date_time,
            "theme"             => $params["theme"] ?? 'default',
            "last_ip_address"   => $ip ?? '',
            "dashboard_access"  => $params["dashboard_access"] ?? 'no',
            "welcome_email_sent" => $params["welcome_email_sent"] ?? 'no',
        ];
        $this->userrepo->store($data);

        $contact = $this->userrepo->search()->get();

        if (isset($params["welcome_email_sent"]) && $params["welcome_email_sent"]  == 'yes') {
            $mail = new \App\Mail\UserWelcome($contact, $data);
            $mail->build();
        }

        //counting rows        
        $count = $contact->count();

        //reponse payload
        $payload = [
            'contacts' => $contact,
            'count' => $count,
        ];
        return $payload;
    }
    public function edit($id)
    {
        //page settings
        $page = $this->pageSettings('edit');

        //the user
        $user = $this->userrepo->search($id)->first();
        $roles  = $this->roles->search()->get()->pluck('role_name', 'role_id')->toArray();
        //reponse payload
        $payload = [
            'page' => $page,
            'user' => $user,
            'role' => $roles
        ];
        return $payload;
    }
    public function update($params, $id){
        try {            
            $dem = $this->userrepo->search($id)->count();
            if ($dem <= 0) {                
                abort(409);
            }
            
            $ip = get_client_ip();
            $new_date_time = Carbon::now();
            $data = [
                "unique_id"         => str_unique(),
                "created"           => $new_date_time,
                "creatorid"         => auth()->user()->id,
                "email"             => $params["email"] ?? '',
                "first_name"        => $params["first_name"] ?? '',
                "last_name"         => $params["last_name"] ?? '',
                "phone"             => $params["phone"] ?? '',
                "position"          => $params["position"] ?? '',
                "clientid"          => $params["clientid"] ?? '',
                "account_owner"     => $params["account_owner"] ?? 'no',
                "primary_admin"     => $params["primary_admin"] ?? 'no',
                "avatar_directory"  => $params["avatar_directory"] ?? 'storage/avatars/system',
                "avatar_filename"   => $params["upload_file_url"] ?? '',
                "type"              => $params["type"] ?? 'client',
                "status"            => $params["status"] ?? '',
                "role_id"           => $params["role_id"] ?? '',
                "last_seen"         => $new_date_time,
                "theme"             => $params["theme"] ?? 'default',
                "last_ip_address"   => $ip ?? '',
                "dashboard_access"  => $params["dashboard_access"] ?? 'no',
                "welcome_email_sent" => $params["welcome_email_sent"] ?? 'no',
            ];
            $user = $this->userrepo->update($data, $id);            
            //reponse payload
            $payload = [
                'page' => $this->pageSettings('update'),
                'contacts' => $user,
                'clientid' => $user->clientid,
                'original_owner' => $user,
                'user' => $user,
                'contact' => $user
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
    public function delete($id) {
        $user_deleted = User::where('id', $id)->delete();
        $allrows[] = $id;
        if($user_deleted > 0) {
            $payload = [
                'allrows' => $allrows,
            ];
        } else {
            $payload = [
                'allrows' => null,
            ];
        }        
        return $payload;
    }
    
    // ------------------------------------------------------------------------------------------------------------------
    private function pageSettings($section = '', $data = [])
    {
        //common settings
        $page = [
            'crumbs'                                => [__('lang.clients'),  __('lang.users')],
            'crumbs_special_class'                  => 'list-pages-crumbs',
            'page'                                  => 'contacts',
            'no_results_message'                    => __('lang.no_results_found'),            
            'sidepanel_id'                          => 'sidepanel-filter-contacts',            
            'add_button_classes'                    => '',
            'load_more_button_route'                => 'contacts',
            'source'                                => 'list',
            'data_modal_max_size'                   => '968px',
            'create_add_modal_button'               => 'create-add-modal-button',
            'system_management'                           => 'active',
            'submenu_system_management_sm_list_account'   => 'active',
        ];

        //client user settings
        if (auth()->user()->is_client) {
            $page['visibility_list_page_actions_filter_button'] = '';
            $page['visibility_list_page_actions_search'] = '';
        }

        //default modal settings (modify for sepecif sections)
        $page += [
            'add_modal_title' => __('lang.add_user'),
            'add_modal_create_url' => url('users/create'),
            'add_modal_action_url' => url('users'),
            'add_modal_action_ajax_class' => '',
            'add_modal_action_ajax_loading_target' => 'commonModalBody',
            'add_modal_action_method' => 'POST',
        ];

        //contracts list page
        if ($section == 'contacts') {
            $page += [
                'meta_title' => __('lang.users'),
                'heading' => __('lang.users'),

            ];
            if (request('source') == 'ext') {
                $page += [
                    'list_page_actions_size' => 'col-lg-12',
                ];
            }
            return $page;
        }

        //create new resource
        if ($section == 'create') {
            $page += [
                'section' => 'create',
            ];
            return $page;
        }

        //edit new resource
        if ($section == 'edit') {
            $page += [
                'section' => 'edit',
            ];
            return $page;
        }

        //ext page settings
        if ($section == 'ext') {
            $page += [
                'list_page_actions_size' => 'col-lg-12',
                'source' => 'list',
            ];
            return $page;
        }

        //return
        return $page;
    }
}
