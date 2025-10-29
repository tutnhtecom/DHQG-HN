<?php

namespace App\Http\Requests\ExpenditureItem;

use Illuminate\Foundation\Http\FormRequest;

class ExpenditureItemRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules()
    {
        return [
            'creator_name'          => 'required|string|max:255',
            'created_date'          => 'required|date',
            'item_name'             => 'required|string|max:255',
            'item_code'             => 'required|string|max:50',
            'item_type'             => 'required|string',
            'direct_cost'           => 'nullable|numeric|min:0',
            'indirect_cost'         => 'nullable|numeric|min:0',
            'investor_id'           => 'nullable|exists:project_owner,id',
            'contractor_id'         => 'nullable|integer',
            'reserve_cost'          => 'nullable|numeric|min:0',
            'project_id'            => 'required|exists:project_management,id',
            'execution_unit'        => 'required|string|in:investor,contractor',
            'description'           => 'nullable|string',
            'work_volume'           => 'nullable|numeric|min:0',
            'unit'                  => 'nullable|string|max:50',
            'usage_standard'        => 'nullable|string',
            'unit_price'            => 'nullable|numeric|min:0',
            'cost_method'           => 'required|string',
            'other_method_detail'   => 'nullable|string',
            'is_confirmed'          => 'sometimes|in:on,off,1,0,true,false',
            'upload_file_url_'      => 'array',
            'proof_file_url_'       => 'array',
        ];
    }
}
