<?php

namespace App\Repositories;

use App\Models\ExpenditureFile;
use App\Models\ExpenditureItem;
use App\Models\ExpenditureProofFile;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ExpenditureItemRepository
{
    public function search()
    {
        $query = ExpenditureItem::query();

        if (request()->filled('orderby')) {
            $sortField = request('orderby');
            $sortOrder = request('sortorder') === 'desc' ? 'desc' : 'asc';

            $allowedSortFields = [
                'item_name', 'item_code', 'item_type',
                'direct_cost', 'indirect_cost', 'reserve_cost',
                'total_estimate', 'project_id', 'unit_type', 'created_at'
            ];

            if (in_array($sortField, $allowedSortFields)) {
                $query->orderBy($sortField, $sortOrder);
            } else {
                $query->orderBy('id', 'desc');
            }
        } else {
            $query->orderBy('id', 'desc');
        }

        return $query->paginate(10);
    }

    public function find($id)
    {
        return ExpenditureItem::findOrFail($id);
    }

    /**
     * Lưu file upload từ input hidden hoặc file trực tiếp
     */
    private function saveUploadedFiles($item, array $files, string $relation)
    {
        if (empty($files)) {
            return;
        }

        $model = $item->{$relation}();

        foreach ($files as $filePath) {
            if (empty($filePath)) {
                continue;
            }
            $isFileExist = $model->where('file_path', 'like', "%$filePath")->exists();
            if ($isFileExist) {
                continue;
            }
            $model->create([
                'file_name'   => basename($filePath),
                'file_path'   => 'storage/files/' . basename($filePath),
                'mime_type'   => pathinfo($filePath, PATHINFO_EXTENSION),
                'uploaded_by' => Auth::id(),
            ]);
        }
    }

    public function create(array $data)
    {
        DB::beginTransaction();
        try {
            $data['total_estimate'] = ($data['direct_cost'] ?? 0)
                + ($data['indirect_cost'] ?? 0)
                + ($data['reserve_cost'] ?? 0);

            $data['created_by'] = Auth::id();
            $data['created_at'] = Carbon::now();

            $item = ExpenditureItem::create($data);


            $this->saveUploadedFiles($item, $data['upload_file_urls'] ?? [], 'files');
            $this->saveUploadedFiles($item, $data['proof_file_urls'] ?? [], 'proofFiles');

            DB::commit();
            return $item;

        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id,array $data)
    {
        $item = ExpenditureItem::findOrFail($id);
        $item->update($data);

        if (isset($data['keep_file_ids'])) {
            DB::table('expenditure_files')
                ->where('expenditure_item_id', $item->id)
                ->whereNotIn('id', $data['keep_file_ids'])
                ->delete();
        }

        if (!empty($data['upload_file_urls'])) {
            foreach ($data['upload_file_urls'] as $url) {
                if (!empty($url)) {
                    ExpenditureFile::create([
                        'expenditure_item_id' => $item->id,
                        'file_name' => basename($url),
                        'file_path' => $url,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        if (isset($data['keep_proof_ids'])) {
            DB::table('expenditure_proof_files')
                ->where('expenditure_item_id', $item->id)
                ->whereNotIn('id', $data['keep_proof_ids'])
                ->delete();
        }

        if (!empty($data['proof_file_urls'])) {
            foreach ($data['proof_file_urls'] as $url) {
                if (!empty($url)) {
                    ExpenditureProofFile::create([
                        'expenditure_item_id' => $item->id,
                        'file_name' => basename($url),
                        'file_path' => $url,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        return $item->fresh(['files', 'proofFiles']);
    }

    public function delete($id)
    {
        return ExpenditureItem::destroy($id);
    }
}