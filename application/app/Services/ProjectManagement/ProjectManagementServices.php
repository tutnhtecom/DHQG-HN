<?php

namespace App\Services\ProjectManagement;

use App\Models\ProjectManagement;
use App\Repositories\FundingSourcesRepository;
use App\Repositories\ProjectFilesRepository;
use App\Repositories\ProjectManagementRepository;
use App\Repositories\ProjectOwnerRepository;
use App\Repositories\ProjectSchedulesRepository;
use App\Repositories\RoleRepository;
use App\Services\ProjectManagement\ProjectManagementInteface;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ProjectManagementServices implements ProjectManagementInteface{
    protected $project_management_respository;
    protected $funding_sources_repository;
    protected $project_owner_repository;
    protected $project_files_repository;
    protected $project_schedules_repository;
    protected $roles;
    public function __construct(
        ProjectManagementRepository $project_management_respository,
        ProjectFilesRepository  $project_files_repository,
        ProjectSchedulesRepository $project_schedules_repository,
        FundingSourcesRepository $funding_sources_repository,
        ProjectOwnerRepository $project_owner_repository,
        RoleRepository $roles,
    ) {
        $this->project_files_repository         = $project_files_repository;
        $this->project_schedules_repository     = $project_schedules_repository;
        $this->project_management_respository   = $project_management_respository;
        $this->funding_sources_repository       = $funding_sources_repository;
        $this->project_owner_repository         = $project_owner_repository;        
        $this->roles = $roles;
    }

    public function index($params){
        $model = $this->project_management_respository->filter($params);
        $data = $model->paginate(config('system.settings_system_pagination_limits'));        
        $payload = [
            'page' => $this->pageSettings('project_management'),
            'data' => $data,
        ];
        return $payload;
    }
    public function create() {
        $roles = $this->roles->allTeamRoles();
        $payload = [
            'page' => $this->pageSettings('create'),
            'roles' => $roles,
            'data'  => [],
            "funding_sources"       =>  $this->funding_sources_repository->filter()->get()->pluck('name', 'id')->toArray(),
            "project_owner"     =>  $this->project_owner_repository->filter()->get()->pluck('investor_name', 'id')->toArray(),
            "land_types"        =>  ProjectManagement::LAND_TYPE 
        ];    
        
        return $payload;
    }    
    public function store($params){        
        //if this is creating an admin user - check permissions
        if (!runtimeTeamCreateAdminPermissions(request('role_id'))) {
            abort(403);
        }
        DB::beginTransaction();
        //set other data
        request()->merge(['type' => 'project_management']);       

        // Thêm mới project management
        $project_management                 = $this->get_data_project_management($params);        
        $data_project_management            = $this->project_management_respository->create($project_management);        
        if(isset($data_project_management['id'])) {
            $params['project_management_id']= $data_project_management['id'];
            // Thêm mới project files
            $project_files                  = $this->get_data_project_files($params);            
            $data_project_files             = $this->project_files_repository->create($project_files);            
            // Thêm mới 
            $project_schedules              = $this->get_data_project_schedules($params);
            $data_project_schedules         = $this->project_schedules_repository->create($project_schedules);
        }
        DB::commit();        
        $project_management = $this->project_management_respository->filter($data_project_management)->first();
        return [
            "data"  => $project_management
        ];
    }
    public function edit($id) {
        //get all team level roles
        $roles = $this->roles->allTeamRoles();
        $params['id'] = $id;
        //get the user
        $model = $this->project_management_respository->filter($params)->first();        
        //check permissions
        if (!runtimeTeamPermissionEdit($model)) {
            abort(403);
        }       
        $data = [
            'page' => $this->pageSettings('edit'),
            'roles' => $roles,
            'data' => $model,
            "funding_sources"       =>  $this->funding_sources_repository->filter()->get()->pluck('name', 'id')->toArray(),
            "project_owner"     =>  $this->project_owner_repository->filter()->get()->pluck('investor_name', 'id')->toArray(),
            "land_types"        =>  ProjectManagement::LAND_TYPE 
        ];        
        return $data;
    }
    public function update($params, $id) {
        try {            
            $project_management = $this->project_management_respository->filter($id);
            $project_management = $project_management->first();            
            //check permissions
            if (!runtimeTeamPermissionEdit($project_management)) {
                abort(403);
            }

            DB::beginTransaction();
            $data_project_management    = $this->get_data_project_management($params);
            $update = $this->project_management_respository->update($data_project_management, $id);
            // Thực hiện update Tiến độ dự án
            $this->update_data_project_schedules($params, $id);
            // Thực hiện update File Attacth
            $this->update_data_project_files($params, $id);
            DB::commit();
            //update the user
            if (!isset($update->id)) {
                abort(409);
            }
            $payload = ["data" => $update];
            return $payload;
        } catch (\Throwable | \Exception $th) {
            DB::rollBack();
            return [
                'status'    => false,
                'message'   => $th->getMessage()
            ];
        }
        
    }
    public function delete($id){
        // Thực hiện xoá project files
        $this->project_files_repository->destroy_by_project_files($id);
        // Thực hiện xoá project ProjectSchedules
        $this->project_schedules_repository->destroy_by_project_management($id);

       return $this->project_management_respository->destroy($id);
    }
    public function upload_file(){
        try {
            // File upload configuration
            $uploadDir = 'storage/files/'; // Directory where files will be stored
            $maxFileSize = 20 * 1024 * 1024; // 5MB max file size
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'txt', 'doc', 'docx', 'xlsx', 'xls'];
            // Create uploads directory if it doesn't exist
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $response = [
                'success' => false,
                'message' => '',
                'filename' => ''
            ];

            // Check if file was uploaded
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
                $file = $_FILES['file'];                
                // Validate file upload
                if ($file['error'] !== UPLOAD_ERR_OK) {
                    $response['message'] = 'Upload error: ' . $file['error'];
                } elseif ($file['size'] > $maxFileSize) {
                    $response['message'] = __('lang.file_size_exceeds_limit') . ' ' . __('lang.max_file_size_20');
                } else {
                    // Get file extension and validate
                    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

                    if (!in_array($fileExt, $allowedExtensions)) {
                        $response['message'] = __('lang.file_type_not_allowed') . ': ' . implode(', ', $allowedExtensions);
                    } else {
                        // Kiểm tra tồn tại file trong thư mục
                        $newFilename = $file['name'];
                        // Kiểm tra trùng tên file thì đổi tên mới
                        if (file_exists($uploadDir . $newFilename)) {
                            $name = pathinfo($file['name'])['filename'];                            
                            $str_rand = substr(md5(time()), 0, 4);                            
                            $newFilename = $str_rand . '_' . $name . '.' . $fileExt;                            
                        }

                        $filePath = $uploadDir . $newFilename;
                        
                        // Validate MIME type for extra security
                        $mimeType = mime_content_type($file['tmp_name']);
                        $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf', 'text/plain', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
                        if (!in_array($mimeType, $allowedMimes)) {
                            $response['message'] = __('lang.file_type_not_allowed');
                        } elseif (move_uploaded_file($file['tmp_name'], $filePath)) {
                            $response['success'] = true;
                            $response['message'] = __('lang.upload_success');
                            $response['filename'] = $newFilename;
                            $response['filePath'] = $filePath;
                            // Optionally set file permissions
                            chmod($filePath, 0755);
                        } else {
                            $response['message'] = __('lang.upload_error');
                        }
                    }
                }
            }
            return json_encode($response);
        } catch (\Throwable | \Exception $th) {
            return [
                'status'    => false,
                'message'   => $th->getMessage()
            ];
        }
    }
    // ------------------------------------------------------
    // custom functions
    private function pageSettings($section = '', $data = []){
        $page = [
            'crumbs' => [
                __('lang.project_management')
            ],
            'crumbs_special_class'                      => 'main-pages-crumbs',
            'page'                                      => __('lang.project_management'),
            'no_results_message'                        => __('lang.no_results_found'),
            'meta_title'                                => __('lang.project_management'),
            'heading'                                   => __('lang.project_management'),
            'add_button_classes'                        => '',
            'load_more_button_route'                    => __('lang.project_management'),
            'source'                                    => 'list',
            'mainmenu_category'                         => 'active',
            'submenu_category_project_management'       => 'active',
            'create_add_modal_button'                   => 'create-add-modal-button',
        ];

        $page += [
            'add_modal_title'                           => __('lang.add_project_management'),
            'add_modal_create_url'                      => url('project-management/create'),
            'add_modal_action_url'                      => url('project-management'),
            'add_modal_action_ajax_class'               => '',
            'add_modal_action_ajax_loading_target'      => 'commonModalBody',
            'add_modal_action_method'                   => 'POST',
        ];

        //contracts list page
        if ($section == 'project_management') {
            $page += [
                'meta_title'        => __('lang.project_management'),
                'heading'           => __('lang.project_management'),
            ];
            if (request('source')   == 'ext') {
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
                'create_type' => 'project_management',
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
            ];
            return $page;
        }
        return $page;

        // ------------------------------------------------------

    }
    private function get_data_project_schedules($params, $pm_id = '') {        
        $data = [];
        if(!isset($params['title']) || !isset($params['content']) || !isset($params['from_date']) || !isset($params['to_date']) ) {
            return;
        }
        if(count($params['title']) == count($params['content']) || count($params['from_date']) == count($params['to_date']) ) {       
            if(strlen($pm_id) > 0 ) {
                $project_management_id = $pm_id;
            } else if(isset($params["project_management_id"]) && strlen($pm_id) <= 0 ) {
                $project_management_id = $params["project_management_id"];                
            }           

            for ($i=0; $i < count($params['title']); $i++) { 
                $data[] = [
                    "project_management_id"     => $project_management_id ?? '',
                    "title"                     => $params['title'][$i] ?? '',
                    "from_date"                 => $params['from_date'][$i] ?? '',
                    "to_date"                   => $params['to_date'][$i] ?? '',
                    "content"                   => $params['content'][$i] ?? '',
                ];
            }
        }                
        return $data;
    }
    private function get_data_project_files($params, $pm_id = '') {        
        $data = [];
        if(!isset($params['upload_file_url_'])) {
            return;
        }

        if(strlen($pm_id) > 0 ) {
            $project_management_id = $pm_id;
        } else if(isset($params["project_management_id"]) && strlen($pm_id) <= 0 ) {
            $project_management_id = $params["project_management_id"];                
        }  

        foreach ($params['upload_file_url_'] as $value) {
            $data[] = [
                "project_management_id"     => $project_management_id ?? '',
                "file_name"                 => $value
            ];
        }            
        return $data;
    }
    private function get_data_project_management($params){
        $data['creator_name']            = $params['creator_name'] ?? '';
        $data['creator_phone']           = $params['creator_phone'] ?? '';
        $data['creator_email']           = $params['creator_email'] ?? '';
        $data['project_name']            = $params['project_name'] ?? '';
        $data['project_code']            = $params['project_code'] ?? '';
        $data['project_owner_id']        = $params['project_owner_id'] ?? '';
        $data['irc_certificate_number']  = $params['irc_certificate_number'] ?? '';
        $data['irc_issue_date']          = $params['irc_issue_date'] ?? '';
        $data['project_location']        = $params['project_location'] ?? '';
        $data['project_objectives']      = $params['project_objectives'] ?? '';
        $data['project_size']            = $params['project_size'] ?? '';
        $data['funding_source_id']       = $params['funding_source_id'] ?? '';
        $data['start_date']              = $params['start_date'] ?? '';
        $data['end_date']                = $params['end_date'] ?? '';
        $data['land_usage']              = $params['land_usage'] ?? '';
        $data['land_usage_form']         = $params['land_usage_form'] ?? '';
        $data['land_usage_type']         = $params['land_usage_type'] ?? '';
        $data['technology_info']         = $params['technology_info'] ?? '';
        $data['investment_incentives']   = $params['investment_incentives'] ?? '';
        $data['notes']                   = $params['notes'] ?? '';
        $data['created_by']              = auth()->user()->id;
        $data['created_at']              = Carbon::now();
        return $data;
    }
    private function update_data_project_schedules($params, $id) {
        // Lấy data
        $data_project_schedules = $this->get_data_project_schedules($params, $id);        
        // Xoá file db cũ + file cũ
        $this->project_schedules_repository->destroy_by_project_management($id);
        $this->project_schedules_repository->create($data_project_schedules);
    }
    private function update_data_project_files($params, $id) {
        $data_project_schedules = $this->get_data_project_files($params, $id);
        $this->project_files_repository->destroy_by_project_files($id);
        $this->project_files_repository->create($data_project_schedules);
    }
}
