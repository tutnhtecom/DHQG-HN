<?php

namespace App\Services\FundingSources;
use App\Http\Responses\FundingSources\FileResponse;
use App\Repositories\FundingSourcesRepository;
use App\Repositories\RoleRepository;
use App\Services\FundingSources\FundingSourcesInteface;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class FundingSourcesServices implements FundingSourcesInteface{
    protected $fundingSourcesRepository;
    protected $roles;
    public function __construct(
        FundingSourcesRepository $fundingSourcesRepository,
        RoleRepository $roles,
    ) {
        $this->fundingSourcesRepository = $fundingSourcesRepository;
        $this->roles = $roles;
    }

    public function index($params)
    {
        $model = $this->fundingSourcesRepository->filter($params);
        $data = $model->paginate(config('system.settings_system_pagination_limits'));  
        $payload = [
            'page' => $this->pageSettings('funding_source'),
            'data' => $data,
        ];
        return $payload;
    }
    public function create() {
        $roles = $this->roles->allTeamRoles();        
        $payload = [
            'page' => $this->pageSettings('create'),
            'roles' => $roles,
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
        request()->merge(['type' => 'funding_source']);            
        $data['id'] = $this->fundingSourcesRepository->create($params);        
        DB::commit();        
        $funding_source = $this->fundingSourcesRepository->filter($data);
        // $funding_source = $funding_source->all();
        $data = ["data" => $funding_source];        
        return $data;
    }
    public function edit($id) {
        //get all team level roles
        $roles = $this->roles->allTeamRoles();
        $params['id'] = $id;
        //get the user
        $model = $this->fundingSourcesRepository->filter($params)->first();        
        //check permissions
        if (!runtimeTeamPermissionEdit($model)) {
            abort(403);
        }       
        $data = [
            'page' => $this->pageSettings('edit'),
            'roles' => $roles,
            'data' => $model,
        ];        
        return $data;
    }
    public function update($params, $id) {
        try {
            
            $funding_source = $this->fundingSourcesRepository->filter($id);
            $funding_source = $funding_source->first();            
            //check permissions
            if (!runtimeTeamPermissionEdit($funding_source)) {
                abort(403);
            }

            $data = [
                'name'                   => $params['name'] ?? '',
                'code'                   => $params['code'] ?? '',
                'types'                  => $params['types'] ?? '',
                'plan_year'              => $params['plan_year'] ?? '',
                'decision_number'        => $params['decision_number'] ?? '',
                'decision_date'          => $params['decision_date'] ?? '',
                'issuing_authority'      => $params['issuing_authority'] ?? '',
                'decision_file'          => $params['decision_file'] ?? '',
                'total_allocated_amount' => $params['total_allocated_amount'] ?? '',
                'status'                 => $params['status'] ?? '',
                'disbursed_amount'       => $params['disbursed_amount'] ?? '',
                'remaining_amount'       => $params['remaining_amount'] ?? '',
                'purpose'                => $params['purpose'] ?? '',
                'management_unit'        => $params['management_unit'] ?? '',
                'notes'                  => $params['notes'] ?? '',            
                'updated_by'             => auth()->user()->id,
                'updated_at'             => Carbon::now()->format('Y-m-d h:m')
            ];
            
            $data = $this->fundingSourcesRepository->update($data, $id);            
            //update the user
            if (!isset($data->id)) {
                abort(409);
            }
            $payload = ["data" => $data];
            return $payload;
        } catch (\Throwable | \Exception $th) {
            return [
                'status'    => false,
                'message'   => $th->getMessage()
            ];
        }
        
    }
    public function delete($id){
        try {
            //get the user
            $funding_source = $this->fundingSourcesRepository->filter($id);
            $funding_source = $funding_source->first();
            $funding_source->deleted_at = Carbon::now();
            $funding_source->deleted_by = auth()->user()->id;
            $funding_source->save();

            $data = [
                'type' => 'remove-basic',
                'element' => "#team_$id",
            ];

            return $data;
        } catch (\Throwable | \Exception $th) {
            return [
                "status"    => false,
                "message"   => $th->getMessage()
            ];
        }
    }
    public function upload_file(){
        try {
            // File upload configuration
            $uploadDir = 'storage/files/'; // Directory where files will be stored
            $maxFileSize = 200 * 1024 * 1024; // 5MB max file size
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
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['decision_file'])) {
                $file = $_FILES['decision_file'];                
                // Validate file upload
                if ($file['error'] !== UPLOAD_ERR_OK) {
                    $response['message'] = 'Upload error: ' . $file['error'];
                } elseif ($file['size'] > $maxFileSize) {
                    $response['message'] = __('lang.file_size_exceeds_limit') . ' ' . __('lang.max_file_size_200');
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
            // return new FileResponse($response);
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
    private function pageSettings($section = '', $data = [])
    {
        $page = [
            'crumbs' => [
                __('lang.funding_source')
            ],
            'crumbs_special_class'  => 'main-pages-crumbs',
            'page'                  => __('lang.funding_source'),
            'no_results_message'    => __('lang.no_results_found'),
            'meta_title'            => __('lang.funding_source'),
            'heading'               => __('lang.funding_source'),
            'add_button_classes'    => '',
            'load_more_button_route'=> __('lang.funding_source'),
            'source'                => 'list',
            'mainmenu_category'     => 'active',
            'submenu_category_funding_source'     => 'active'
        ];

        $page += [
            'add_modal_title'                       => __('lang.add_funding_source'),
            'add_modal_create_url'                  => url('funding-source/create'),
            'add_modal_action_url'                  => url('funding-source'),
            'add_modal_action_ajax_class'           => '',
            'add_modal_action_ajax_loading_target'  => 'commonModalBody',
            'add_modal_action_method'               => 'POST',
        ];

        //contracts list page
        if ($section == 'funding_source') {
            $page += [
                'meta_title'  => __('lang.funding_source'),
                'heading'     => __('lang.funding_source'),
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
                'create_type' => 'funding_source',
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
}
