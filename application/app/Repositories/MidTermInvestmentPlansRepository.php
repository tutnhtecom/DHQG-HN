<?php

namespace App\Repositories;

use App\Models\MidTermInvestmentPlans\MidTermInvestmentPlans;
use Illuminate\Support\Facades\DB;

class MidTermInvestmentPlansRepository extends BaseRepository
{
    private array $with = [];

    public function getModel(): string
    {
        return MidTermInvestmentPlans::class;
    }

    public function withRelation($with = null): static
    {
        if (!is_array($with)) {
            $with = [
                'previousPeriodResults',
                'investmentStructures',
                'capitalSources',
                'odaLoans',
                'sectorCapitals',
                'projectPriorities',
            ];
        }
        $this->with = $with;
        return $this;
    }

    public function search($id = null)
    {
        $query = $this->model->query()->with($this->with);

        if ($id) {
            $query->where('id', $id);
        }

        $param = request(bid_query_keys());
        if (!empty($param['orderby']) && !empty($param['sortorder'])) {
            $query->orderBy($param['orderby'], $param['sortorder']);
        }

        return $query;
    }

    /**
     * @param array $data
     * @return mixed
     */
    public function create($data = [])
    {
        try {
            DB::beginTransaction();

            // Create main plan
            $plan = $this->model->create($this->extractMainPlanData($data));

            // Create related data
            $this->createOrUpdateRelatedData($plan, $data);

            DB::commit();
            return $plan;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * @param mixed $id
     * @param array $attribute = []
     * @return mixed
     */
    public function update($id, $attribute = [])
    {
        try {
            DB::beginTransaction();

            $plan = $this->model->findOrFail($id);
            
            // Update main plan
            $plan->update($this->extractMainPlanData($attribute = []));

            // Update related data
            $this->createOrUpdateRelatedData($plan, $attribute = []);

            DB::commit();
            return $plan;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function delete($id)
    {
        try {
            DB::beginTransaction();

            $plan = $this->model->findOrFail($id);
            $plan->delete();

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    private function extractMainPlanData(array $data): array
    {
        return array_filter([
            'agency_name' => $data['agency_name'] ?? null,
            'agency_code' => $data['agency_code'] ?? null,
            'program_code' => $data['program_code'] ?? null,
            'previous_approval_date' => $data['previous_approval_date'] ?? null,
            'approval_authority' => $data['approval_authority'] ?? null,
            'preparer_name' => $data['preparer_name'] ?? null,
            'preparer_position' => $data['preparer_position'] ?? null,
            'phone_number' => $data['phone_number'] ?? null,
            'email' => $data['email'] ?? null,
            'contact_address' => $data['contact_address'] ?? null,
            'plan_start_year' => $data['plan_start_year'] ?? null,
            'plan_end_year' => $data['plan_end_year'] ?? null,
            'plan_date_create' => $data['plan_date_create'] ?? null,
            'allocated_midterm_capital' => $data['allocated_midterm_capital'] ?? null,
            'total_state_budget_capital' => $data['total_state_budget_capital'] ?? null,
            'total_central_budget_capital' => $data['total_central_budget_capital'] ?? null,
            'total_local_budget_capital' => $data['total_local_budget_capital'] ?? null,
            'targeted_supplement_capital' => $data['targeted_supplement_capital'] ?? null,
            'reserve_capital' => $data['reserve_capital'] ?? null,
            'allocation_principles' => $data['allocation_principles'] ?? null,
            'allocation_criteria' => $data['allocation_criteria'] ?? null,
            'allocation_rates' => $data['allocation_rates'] ?? null,
            'implementation_solutions' => $data['implementation_solutions'] ?? null,
            'expected_results' => $data['expected_results'] ?? null,
            'socioeconomic_efficiency' => $data['socioeconomic_efficiency'] ?? null,
            'risks_mitigation' => $data['risks_mitigation'] ?? null,
            'proposals' => $data['proposals'] ?? null,
            'difficulties' => $data['difficulties'] ?? null,
            'solution_proposals' => $data['solution_proposals'] ?? null,
            'attachment_files' => $data['attachment_files'] ?? null,
        ], function ($value) {
            return !is_null($value);
        });
    }

    private function createOrUpdateRelatedData($plan, array $data): void
    {
        // Previous Period Results
        if (!empty($data['previousPeriodResults'])) {
            $plan->previousPeriodResults()->delete();
            $plan->previousPeriodResults()->createMany($data['previousPeriodResults']);
        }

        // Investment Structures
        if (!empty($data['investmentStructures'])) {
            $plan->investmentStructures()->delete();
            $plan->investmentStructures()->createMany($data['investmentStructures']);
        }

        // Capital Sources
        if (!empty($data['capitalSources'])) {
            $plan->capitalSources()->delete();
            $plan->capitalSources()->createMany($data['capitalSources']);
        }

        // ODA Loans
        if (!empty($data['odaLoans'])) {
            $plan->odaLoans()->delete();
            $plan->odaLoans()->createMany($data['odaLoans']);
        }

        // Sector Capitals
        if (!empty($data['sectorCapitals'])) {
            $plan->sectorCapitals()->delete();
            $plan->sectorCapitals()->createMany($data['sectorCapitals']);
        }

        // Project Priorities
        if (!empty($data['projectPriorities'])) {
            $plan->projectPriorities()->delete();
            $plan->projectPriorities()->createMany($data['projectPriorities']);
        }
    }
}
