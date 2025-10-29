@php
    $total_project_schedules = 0;    
@endphp
@if (isset($data->project_schedules) && count($data->project_schedules) > 0)
    @php
        $total_project_schedules = count($data->project_schedules);    
    @endphp
    @foreach ($data->project_files as $key => $item)        
        <div class="multi-row-form my-2">
            <div class="row ">
                <div class="col-lg-12 col-md-12">
                    <x-form.input
                        type="file"
                        input_classes="documents input_upload_file"
                        name="legal_documents[{{ $item['id'] }}]"
                        placeholder="{{ __('lang.legal_documents') }}"
                        value="{{ $item->file_name ?? '' }}"
                    />
                    <a
                        href = "{{ $item->file_name ?? '' }}"
                        target = "_blank"
                        id = "a_upload_file_url_[{{ $item['id'] }}]"
                    >
                        📄 {{ $item->file_name ?? '' }}
                    </a>
                    <x-form.input
                        type="hidden"
                        input_classes="documents input_upload_url"
                        id="upload_file_url_[{{ $item['id'] }}]"
                        name="upload_file_url_[{{ $item['id'] }}]"
                        value="{{ $item->file_name ?? '' }}"
                        :readonly="true"
                    />
                </div>
            </div>
        </div>
    @endforeach
@endif

<div class="multi-row-form">    
    <div class="row">
        <div class="col-lg-12 col-md-12">            
            <x-form.input
                type="file"
                input_classes="documents input_upload_file"
                name="legal_documents[0]"
                placeholder="{{ __('lang.legal_documents') }}"                
            />
            {{-- <a
                href="/storage/files/967e_Tran_Ngoc_Tu_Fullstack_Developers.pdf"
                target="_blank"
            >
            </a> --}}
            <x-form.input
                type="hidden"
                input_classes="documents input_upload_url"
                id="upload_file_url_[0]"
                name="upload_file_url_[0]"                
                :readonly="true"
            />
        </div>
    </div>
</div>
