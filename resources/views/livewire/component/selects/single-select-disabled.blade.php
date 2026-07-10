<div class="dropdown w-100" >
  <button
    type="button"
    class="form-select form-select-solid text-start position-relative btn-secondary"
    data-toggle="dropdown"
    aria-haspopup="true" aria-expanded="false"
    disabled
  >
    {{($value['label'] ?? $default['label'] ?? trans('dashboard.choose')) }}
  </button>
  <a
    disabled
     class="position-absolute  end-0 z-index-3"
     style="
      width: 25px; height: 25px; line-height: 25px; text-align: center;
      top: 50%; transform: translateY(-50%);
      border-radius: 50%;
      background-color: var(--bs-body-bg);
      margin-inline-end: 2.5em;
      cursor: pointer;
     "
  >
    <i class="fa-solid fa-xmark text-danger"></i>
  </a>
</div>
