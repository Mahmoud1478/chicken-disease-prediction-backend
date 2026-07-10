<?php

use App\Traits\Livewire\InteractWithNotifications;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('api-docs::layouts.app')]
class extends Component {
    use InteractWithNotifications;

    /**
     * @return array<int, string>
     */
    #[Computed]
    public function versions(): array
    {
        return glob(resource_path('docs/api').'/v*') ?: [];
    }
};
?>

<div class="d-flex flex-column flex-column-fluid">
    <!--begin::Content-->
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container container-fluid">
            <!--begin::Header-->
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-10">
                <div>
                    <h1 class="fs-2hx fw-bold text-gray-900 mb-2">{{ __('api-docs.api_documentation') }}</h1>
                    <p class="text-gray-600 fs-5 fw-semibold mb-0">{{ __('api-docs.browse_api_description') }}</p>
                </div>
            </div>
            <!--end::Header-->

            @island
            @placeholder
            <div class="row g-6 g-xl-9">
                @for($i = 0; $i < 3; $i++)
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="card h-100">
                        <div class="card-body d-flex flex-center flex-column p-9">
                            <div class="skeleton rounded mb-4" style="width: 80px; height: 80px;"></div>
                            <div class="skeleton rounded mb-2" style="width: 60px; height: 24px;"></div>
                            <div class="skeleton rounded" style="width: 100px; height: 16px;"></div>
                        </div>
                    </div>
                </div>
                @endfor
            </div>
            @endplaceholder

            <div class="row g-6 g-xl-9">
                @forelse($this->versions as $index => $version)
                    @php
                        $versionName = basename($version);
                        $versionNumber = str_replace('v', '', $versionName);
                        $groupCount = count(File::directories($version));
                        $isLatest = $index === 0;
                    @endphp

                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <!--begin::Version Card-->
                        <a href="{{ route('api-docs.version', $versionName) }}" class="card card-flush h-100 border-hover-primary" wire:navigate>
                            <div class="card-body d-flex flex-center flex-column py-9 px-5">
                                <!--begin::Version Badge-->
                                <div class="symbol symbol-80px mb-5">
                                    <span class="symbol-label bg-light-primary">
                                        <span class="fs-2hx fw-bold text-primary">{{ $versionName }}</span>
                                    </span>
                                </div>
                                <!--end::Version Badge-->

                                <!--begin::Title-->
                                <span class="fs-4 text-gray-800 fw-bold mb-2">{{ __('api-docs.version') }} {{ $versionNumber }}</span>
                                <!--end::Title-->

                                <!--begin::Info-->
                                <div class="fw-semibold text-gray-500 mb-4">
                                    {{ trans_choice('api-docs.groups_available', $groupCount, ['count' => $groupCount]) }}
                                </div>
                                <!--end::Info-->

                                @if($isLatest)
                                    <span class="badge badge-success">{{ __('api-docs.latest') }}</span>
                                @endif
                            </div>
                        </a>
                        <!--end::Version Card-->
                    </div>
                @empty
                    <!--begin::Empty State-->
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body p-0">
                                <div class="card-px text-center py-20 my-10">
                                    <h2 class="fs-2x fw-bold mb-10">{{ __('api-docs.no_versions_found') }}</h2>
                                    <p class="text-gray-500 fs-4 fw-semibold mb-10">
                                        {{ __('api-docs.no_versions_message') }}<br>
                                        {{ __('api-docs.create_first_version') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end::Empty State-->
                @endforelse
            </div>
            @endisland
        </div>
    </div>
    <!--end::Content-->
</div>

