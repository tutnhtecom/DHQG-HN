<?php

use App\Models\BankTreasury;
use App\Models\FundingSources;
use App\Models\ProjectManagement;
use App\Models\ProjectOwner;
use App\Models\StateTreasury;
use App\Models\SysRoles;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Auth\Authenticatable;

function init_fn_add_item_to_menu($module): Closure
{
    return function ($url, $lang_key) use ($module) {
        return [
            'url'     => _url($url),
            'title'   => cleanLang(__("lang.$lang_key")),
            'id'      => "{$module}_$lang_key",
            'submenu' => "submenu_{$module}_$lang_key",
        ];
    };
}

if (!function_exists('system_management_menu')) {
    function system_management_menu(): array
    {
        $fn = init_fn_add_item_to_menu('system_management');
        return [
            $fn('users', 'sm_list_account'),
            $fn('roles', 'sm_roles'),
            $fn('permissions', 'sm_permissions'),
            $fn('app/settings/general', 'sm_system_setting'),
            $fn('sm-backup', 'sm_backup'),
            $fn('sm-lookup', 'sm_lookup'),
        ];
    }
}

if (!function_exists('categories_menu')) {
    function categories_menu(): array
    {
        $fn = init_fn_add_item_to_menu('category');
        return [
            $fn('project-management', 'project_management'),
            $fn('national-target-program', 'national_target_program'),
            $fn('contract-management', 'contract_management'),
            $fn('bid-package', 'bid_package_management'),
            $fn('supplier-management', 'supplier_management'),
            $fn('bank-treasury', 'bank_treasury'),
            $fn('state-treasury', 'state_treasury'),
            $fn('funding-source', 'funding_source'),
            $fn('expenditure-item', 'expenditure_item'),
            $fn('project-owner', 'project_owner'),
            $fn('project-management-unit', 'project_management_unit'),
        ];
    }
}

if (!function_exists('planning_subsystem_menu')) {
    function planning_subsystem_menu(): array
    {
        $fn = init_fn_add_item_to_menu('planning_subsystem');
        return [
            $fn('registration-of-medium-term-capital-plan', 'ps_registration-of-medium-term-capital-plan'),
            $fn('registration-of-annual-capital-plan', 'ps_registration-of-annual-capital-plan'),
            $fn('total-investment-capital', 'ps_total-investment-capital'),
            $fn('cost-estimate', 'ps_cost-estimate'),
            $fn('capital-plan', 'ps_capital-plan'),
        ];
    }
}

if (!function_exists('settlement_subsystem_menu')) {
    function settlement_subsystem_menu(): array
    {
        $fn = init_fn_add_item_to_menu('settlement_subsystem');
        return [
            $fn('preparation-of-settlement-submission', 'ss_preparation-of-settlement-submission'),
            $fn('settlement-verification', 'ss_settlement-verification'),
            $fn('settlement-approval', 'ss_settlement-approval'),
            $fn('document-management', 'ss_document-management'),
            $fn('handover-receipt', 'ss_handover-receipt'),
        ];
    }
}

if (!function_exists('unique_code')) {
    function unique_code($limit = 9): string
    {
        return substr(base_convert(sha1(uniqid(mt_rand())), 16, 36), 0, $limit);
    }
}

function convert_datetime($date, $toFormat, $fromFormat = 'Y-m-d'): string
{
    return empty($date) ? '' : Carbon::createFromFormat($fromFormat, $date)->format($toFormat);
}

function convertDatetime($date, $format = 'Y-m-d'): string
{
    return empty($date) ? '' : Carbon::parse($date)->format($format);
}

function renderTypeText($key, $type): string
{
    return match ($type) {
        'account_type'  => StateTreasury::ACCOUNT_TYPE[$key] ?? '',
        'currency_type' => StateTreasury::CURRENCY_TYPE[$key] ?? '',
        'pm_type'       => ProjectManagement::LAND_TYPE[$key] ?? '',
        default         => '',
    };
}

function renderBankTreasuryText($key, $type): string
{
    return match ($type) {
        'account_type'  => BankTreasury::ACCOUNT_TYPE[$key] ?? '',
        'currency_type' => BankTreasury::CURRENCY_TYPE[$key] ?? '',
        default         => '',
    };
}

function renderProjectOwnerText($key): string
{
    return ProjectOwner::INVESTOR_TYPES[$key] ?? '';
}

function renderText($key, $obj): string
{
    return match ($obj) {
        'funding_captial_source' => FundingSources::CAPITAL_SOURCE[$key] ?? '',
        'funding_status'         => FundingSources::FUNDING_STATUS[$key] ?? '',
        'project_owner'          => ProjectOwner::INVESTOR_TYPES[$key] ?? '',
        'role_status'            => SysRoles::ROLE_STATUS[$key] ?? '',
        default                  => '',
    };
}

function renderCurrencyText($key): string
{
    return number_format($key, 0, '.', ',');
}

function renderActiveText($value): string
{
    if (intval($value) === 1) {
        return __('lang.funding_is_active');
    } else {
        return __('lang.funding_is_inactive');
    }
}

if (!function_exists('user')) {
    function user(): User|Authenticatable|null
    {
        return auth()->user();
    }
}

if (!function_exists('mergeLanguage')) {
    function mergeLanguage(&$lang, $module, $language): void
    {
        $path = APPLICATION_PATH . "/resources/lang_modules/$module/$language.php";
        if (!file_exists($path)) {
            return;
        }
        try {
            $newLanguage = include $path;

            foreach ($newLanguage as $key => $value) {
                if (!isset($lang[$key])) {
                    $lang[$key] = $value;
                }
            }
        } catch (\Exception $e) {
            //
        }
    }
}

if (!function_exists('sortUrl')) {
    function sortUrl($column, $default = 'asc'): string
    {
        $currentOrderBy = request('orderby');
        $currentOrder   = request('sortorder');
        $newOrder       = $default;

        if ($currentOrderBy === $column && !!$currentOrder) {
            $newOrder = $currentOrder === 'asc' ? 'desc' : 'asc';
        }

        $params = request()->only(bid_query_keys());
        foreach ($params as $key => $value) {
            if ($key === 'orderby') {
                $params[$key] = $column;
            }
            if ($key === 'sortorder') {
                $params[$key] = $newOrder;
            }
        }

        return buildUrlWithoutParams(null, [
            'orderby'   => $params['orderby'] ?? $column,
            'sortorder' => $params['sortorder'] ?? 'asc',
        ]);
    }
}

if (!function_exists('formatMoney')) {
    function formatMoney($amount, $defaultValue = '', $decimalCount = 0, $decimal = '.', $thousands = ',')
    {
        try {
            $decimalCount = abs((int)$decimalCount);
            $decimalCount = is_nan($decimalCount) ? 2 : $decimalCount;

            if (!is_numeric($amount)) {
                return $defaultValue;
            }

            $negativeSign = ($amount < 0) ? '-' : '';
            $amount = abs((float)$amount);

            // Làm tròn theo số chữ số thập phân
            $amount = number_format($amount, $decimalCount, $decimal, $thousands);

            // Gắn dấu âm nếu cần
            return $negativeSign . $amount;
        } catch (Exception $e) {
            return $defaultValue;
        }
    }
}

if (!function_exists('buildUrlWithSelectQuery')) {
    function buildUrlWithSelectQuery($keys = [], $url = null): string
    {
        $baseUrl = $url ?? request()->url();
        $query   = array_filter(request()->only($keys));
        return $baseUrl . (count($query) ? '?' . http_build_query($query) : '');
    }
}

if (!function_exists('bid_query_keys')) {
    function bid_query_keys(): array
    {
        return ['orderby', 'sortorder'];
    }
}

if (!function_exists('is_local')) {
    function is_local(): bool
    {
        return env('APP_ENV', '') === 'local';
    }
}

if (!function_exists('is_production')) {
    function is_production(): bool
    {
        return env('APP_ENV', '') === 'production';
    }
}

if (!function_exists('get_client_ip')) {
    function get_client_ip(): ?string
    {
        $keys = [
            'HTTP_CLIENT_IP',
            'HTTP_X_FORWARDED_FOR', // có thể chứa nhiều ip: "ip1, ip2, ..."
            'HTTP_X_FORWARDED',
            'HTTP_X_CLUSTER_CLIENT_IP',
            'HTTP_FORWARDED_FOR',
            'HTTP_FORWARDED',
            'REMOTE_ADDR'
        ];

        foreach ($keys as $key) {
            if (!empty($_SERVER[$key])) {
                $ipList = $_SERVER[$key];

                // Nếu là danh sách (x-forwarded-for), lấy ip đầu tiên không rỗng
                if (str_contains($ipList, ',')) {
                    $ips = array_map('trim', explode(',', $ipList));
                } else {
                    $ips = [trim($ipList)];
                }

                foreach ($ips as $ip) {
                    // Kiểm tra IP hợp lệ (IPv4 hoặc IPv6)
                    if (
                        filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_RES_RANGE) ||
                        filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE)
                    ) {
                        return $ip;
                    }
                    // Nếu muốn chấp nhận cả IP private/reserved, dùng:
                    // if (filter_var($ip, FILTER_VALIDATE_IP)) return $ip;
                }
            }
        }

        return null; // không lấy được IP
    }
}

if (!function_exists('buildUrlWithoutParams')) {
    /**
     * Build full URL with query parameters, excluding specific parameters
     *
     * Usage:
     * - buildUrlWithoutParams() - Use default ignored params, current URL
     * - buildUrlWithoutParams(['page']) - Exclude specific params, current URL
     * - buildUrlWithoutParams(null, '/custom-url') - Use default ignored params, custom URL
     * - buildUrlWithoutParams(null, ['status' => 'active']) - Use default ignored params, add include params
     * - buildUrlWithoutParams(['page'], '/custom-url') - Exclude specific params, custom URL
     * - buildUrlWithoutParams(['page'], ['status' => 'active']) - Exclude specific params, add include params
     * - buildUrlWithoutParams(['page'], ['status' => 'active'], '/custom-url') - All params
     *
     * @param array|null $excludeParams Parameters to ignore/exclude from URL (null = use default ignored params)
     * @param array|string|null $includeParamsOrUrl Additional params to include OR custom URL
     * @param string|null $url Base URL (default: current URL)
     * @return string Full URL with query string
     */
    function buildUrlWithoutParams(?array $excludeParams = null, array|string|null $includeParamsOrUrl = null, ?string $url = null): string
    {
        $includeParams = [];

        // Handle 2nd parameter: could be includeParams (array) or url (string)
        if (is_array($includeParamsOrUrl)) {
            $includeParams = $includeParamsOrUrl;
        } elseif (is_string($includeParamsOrUrl)) {
            $url = $includeParamsOrUrl;
        }

        $baseUrl = $url ?? request()->url();
        $queryParams = request()->query();

        // Use default ignored params if not provided
        if ($excludeParams === null) {
            $excludeParams = [
                'projects_menu_list',
                'visibility_left_menu_toggle_button',
                '^system_language',
                'user_has_due_reminder',
            ];
        }

        // Remove excluded parameters
        foreach ($excludeParams as $param) {
            if (str_starts_with($param, '^')) {
                foreach ($queryParams as $key => $value) {
                    $k = substr($param, 1);
                    if (str_starts_with($key, $k)) {
                        unset($queryParams[$key]);
                    }
                }
                continue;
            }
            unset($queryParams[$param]);
        }

        // Merge with include parameters
        $queryParams = array_merge($queryParams, $includeParams);

        return $baseUrl . (count($queryParams) ? '?' . http_build_query($queryParams) : '');
    }

}

if (!function_exists('getYearOptions')) {
    /**
     * Generate an associative array of years for select dropdown options.
     *
     * The function creates a list of years counting backward from the current year.
     * Each key and value in the returned array represent the year number.
     *
     * Example output (when current year is 2025 and $range = 5):
     * [
     *     2025 => '2025',
     *     2024 => '2024',
     *     2023 => '2023',
     *     2022 => '2022',
     *     2021 => '2021',
     * ]
     *
     * @param int $range Number of years to include (counting backward from the current year).
     *                   Default is 20.
     *
     * @return array<int, string> An associative array where keys and values are year numbers.
     */
    function getYearOptions($range = 20)
    {
        $end = date('Y');
        $start = $end - $range + 1;
        $years = [];

        for ($y = $end; $y >= $start; $y--) {
            $years[$y] = (string) $y;
        }

        return $years;
    }
}
