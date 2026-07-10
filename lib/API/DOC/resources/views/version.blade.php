<?php

use App\Traits\Livewire\InteractWithNotifications;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('api-docs::layouts.app')]
class extends Component {
    use InteractWithNotifications;

    public string $version;

    public function mount(string $version): void
    {
        $this->version = $version;

        abort_unless(\Illuminate\Support\Facades\File::isDirectory(resource_path('docs/api/' . $version)), 404);
    }

    /**
     * @return array<int, string>
     */
    #[Computed]
    public function groups(): array
    {
        return \Illuminate\Support\Facades\File::directories(resource_path('docs/api/' . $this->version));
    }

    #[Computed]
    public function versionNumber(): string
    {
        return str_replace('v', '', $this->version);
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
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 mb-2">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('api-docs.home') }}" class="text-muted text-hover-primary" wire:navigate>
                                <i class="ki-duotone ki-home fs-6 text-muted me-1"></i>
                                {{ __('api-docs.api_docs') }}
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-500 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-gray-900">{{ $this->version }}</li>
                    </ul>
                    <!--end::Breadcrumb-->

                    <h1 class="fs-2hx fw-bold text-gray-900 mb-2">{{ __('api-docs.version') }} {{ $this->versionNumber }}</h1>
                    <p class="text-gray-600 fs-5 fw-semibold mb-0">{{ __('api-docs.select_group') }}</p>
                </div>

                <div class="mt-4 mt-md-0">
                    <a href="{{ route('api-docs.home') }}" class="btn btn-light-primary btn-sm" wire:navigate>
                        <i class="ki-duotone ki-arrow-left fs-4 me-1">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        {{ __('api-docs.back_to_versions') }}
                    </a>
                </div>
            </div>
            <!--end::Header-->

            @island
            @placeholder
            <div class="row g-6 g-xl-9">
                @for($i = 0; $i < 6; $i++)
                <div class="col-sm-6 col-md-4 col-xl-3">
                    <div class="card h-100">
                        <div class="card-body d-flex flex-center flex-column p-8">
                            <div class="skeleton rounded-circle mb-4" style="width: 50px; height: 50px;"></div>
                            <div class="skeleton rounded mb-2" style="width: 80px; height: 20px;"></div>
                            <div class="skeleton rounded" style="width: 60px; height: 14px;"></div>
                        </div>
                    </div>
                </div>
                @endfor
            </div>
            @endplaceholder

            @php
                $colors = ['primary', 'success', 'info', 'warning', 'danger'];
                $icons = [
                    'auth' => 'ki-shield-tick',
                    'authentication' => 'ki-shield-tick',
                    'user' => 'ki-profile-circle',
                    'users' => 'ki-people',
                    'product' => 'ki-package',
                    'products' => 'ki-package',
                    'order' => 'ki-basket',
                    'orders' => 'ki-basket',
                    'payment' => 'ki-wallet',
                    'payments' => 'ki-wallet',
                    'setting' => 'ki-setting-2',
                    'settings' => 'ki-setting-2',
                    'notification' => 'ki-notification',
                    'notifications' => 'ki-notification',
                    'report' => 'ki-chart-simple',
                    'reports' => 'ki-chart-simple',
                    'file' => 'ki-folder',
                    'files' => 'ki-folder',
                    'upload' => 'ki-cloud-add',
                    'uploads' => 'ki-cloud-add',
                    'message' => 'ki-message-text-2',
                    'messages' => 'ki-message-text-2',
                    'chat' => 'ki-messages',
                    'category' => 'ki-category',
                    'categories' => 'ki-category',
                    'tag' => 'ki-tag',
                    'tags' => 'ki-tag',
                    'comment' => 'ki-message-edit',
                    'comments' => 'ki-message-edit',
                    'post' => 'ki-document',
                    'posts' => 'ki-document',
                    'article' => 'ki-book',
                    'articles' => 'ki-book',
                    'default' => 'ki-code',
                ];
            @endphp

            <div class="row g-6 g-xl-9">
                @forelse($this->groups as $group)
                    @php
                        $groupName = basename($group);
                        $groupTitle = ucwords(str_replace(['-', '_'], ' ', $groupName));
                        $endpointCount = count(File::files($group));
                        $colorIndex = crc32($groupName) % count($colors);
                        $color = $colors[$colorIndex];
                        $icon = $icons[strtolower($groupName)] ?? $icons['default'];
                    @endphp

                    <div class="col-sm-6 col-md-4 col-xl-3">
                        <!--begin::Group Card-->
                        <a href="{{ route('api-docs.group', [$version, $groupName]) }}" class="card card-flush h-100 border-hover-{{ $color }}" wire:navigate>
                            <div class="card-body d-flex flex-column align-items-center text-center p-8">
                                <!--begin::Icon-->
                                <div class="symbol symbol-65px mb-5">
                                    <span class="symbol-label bg-light-{{ $color }}">
                                        <i class="ki-duotone {{ $icon }} fs-2x text-{{ $color }}">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                        </i>
                                    </span>
                                </div>
                                <!--end::Icon-->

                                <!--begin::Title-->
                                <span class="fs-4 fw-bold text-gray-800 text-hover-{{ $color }} mb-2">
                                    {{ $groupTitle }}
                                </span>
                                <!--end::Title-->

                                <!--begin::Count-->
                                <span class="fs-6 fw-semibold text-gray-500">
                                    {{ trans_choice('api-docs.endpoints_available', $endpointCount, ['count' => $endpointCount]) }}
                                </span>
                                <!--end::Count-->
                            </div>
                        </a>
                        <!--end::Group Card-->
                    </div>
                @empty
                    <!--begin::Empty State-->
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body p-0">
                                <div class="card-px text-center py-20 my-10">
                                    <h2 class="fs-2x fw-bold mb-10">{{ __('api-docs.no_groups_found') }}</h2>
                                    <p class="text-gray-500 fs-4 fw-semibold mb-10">
                                        {{ __('api-docs.no_groups_message') }}<br>
                                        {{ __('api-docs.add_groups_hint') }}
                                    </p>
                                    <a href="{{ route('api-docs.home') }}" class="btn btn-primary" wire:navigate>
                                        {{ __('api-docs.back_to_versions') }}
                                    </a>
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
