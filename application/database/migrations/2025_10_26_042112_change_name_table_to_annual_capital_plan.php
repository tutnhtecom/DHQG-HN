<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $modulePrefix = 'acp_';
        $tables = [
            'public_investment_plans'            => 'annual_capital_plans',
            'public_investment_targets'          => 'annual_capital_targets',
            'public_investment_other_capitals'   => 'annual_capital_other_capitals',
            'public_investment_projects'         => 'annual_capital_projects',
            'public_investment_expected_results' => 'annual_capital_expected_results',
            'public_investment_attachments'      => 'annual_capital_attachments',
        ];

        foreach ($tables as $old => $baseName) {
            $new = $modulePrefix . $baseName;

            if (Schema::hasTable($old) && !Schema::hasTable($new)) {
                Schema::rename($old, $new);
            }
        }
    }

    public function down(): void
    {
        $modulePrefix = 'acp_';

        $tables = [
            'annual_capital_plans',
            'annual_capital_targets',
            'annual_capital_other_capitals',
            'annual_capital_projects',
            'annual_capital_expected_results',
            'annual_capital_attachments',
        ];

        foreach ($tables as $baseName) {
            $old = $modulePrefix . $baseName;
            $new = str_replace('annual_capital_', 'public_investment_', $baseName);

            if (Schema::hasTable($old) && !Schema::hasTable($new)) {
                Schema::rename($old, $new);
            }
        }
    }
};
