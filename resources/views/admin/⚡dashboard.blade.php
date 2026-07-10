<?php

use Livewire\Attributes\Layout;
use Livewire\Component;
use App\Models\Restaurant;
use App\Models\Subscription;
use App\Models\Payment;
use App\Models\RenewRequest;
use App\Enums\Payment\PaymentStatusEnum;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

new #[Layout('layouts.admin-auth')]
class extends Component {

};
?>


<div x-data="dashboardCharts">
    <!--begin::Row-->
    <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
        <!--begin::Col-->
        <div class="col-12 col-sm-6 col-xxl-3 mb-sm-5 mb-xl-10">
            <!--begin::Card widget 20-->
            <div class="card card-flush bgi-no-repeat bgi-size-contain bgi-position-x-end h-md-50 mb-5 mb-xl-10"
                 style="background-color: #F1416C;background-image:url('{{ asset('/bootstrap/media/patterns/vector-1.png') }}')">
                <!--begin::Header-->
                <div class="card-header pt-5">
                    <!--begin::Title-->
                    <div class="card-title d-flex flex-column">
                        <!--begin::Amount-->
                        <span class="fs-2hx fw-bold text-white me-2 lh-1 ls-n2">{{ 0 }}</span>
                        <!--end::Amount-->
                        <!--begin::Subtitle-->
                        <span
                            class="text-white opacity-75 pt-1 fw-semibold fs-6">---</span>
                        <!--end::Subtitle-->
                    </div>
                    <!--end::Title-->
                </div>
                <!--end::Header-->
                <!--begin::Card body-->
                <div class="card-body d-flex align-items-end pt-0">
                    <div class="d-flex align-items-center flex-column mt-3 w-100">
                        <span class="text-white opacity-75 fw-bold fs-6">@lang('dashboard.total_registered')</span>
                    </div>
                </div>
                <!--end::Card body-->
            </div>
            <!--end::Card widget 20-->

            <!--begin::Card widget 7-->
            <div class="card card-flush h-md-50 mb-5 mb-xl-10">
                <!--begin::Header-->
                <div class="card-header pt-5">
                    <!--begin::Title-->
                    <div class="card-title d-flex flex-column">
                        <!--begin::Amount-->
                        <span class="fs-2hx fw-bold text-gray-900 me-2 lh-1 ls-n2">{{ 0 }}</span>
                        <!--end::Amount-->
                        <!--begin::Subtitle-->
                        <span class="text-gray-500 pt-1 fw-semibold fs-6">--</span>
                        <!--end::Subtitle-->
                    </div>
                    <!--end::Title-->
                </div>
                <!--end::Header-->
            </div>
            <!--end::Card widget 7-->
        </div>
        <!--end::Col-->

        <!--begin::Col-->
        <div class="col-12 col-sm-6 col-xxl-3 mb-sm-5 mb-xl-10">
            <!--begin::Card widget 17-->
            <div class="card card-flush h-md-50 mb-5 mb-xl-10">
                <!--begin::Header-->
                <div class="card-header pt-5">
                    <!--begin::Title-->
                    <div class="card-title d-flex flex-column">
                        <!--begin::Amount-->
                        <span
                            class="fs-2hx fw-bold text-gray-900 me-2 lh-1 ls-n2">{{ 0 }}</span>
                        <!--end::Amount-->
                        <!--begin::Subtitle-->
                        <span class="text-gray-500 pt-1 fw-semibold fs-6">---</span>
                        <!--end::Subtitle-->
                    </div>
                    <!--end::Title-->
                </div>
                <!--end::Header-->
            </div>
            <!--end::Card widget 17-->

            <!--begin::List widget 26-->
            <div class="card card-flush h-md-50 mb-5 mb-xl-10">
                <!--begin::Header-->
                <div class="card-header pt-5">
                    <!--begin::Title-->
                    <div class="card-title d-flex flex-column">
                        <!--begin::Amount-->
                        <span
                            class="fs-2hx fw-bold text-gray-900 me-2 lh-1 ls-n2">{{ number_format(0, 2) }}</span>
                        <!--end::Amount-->
                        <!--begin::Subtitle-->
                        <span class="text-gray-500 pt-1 fw-semibold fs-6">---</span>
                        <!--end::Subtitle-->
                    </div>
                    <!--end::Title-->
                </div>
                <!--end::Header-->
            </div>
            <!--end::LIst widget 26-->
        </div>
        <!--end::Col-->

        <!--begin::Col-->
        <div class="col-12 col-xxl-6">
            <!--begin::Revenue Chart-->
            <div class="card card-flush h-md-100 mb-5 mb-xl-10">
                <div class="card-header pt-5">
                    <div class="card-title d-flex flex-column">
                        <span
                            class="fs-2hx fw-bold text-gray-900 me-2 lh-1 ls-n2">@lang('dashboard.revenue_analytics')</span>
                        <span
                            class="text-gray-500 pt-1 fw-semibold fs-6">@lang('dashboard.revenue_last_12_months')</span>
                    </div>
                </div>
                <div class="card-body d-flex align-items-end px-0 pt-3 pb-5">
                    <div x-ref="revenue" id="revenue_chart" class="h-250px h-md-325px w-100 min-h-auto ps-4 pe-6"></div>
                </div>
            </div>
            <!--end::Revenue Chart-->
        </div>
        <!--end::Col-->
    </div>
    <!--end::Row-->

    <!--begin::Row-->
    <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
        <div class="col-12 col-xl-6 mb-5 mb-xl-10">
            <!--begin::Subscriptions Chart-->
            <div class="card card-flush h-xl-100">
                <div class="card-header pt-7">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-gray-800">@lang('dashboard.subscription_status')</span>
                    </h3>
                </div>
                <div class="card-body pt-5">
                    <div x-ref="subscription" id="subscription_chart" class="h-300px h-md-350px w-100"></div>
                </div>
            </div>
            <!--end::Subscriptions Chart-->
        </div>
    </div>
    <!--end::Row-->
</div>

@push('page-js')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('dashboardCharts', () => ({
                revenue: null,
                subscription: null,

                init() {
                    // Wait for chart containers to exist in the DOM before rendering.
                    this.$nextTick(() => this.renderCharts());
                },

                renderCharts() {
                    if (typeof ApexCharts === 'undefined') {
                        return;
                    }

                    if (this.$refs.revenue) {
                        this.revenue?.destroy();
                        this.revenue = new ApexCharts(this.$refs.revenue, {
                            series: [{
                                name: @json(__('dashboard.revenue')),
                                data: @json([])
                            }],
                            chart: {
                                type: 'area',
                                height: '100%',
                                width: '100%',
                                toolbar: {show: false},
                                parentHeightOffset: 0
                            },
                            dataLabels: {enabled: false},
                            stroke: {curve: 'smooth', width: 2},
                            xaxis: {
                                categories: @json([]),
                                axisBorder: {show: false},
                                axisTicks: {show: false}
                            },
                            yaxis: {
                                labels: {style: {colors: '#A1A5B7', fontSize: '12px'}}
                            },
                            fill: {
                                type: 'gradient',
                                gradient: {
                                    shadeIntensity: 1,
                                    opacityFrom: 0.7,
                                    opacityTo: 0.9,
                                    stops: [0, 90, 100]
                                }
                            },
                            colors: ['#009EF7'],
                            tooltip: {y: {formatter: (val) => val + ' '}}
                        });
                        this.revenue.render();
                    }

                    if (this.$refs.subscription) {
                        this.subscription?.destroy();
                        this.subscription = new ApexCharts(this.$refs.subscription, {
                            series: @json([], JSON_THROW_ON_ERROR),
                            chart: {
                                type: 'pie',
                                width: '100%',
                                height: '100%'
                            },
                            labels: @json([], JSON_THROW_ON_ERROR),
                            legend: {position: 'bottom'},
                            responsive: [{
                                breakpoint: 576,
                                options: {legend: {position: 'bottom'}}
                            }],
                            colors: ['#7239ea', '#f1416c', '#50cd89', '#ffc700']
                        });
                        this.subscription.render();
                    }
                },

                destroy() {
                    this.revenue?.destroy();
                    this.subscription?.destroy();
                },
            }));
        });
    </script>
@endpush
