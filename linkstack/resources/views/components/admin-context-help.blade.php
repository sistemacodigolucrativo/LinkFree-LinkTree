@php $helpText = __('admin_help.'.$helpKey); @endphp
@if($helpText !== 'admin_help.'.$helpKey)
@once
<style>
.lf-admin-help { display:inline-block; vertical-align:middle; margin-inline-start:.45rem; max-width:min(100%,34rem); font-size:.9rem; font-weight:400; }
.lf-admin-help summary { display:inline-flex; align-items:center; gap:.25rem; cursor:pointer; color:var(--lf-text,#26473a); font-weight:650; }
.lf-admin-help summary:focus-visible { outline:3px solid var(--lf-focus,#267a50); outline-offset:3px; border-radius:4px; }
.lf-admin-help p { margin:.55rem 0; padding:.8rem 1rem; color:var(--lf-text,#233b2d); background:var(--lf-surface,#f3f8f5); border:1px solid var(--lf-border,#c8dcd0); border-radius:.65rem; line-height:1.5; }
</style>
@endonce
<details class="lf-admin-help"><summary aria-label="{{ __('admin_help.more') }} — {{ $helpLabel }}"><span aria-hidden="true">ⓘ</span> {{ __('admin_help.more') }}</summary><p>{{ $helpText }}</p></details>
@endif
