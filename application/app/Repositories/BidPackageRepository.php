<?php

namespace App\Repositories;

use App\Helpers\PaginateHelper;
use App\Models\BidPackageManagement;
use Illuminate\Support\Facades\DB;

class BidPackageRepository extends BaseRepository
{
    private array $with = [];

    public function getModel(): string
    {
        return BidPackageManagement::class;
    }

    public function withRelation($with = null): static
    {
        if (!is_array($with)) {
            $with = ['phases', 'additionalPurchases', 'technicalRequirements'];
        }
        $this->with = $with;
        return $this;
    }

    public function search($id = null)
    {
        $query = $this->model
            ->query()
            ->with($this->with)
            ->whereNull('deleted_at');

        if ($id) {
            $query->where('id', $id);
        }

        $param = request(bid_query_keys());
        if (!empty($param['orderby']) && !empty($param['sortorder'])) {
            $query->orderBy($param['orderby'], $param['sortorder']);
        }

        $this->with = [];

        return $query;
    }

    public function listPaginate(): PaginateHelper
    {
        return PaginateHelper::create($this->search());
    }

    public function create($attributes = [])
    {
        DB::beginTransaction();
        try {
            $bidPackage = parent::create($attributes);
            if (!$bidPackage) {
                return false;
            }

            // Lưu giai đoạn
            if (!empty($attributes['phases'])) {
                foreach ($attributes['phases'] as $phase) {
                    $bidPackage->phases()->create($phase);
                }
            }

            // Lưu mua thêm
            if (!empty($attributes['additional_purchases'])) {
                foreach ($attributes['additional_purchases'] as $purchase) {
                    $bidPackage->additionalPurchases()->create($purchase);
                }
            }

            // Lưu yêu cầu kỹ thuật
            if (!empty($attributes['technical_requirements'])) {
                foreach ($attributes['technical_requirements'] as $requirement) {
                    if (isset($requirement['file'])) {
                        $file = $requirement['file'];
                        $path = $file->store('technical_requirements', 'public');
                        $requirement['file_path'] = $path;
                        unset($requirement['file']);
                    }
                    $bidPackage->technicalRequirements()->create($requirement);
                }
            }

            DB::commit();
            return $bidPackage;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id, $attributes = [])
    {
        $bidPackage = $this->find($id);
        if (!$bidPackage) {
            return false;
        }

        DB::beginTransaction();
        try {
            // Cập nhật thông tin chính
            $bidPackage->update($attributes);

            // Cập nhật giai đoạn
            $bidPackage->phases()->delete();
            if (!empty($attributes['phases'])) {
                foreach ($attributes['phases'] as $phase) {
                    $bidPackage->phases()->create($phase);
                }
            }

            // Cập nhật mua thêm
            $bidPackage->additionalPurchases()->delete();
            if (!empty($attributes['additional_purchases'])) {
                foreach ($attributes['additional_purchases'] as $purchase) {
                    $bidPackage->additionalPurchases()->create($purchase);
                }
            }

            // Cập nhật yêu cầu kỹ thuật
            $bidPackage->technicalRequirements()->delete();
            if (!empty($attributes['technical_requirements'])) {
                foreach ($attributes['technical_requirements'] as $requirement) {
                    if (isset($requirement['file'])) {
                        $file = $requirement['file'];
                        $path = $file->store('technical_requirements', 'public');
                        $requirement['file_path'] = $path;
                        unset($requirement['file']);
                    }
                    $bidPackage->technicalRequirements()->create($requirement);
                }
            }

            DB::commit();
            return $bidPackage;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function delete($id): bool
    {
        $bidPackage = $this->find($id);

        // Xóa các relationship trước
        $bidPackage->phases()->delete();
        $bidPackage->additionalPurchases()->delete();
        $bidPackage->technicalRequirements()->delete();

        return parent::delete($id);
    }
}
