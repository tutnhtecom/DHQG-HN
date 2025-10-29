<div class="tab-pane fade" id="tiendo" role="tabpanel">
    <div class="section-title">
        {{ __('lang.project_progress') }}
    </div>
    <div class="table-responsive list-table-wrapper">
        <table border="0" id="team-list-table" class="table m-t-0 m-b-0 table-hover no-wrap contact-list" data-page-size="10">
            <thead>
                <tr>
                    <th class="pm_col_title text-center">
                        <span class="sub_table">{{ cleanLang(__('lang.title')) }}</span>
                    </th>

                    <th class="pm_col_from_date text-center">
                        <span class="sub_table">{{ cleanLang(__('lang.from_date')) }}</span>
                    </th>

                    <th class="pm_col_to_date text-center">
                        <span class="sub_table">{{ cleanLang(__('lang.to_date')) }}</span>
                    </th>

                    <th class="pm_col_content text-center">
                        <span class="sub_table">{{ cleanLang(__('lang.content')) }}</span>
                    </th>
                </tr>
            </thead>
            <tbody id="pm-td-container">
                <!--ajax content here-->
                @include('pm::tabs.projects_process_ajax')
                <!--ajax content here-->
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="20">
                        <!--load more button-->
                        @include('misc.load-more-button')
                        <!--load more button-->
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

</div>
<style>
    #pm-list-table {
        border: none !important;
    }
</style>
