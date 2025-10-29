<?php

namespace App\Repositories;

use App\Helpers\PaginateHelper;
use App\Models\Modules\AnnualCapitalPlan\ACPPlan;
use Illuminate\Support\Facades\DB;

class AnnualCapitalPlanRepository extends BaseRepository
{
    private array $with = [];

    public function getModel()
    {
        return ACPPlan::class;
    }

    public function withRelation($with = null): static
    {
        if (!is_array($with)) {
            $with = ['targets', 'otherCapitals', 'projects', 'expectedResults', 'attachments'];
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

        // Search filters
        if ($search = request('search')) {
            $query->where(function($q) use ($search) {
                $q->where('agency_name', 'like', "%{$search}%")
                    ->orWhere('agency_code', 'like', "%{$search}%")
                    ->orWhere('plan_year', 'like', "%{$search}%");
            });
        }

        // Filter: Status
        if (request()->filled('filter_status')) {
            $statuses = request('filter_status');
            if (is_array($statuses)) {
                $query->whereIn('status', $statuses);
            } else {
                $query->where('status', $statuses);
            }
        }

        // Filter: Plan year
        if (request()->filled('filter_plan_year')) {
            $query->where('plan_year', request('filter_plan_year'));
        }

        // Filter: Created date range
        if (request()->filled('filter_created_date_start')) {
            $query->whereDate('created_at', '>=', request('filter_created_date_start'));
        }
        if (request()->filled('filter_created_date_end')) {
            $query->whereDate('created_at', '<=', request('filter_created_date_end'));
        }

        // Sorting
        $orderby = request('orderby', 'created_at');
        $sortorder = request('sortorder', 'desc');

        // Validate sortorder
        if (!in_array(strtolower($sortorder), ['asc', 'desc'])) {
            $sortorder = 'desc';
        }

        // Validate orderby column exists in table
        $allowedColumns = ['id', 'agency_name', 'plan_year', 'status', 'created_at', 'updated_at'];
        if (in_array($orderby, $allowedColumns)) {
            $query->orderBy($orderby, $sortorder);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        return $query;
    }

    public function listPaginate(): PaginateHelper
    {
        return PaginateHelper::create($this->search());
    }


    public function create($attributes = [])
    {
        $dataTest = [
            "agency_name" => "Đơn vị 1",
            "agency_code" => "A12332",
            "agency_address" => "Cà Mau",
            "creator_name" => "Trần Tuấn Hưng",
            "creator_position" => "Đại biểu",
            "contact_phone" => "0399888772",
            "contact_email" => "tuanhung@gmail.com",
            "plan_year" => "2019",
            "plan_created_date" => "2025-10-26",
            "previous_summary" => "Tóm tắt tình hình thực hiện kế hoạch năm trước",
            "previous_limitations" => "Không tồn đọng",
            "investment_orientation" => "Định hướng mới",
            "investment_goals" => "Mục tiêu mới",
            "total_investment" => "5000000",
            "capital_analysis" => "Khả năng huy động các nguồn vốn",
            "central_budget" => "6000000",
            "local_budget" => "7000000",
            "oda_loan" => "20000000",
            "management_solutions" => "Các giải pháp điều hành",
            "proposals" => "Đề xuất kiến nghị",
            "difficulties" => "Các khó khăn",
            "proposed_solutions" => "Các đề xuất giải pháp xử lý",

            "targets" => [
                [
                    "title" => "Chỉ tiêu 1",
                    "result" => "Đạt 100%",
                ],
                [
                    "title" => "Chỉ tiêu 2",
                    "result" => "300%",
                ],
            ],

            "other_capitals" => [
                [
                    "source" => "Cá nhân",
                    "amount" => "5000000",
                ],
                [
                    "source" => "Tập đoàn",
                    "amount" => "1000000",
                ],
            ],

            "projects" => [
                [
                    "name" => "Dự án thí điểm",
                    "objective" => "Mục tiêu",
                    "location" => "Hà Nội",
                    "scale" => "100",
                    "total_investment" => "7000000000",
                    "capital_source" => "5000000000",
                    "duration" => "2025-2027",
                    "allocation" => "3000000000",
                    "note" => "Ghi chú",
                ],
            ],

            "expected_results" => [
                [
                    "indicator" => "Chỉ tiêu 1 của giải pháp",
                    "expected_value" => "50",
                ],
                [
                    "indicator" => "Chỉ tiêu 2 của giải pháp",
                    "expected_value" => "75",
                ],
            ],

            "attachments" => [
                [
                    "file" => null,
                ],
            ],
        ];
//        dd($dataTest);
        DB::beginTransaction();
        try {
            // Extract relationships data
            $targets = $attributes['targets'] ?? [];
            $otherCapitals = $attributes['other_capitals'] ?? [];
            $projects = $attributes['projects'] ?? [];
            $expectedResults = $attributes['expected_results'] ?? [];
            $attachments = $attributes['attachments'] ?? [];

            // Remove relationships from main attributes
            unset($attributes['targets'], $attributes['other_capitals'], $attributes['projects'],
                  $attributes['expected_results'], $attributes['attachments']);

            // Create main plan
            $plan = parent::create($attributes);
            if (!$plan) {
                DB::rollBack();
                return false;
            }

            // Save targets
            if (!empty($targets)) {
                foreach ($targets as $target) {
                    if (!empty($target['title'])) {
                        $plan->targets()->create($target);
                    }
                }
            }

            // Save other capitals
            if (!empty($otherCapitals)) {
                foreach ($otherCapitals as $capital) {
                    if (!empty($capital['source'])) {
                        $plan->otherCapitals()->create($capital);
                    }
                }
            }

            // Save projects
            if (!empty($projects)) {
                foreach ($projects as $project) {
                    if (!empty($project['name'])) {
                        $plan->projects()->create($project);
                    }
                }
            }

            // Save expected results
            if (!empty($expectedResults)) {
                foreach ($expectedResults as $result) {
                    if (!empty($result['indicator'])) {
                        $plan->expectedResults()->create($result);
                    }
                }
            }

            // Save attachments (handle file uploads)
            if (!empty($attachments)) {
                foreach ($attachments as $attachment) {
                    if (!empty($attachment['file']) && $attachment['file'] instanceof \Illuminate\Http\UploadedFile) {
                        $file = $attachment['file'];
                        $fileName = time() . '_' . $file->getClientOriginalName();
                        $filePath = $file->storeAs('annual_capital_attachments', $fileName, 'public');

                        $plan->attachments()->create([
                            'file_path' => $filePath,
                            'file_name' => $file->getClientOriginalName()
                        ]);
                    }
                }
            }

            DB::commit();
            return $plan;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id, $attributes = [])
    {
        $plan = $this->find($id);
        if (!$plan) {
            return false;
        }

        DB::beginTransaction();
        try {
            // Extract relationships data
            $targets = $attributes['targets'] ?? [];
            $otherCapitals = $attributes['other_capitals'] ?? [];
            $projects = $attributes['projects'] ?? [];
            $expectedResults = $attributes['expected_results'] ?? [];
            $attachments = $attributes['attachments'] ?? [];

            // Remove relationships from main attributes
            unset($attributes['targets'], $attributes['other_capitals'], $attributes['projects'],
                  $attributes['expected_results'], $attributes['attachments']);

            // Update main plan
            $plan->update($attributes);

            // Update targets - delete old and create new
            $plan->targets()->delete();
            if (!empty($targets)) {
                foreach ($targets as $target) {
                    if (!empty($target['title'])) {
                        $plan->targets()->create($target);
                    }
                }
            }

            // Update other capitals
            $plan->otherCapitals()->delete();
            if (!empty($otherCapitals)) {
                foreach ($otherCapitals as $capital) {
                    if (!empty($capital['source'])) {
                        $plan->otherCapitals()->create($capital);
                    }
                }
            }

            // Update projects
            $plan->projects()->delete();
            if (!empty($projects)) {
                foreach ($projects as $project) {
                    if (!empty($project['name'])) {
                        $plan->projects()->create($project);
                    }
                }
            }

            // Update expected results
            $plan->expectedResults()->delete();
            if (!empty($expectedResults)) {
                foreach ($expectedResults as $result) {
                    if (!empty($result['indicator'])) {
                        $plan->expectedResults()->create($result);
                    }
                }
            }

            // Update attachments (handle file uploads)
            if (!empty($attachments)) {
                foreach ($attachments as $attachment) {
                    if (!empty($attachment['file']) && $attachment['file'] instanceof \Illuminate\Http\UploadedFile) {
                        $file = $attachment['file'];
                        $fileName = time() . '_' . $file->getClientOriginalName();
                        $filePath = $file->storeAs('annual_capital_attachments', $fileName, 'public');

                        $plan->attachments()->create([
                            'file_path' => $filePath,
                            'file_name' => $file->getClientOriginalName()
                        ]);
                    }
                }
            }

            DB::commit();
            return $plan;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function delete($id): bool
    {
        return parent::delete($id);
    }
}