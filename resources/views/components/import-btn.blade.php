<button
  x-data="{
    $prop : $wire.$entangle('{{$attributes->wire('model')->value()}}', true),
    handelClick() {
      if(this.$prop){
        $wire.call('{{$attributes->wire('click')->value()}}');
      }
      else{
        $refs.file.click();
       }
    },
    reset(){
     $wire.set('{{$attributes->wire('model')->value()}}', null);
      // trigger notification
    }
  }"
  class="btn text-hover-white position-relative overflow-visible"
  :class="{'btn-outline-primary' :!$prop, 'btn-primary':$prop}"
  {{$attributes->except(['wire:model.live','wire:change', 'wire:click'])}}
  @click="handelClick()"
  wire:loading.attr="disabled"
>
  <input type="file" {{$attributes->get('accept',".xlsx, .xls")}} x-ref="file"
         class="d-none" {{$attributes->only(['wire:model.live','wire:change'])}}>
  <i class="bi bi-cloud-upload-fill bottom-50" style="font-size:24px; transition: none" wire:loading.remove></i>
  <i class="fa fa-spin fa-spinner bottom-50" style="font-size:24px; transition: none" wire:loading></i>
  <div
    class=" top-0 position-absolute end-0  import-excel-btn-reset-btn cursor-pointer"
    @click.stop="reset()" x-show="$prop" x-cloak>
    <i class="fas fa-trash text-danger " style="color: var(--bs-danger) !important;"></i>
  </div>

  {{$slot}}
</button>
@pushonce('page-styles')
  <style>
    .import-excel-btn-reset-btn {
      width: 30px;
      height: 30px;
      transform: translate(25%, -25%);
      background: var(--bs-border-color) !important;
      border-radius: 50%;
      border: 2px solid var(--bs-body-bg) !important;
      box-shadow: 0 0 5px rgb(0 0 0 / 10%);
    }
  </style>
@endpushonce
