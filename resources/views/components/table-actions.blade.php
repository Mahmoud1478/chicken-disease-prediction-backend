<div x-data="tableAction" @click.away="open = false" class="d-flex align-items-end flex-column position-relative">
  <button
    href="javascript:void(0)"
    class="btn btn-light btn-active-light-primary btn-sm d-inline-block"
    style="max-width: fit-content"
    :class="{'show menu-dropdown':open}"
    @click="toggle"
  >
    @lang('dashboard.actions')
    <span class="svg-icon svg-icon-5 m-0">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path
          d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z"
          fill="currentColor"/>
      </svg>
    </span>
  </button>
  <div
    @class([
      'menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4 position-absolute',
    ])
    :class="{'show':open}"
    :style="open && { 'z-index': 200,'margin': '0px',top: '35px'}"
  >
    {{$slot}}
  </div>
</div>
