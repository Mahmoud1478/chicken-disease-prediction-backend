<div x-data="{ open: false }" :class="{show: open}" class="position-relative ">
  <button @click="open = !open" class="btn btn-light-primary me-3" type="button"  aria-haspopup="true" :aria-expanded="open" :class="{show: open}">
    @lang('dashboard.export')
    <i class="ki-duotone ki-exit-up fs-2">
      <span class="path1"></span>
      <span class="path2"></span>
      <span class="path3"></span>
      <span class="path4"></span>
      <span class="path5"></span>
    </i>

  </button>
  <ul x-show="open" @click.away="open = false" class="dropdown-menu min-w-100" :class="{show: open}">
    {{$slot}}
  </ul>
</div>
