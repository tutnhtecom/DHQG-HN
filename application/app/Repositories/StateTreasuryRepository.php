<?php

namespace App\Repositories;
use App\Models\StateTreasury;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Log;

class StateTreasuryRepository {
    protected $state_treasury;

    public function __construct(StateTreasury $state_treasury) {
        $this->state_treasury = $state_treasury;
    }

    public function search($id = '') {        
        //new query
        $attachments = $this->state_treasury->newQuery();
        
        // all client fields
        $attachments->selectRaw('*');
         //filter: id
        if (request()->filled('id')) {
            $attachments->where('id', request('id'));
        }
        if (is_numeric($id)) {
            $attachments->where('id', $id);
        }
        
        //default sorting
        if (in_array(request('sortorder'), array('desc', 'asc')) && request('orderby') != '') {
            if (Schema::hasColumn('state_treasury', request('orderby'))) {
                $attachments->orderBy(request('orderby'), request('sortorder'));                
            }                        
        } else {            
            //default sorting
            $attachments->orderBy('unit_name', 'asc');
        }

        return $attachments->paginate(config('system.settings_system_pagination_limits'));
        // return $attachments->get();
    }

    public function create($data = '') {        
        //save new user
        $item = new $this->state_treasury;

        //validate
        if (!is_array($data)) {
            Log::error("validation error - invalid params", ['process' => '[AttachmentRepository]', config('app.debug_ref'), 'function' => __function__, 'file' => basename(__FILE__), 'line' => __line__, 'path' => __file__]);
            return false;
        }

        //data        
        $item->unit_name                         = $data['unit_name'] ?? '';
        $item->unit_code                         = $data['unit_code'] ?? '';
        $item->parent_agency                     = $data['parent_agency'] ?? '';
        $item->contact_address                   = $data['contact_address'] ?? '';
        $item->phone                             = $data['phone'] ?? '';
        $item->email                             = $data['email'] ?? '';
        $item->account_name                      = $data['account_name'] ?? '';
        $item->account_number                    = $data['account_number'] ?? '';
        $item->account_type                      = $data['account_type'] ?? '';
        $item->currency_type                     = $data['currency_type'] ?? '';
        $item->account_opened_at                 = $data['account_opened_at'] ?? '';
        $item->treasury_name                     = $data['treasury_name'] ?? '';
        $item->treasury_code                     = $data['treasury_code'] ?? '';
        $item->treasury_address                  = $data['treasury_address'] ?? '';
        $item->legal_representative_name         = $data['legal_representative_name'] ?? '';
        $item->legal_representative_position     = $data['legal_representative_position'] ?? '';
        $item->legal_representative_id           = $data['legal_representative_id'] ?? '';
        $item->legal_representative_issued_date  = $data['legal_representative_issued_date'] ?? '';
        $item->legal_representative_issued_place = $data['legal_representative_issued_place'] ?? '';
        $item->authorized_person_name            = $data['authorized_person_name'] ?? '';
        $item->authorized_person_position        = $data['authorized_person_position'] ?? '';
        $item->authorized_person_id              = $data['authorized_person_id'] ?? '';
        $item->authorized_person_issued_date     = $data['authorized_person_issued_date'] ?? '';
        $item->authorized_person_issued_place    = $data['authorized_person_issued_place'] ?? '';
        $item->contact_phone                     = $data['contact_phone'] ?? '';
        $item->contact_email                     = $data['contact_email'] ?? '';
        $item->created_at                        = Carbon::now() ?? '';
        $item->created_by                        = auth()->user()->id ?? '';
        //save and return id
        if ($item->save()) {                       
            return $item->id;
        } else {            
            return false;
        }
    }

    public function process($data = []) {

        //path to this directory in the temp folder
        $file_path = BASE_DIR . "/storage/temp/" . $data["attachment_directory"] . "/" . $data["attachment_filename"];
        $old_dir_path = BASE_DIR . "/storage/temp/" . $data["attachment_directory"];
        $new_dir_path = BASE_DIR . "/storage/files/" . $data["attachment_directory"];
        $extension = pathinfo($file_path, PATHINFO_EXTENSION);
        $thumbname = generateThumbnailName($data["attachment_filename"]); //if its an image

        //file extension and file size (human readable)
        $data += [
            'attachment_extension' => $extension,
            'attachment_size' => humanFileSize(filesize($file_path)),
        ];

        //validation: file exists
        if (!file_exists($file_path)) {
            Log::error("the attachment could not be found", ['process' => '[AttachmentRepository]', 'ref' => config('app.debug_ref'), 'function' => __function__, 'file' => basename(__FILE__), 'line' => __line__, 'path' => __file__, 'path' => $file_path]);
            return false;
        }

        //check if the file is an image
        if (is_array(getimagesize($file_path))) {
            //data
            $data += [
                'attachment_type' => 'image',
                'attachment_thumbname' => $thumbname,
            ];
        } else {
            //data
            $data += [
                'attachment_type' => 'file',
                'attachment_thumbname' => '',
            ];
        }

        //move directory
        File::moveDirectory($old_dir_path, $new_dir_path, true);

        //save to database
        $attachment_id = $this->create($data);
    }

    public function processAvatar($data = []) {

        //sanity
        if ($data["directory"] == '' || $data["filename"] == '') {
            Log::error("required information is missing (directory or filename)", ['process' => '[AttachmentRepository]', 'ref' => config('app.debug_ref'), 'function' => __function__, 'file' => basename(__FILE__), 'line' => __line__, 'path' => __file__, 'data' => $data]);
            return false;
        }

        //path to this directory in the temp folder
        $file_path = BASE_DIR . "/storage/temp/" . $data["directory"] . "/" . $data["filename"];
        $old_dir_path = BASE_DIR . "/storage/temp/" . $data["directory"];
        $new_dir_path = BASE_DIR . "/storage/avatars/" . $data["directory"];

        //validation: file exists
        if (!file_exists($file_path)) {
            Log::error("the avatar file could not be found", ['process' => '[AttachmentRepository]', 'ref' => config('app.debug_ref'), 'function' => __function__, 'file' => basename(__FILE__), 'line' => __line__, 'path' => __file__, 'path' => $file_path]);
            return false;
        }

        //check if the file is an image
        if (!is_array(getimagesize($file_path))) {
            Log::error("the avatar file is not an image", ['process' => '[AttachmentRepository]', 'ref' => config('app.debug_ref'), 'function' => __function__, 'file' => basename(__FILE__), 'line' => __line__, 'path' => __file__, 'path' => $file_path]);
            return false;
        }

        //move directory
        File::moveDirectory($old_dir_path, $new_dir_path, true);

        return true;
    }
    
    public function processClientLogo($data = []) {

        //sanity
        if ($data["directory"] == '' || $data["filename"] == '') {
            Log::error("required information is missing (directory or filename)", ['process' => '[attachments-client-logo]', 'ref' => config('app.debug_ref'), 'function' => __function__, 'file' => basename(__FILE__), 'line' => __line__, 'path' => __file__, 'data' => $data] ?? '');
            return false;
        }

        //path to this directory in the temp folder
        $file_path = BASE_DIR . "/storage/temp/" . $data["directory"] . "/" . $data["filename"];
        $old_dir_path = BASE_DIR . "/storage/temp/" . $data["directory"];
        $new_dir_path = BASE_DIR . "/storage/logos/clients/" . $data["directory"];

        //validation: file exists
        if (!file_exists($file_path)) {
            Log::error("the logo file could not be found", ['process' => '[attachments-client-logo]', 'ref' => config('app.debug_ref'), 'function' => __function__, 'file' => basename(__FILE__), 'line' => __line__, 'path' => __file__, 'path' => $file_path] ?? '');
            return false;
        }

        //check if the file is an image
        if (!is_array(@getimagesize($file_path))) {
            Log::error("the logo file is not an image", ['process' => '[attachments-client-logo]', 'ref' => config('app.debug_ref'), 'function' => __function__, 'file' => basename(__FILE__), 'line' => __line__, 'path' => __file__, 'path' => $file_path] ?? '');
            return false;
        }

        //move directory
        File::moveDirectory($old_dir_path, $new_dir_path, true);

        //return
        return true;
    }
   
    public function processAppLogo($data = []) {

        //sanity
        if ($data["directory"] == '' || $data["filename"] == '' || !in_array($data["logo_size"], ['small', 'large'])) {
            Log::error("required information is missing (directory or filename)", ['process' => '[attachments-app-logo]', 'ref' => config('app.debug_ref'), 'function' => __function__, 'file' => basename(__FILE__), 'line' => __line__, 'path' => __file__, 'data' => $data] ?? '');
            return false;
        }

        //path to this directory in the temp folder
        $uploaded_file = BASE_DIR . "/storage/temp/" . $data["directory"] . "/" . $data["filename"];
        $new_file = BASE_DIR . "/storage/logos/app/" . $data["new_filename"];

        //validation: file exists
        if (!file_exists($uploaded_file)) {
            Log::error("the logo file could not be found", ['process' => '[attachments-app-logo]', 'ref' => config('app.debug_ref'), 'function' => __function__, 'file' => basename(__FILE__), 'line' => __line__, 'path' => __file__, 'path' => $file_path] ?? '');
            return false;
        }

        //check if the file is an image
        if (!is_array(@getimagesize($uploaded_file))) {
            Log::error("the logo file is not an image", ['process' => '[attachments-app-logo]', 'ref' => config('app.debug_ref'), 'function' => __function__, 'file' => basename(__FILE__), 'line' => __line__, 'path' => __file__, 'path' => $file_path] ?? '');
            return false;
        }

        //delete the old logo - nolonger doing this because of SaaS version (march 2023)
        //@unlink($current_file);

        //move the file
        @rename($uploaded_file, $new_file);

        return true;
    }

    public function processGeneralFile($data = []) {

        //validate
        if(!isset($data["directory"]) || $data["directory"] == ''){
            Log::error("file data is missing", ['process' => '[AttachmentRepository]', 'ref' => config('app.debug_ref'), 'function' => __function__, 'file' => basename(__FILE__), 'line' => __line__, 'path' => __file__]);
            return false;
        }

        if(!isset($data["filename"]) || $data["filename"] == ''){
            Log::error("file data is missing", ['process' => '[AttachmentRepository]', 'ref' => config('app.debug_ref'), 'function' => __function__, 'file' => basename(__FILE__), 'line' => __line__, 'path' => __file__]);
            return false;
        }

        //path to this directory in the temp folder
        $file_path = BASE_DIR . "/storage/temp/" . $data["directory"] . "/" . $data["filename"];
        $old_dir_path = BASE_DIR . "/storage/temp/" . $data["directory"];
        $new_dir_path = BASE_DIR . "/storage/files/" . $data["directory"];
        $new_file_path = BASE_DIR . "/storage/files/" . $data["directory"] . "/" . $data["filename"];
        $extension = pathinfo($file_path, PATHINFO_EXTENSION);
        $filesize = humanFileSize(filesize($file_path));

        //file extension and file size (human readable)
        $data += [
            'attachment_extension' => $extension,
            'attachment_size' => $filesize,
        ];

        //validation: file exists
        if (!file_exists($file_path)) {
            Log::error("the attachment could not be found", ['process' => '[AttachmentRepository]', 'ref' => config('app.debug_ref'), 'function' => __function__, 'file' => basename(__FILE__), 'line' => __line__, 'path' => __file__, 'path' => $file_path]);
            return false;
        }

        //check if the file is an image
        if (is_array(getimagesize($file_path))) {
            $filetype = 'image';
        } else {
            $filetype = 'file';
        }

        //move directory
        File::moveDirectory($old_dir_path, $new_dir_path, true);

        //return the new file details
        return [
            'filename' => $data["filename"],
            'directory' => $data["directory"],
            'filepath' => $new_file_path,
            'extension' => $extension,
            'filename' => $data["filename"],
            'filetype' => $filetype,
            'filesize' => $filesize,
        ];
    }

}
