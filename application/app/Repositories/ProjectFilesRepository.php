<?php

namespace App\Repositories;

use App\Models\ProjectFiles;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Log;

class ProjectFilesRepository
{
    protected $project_files;

    public function __construct(ProjectFiles $project_files)
    {
        $this->project_files = $project_files;
    }
    public function filter($params = '')
    {
        //new query
        $attachments = $this->project_files->newQuery();
        $attachments->with([
            'project_management'
        ]);

        if (isset($params['project_management_id']) && is_numeric($params['project_management_id'])) {
            $attachments->where('project_management_id', $params['project_management_id']);
        }
        // Tìm kiếm theo id
        if (isset($params['id']) && is_numeric($params['id'])) {
            $attachments->where('id', $params['id']);
        }
        // Tìm kiếm theo name
        if (isset($params['name']) && is_numeric($params['name'])) {
            $attachments->where('name', $params['name']);
        }

        // Sắp xếp data    
        if (isset($params["sortorder"]) && in_array($params["sortorder"], array('desc', 'asc')) && request('orderby') != '') {
            if (Schema::hasColumn('project_files', request('orderby'))) {
                $attachments->orderBy(request('orderby'), $params["sortorder"]);
            }
        } else {
            //default sorting
            $attachments->orderBy('id', 'asc');
        }

        return $attachments;
    }

    public function create($project_files)
    {
        if (is_null($project_files)) {
            return;
        }
        $data = [];
        foreach ($project_files as $item) {
            $data[] = [
                "project_management_id"    => $item['project_management_id'] ?? '',
                "file_name"                => $item['file_name'] ?? '',
                "created_by"               => $item['created_by'] ?? auth()->user()->id,
                "created_at"               => $item['created_at'] ?? Carbon::now()->format('Y-m-d h:m'),
            ];
        }
        return $this->project_files->insert($data);
    }
    public function update($data = '', $id)
    {
        //save new user
        $item = $this->project_files->where('id', $id)->first();
        //validate
        if (!is_array($data)) {
            Log::error("validation error - invalid params", ['process' => '[AttachmentRepository]', config('app.debug_ref'), 'function' => __function__, 'file' => basename(__FILE__), 'line' => __line__, 'path' => __file__]);
            return false;
        }

        //data       
        $item->project_management_id    = $project_files['project_management_id'] ?? '';
        $item->file_name                = $project_files['file_name'] ?? '';
        $item->updated_by               = auth()->user()->id;
        $item->updated_at               = Carbon::now()->format('Y-m-d h:m');

        //save and return id
        if ($item->save()) {
            return $item;
        } else {
            return false;
        }
    }
    public function process($data = [])
    {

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

    public function processAvatar($data = [])
    {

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

    public function processClientLogo($data = [])
    {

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

    public function processAppLogo($data = [])
    {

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

    public function processGeneralFile($data = [])
    {
        //validate
        if (!isset($data["directory"]) || $data["directory"] == '') {
            Log::error("file data is missing", ['process' => '[AttachmentRepository]', 'ref' => config('app.debug_ref'), 'function' => __function__, 'file' => basename(__FILE__), 'line' => __line__, 'path' => __file__]);
            return false;
        }

        if (!isset($data["filename"]) || $data["filename"] == '') {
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
    public function destroy($id){
        try {
            DB::beginTransaction();
            $project_files = $this->filter($id);
            $project_files = $project_files->first();
            $project_files->deleted_at = Carbon::now();
            $project_files->deleted_by = auth()->user()->id;
            $project_files->save();
            DB::commit();
            $data = [
                'type' => 'remove-basic',
                'element' => "#team_$id",
            ];
            return $data;
        } catch (\Throwable | \Exception $th) {
            DB::rollBack();
            return [
                "status"    => false,
                "message"   => $th->getMessage()
            ];
        }
    }

    // ------------------------------------------------------------------------------------------------------
    private function delete_file($project_file){
        // Kiểm tra xem file có tồn tại không
        $data = $project_file->get()->pluck('file_name')->toArray();
        $dem = 0;
        foreach ($data as $item) {
            if (file_exists($item)) {
                // Thử xoá file
                if (unlink($item)) {
                    $dem += 1;                    
                } 
            }
        }
        if($dem > 0) {
            return true;
        } else {
            return false;
        }
    }
    public function destroy_by_project_files($project_management_id){
        $params['project_management_id'] = $project_management_id;
        $project_file = $this->filter($params);
        $this->delete_file($project_file);
        $delete = $project_file->delete();
        return $delete;
    }
}
