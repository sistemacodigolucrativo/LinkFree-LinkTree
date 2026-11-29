<?php use App\Models\Page; ?>
<style>
@supports (-webkit-appearance: none) or (-moz-appearance: none) {
  input[type=checkbox],
input[type=radio] {
    --active: var(--bs-primary);
    --active-inner: var(--lf-on-primary);
    --focus: 2px var(--lf-focus);
    --border: var(--lf-border);
    --border-hover: var(--lf-link);
    --background: var(--lf-input);
    --disabled: var(--lf-disabled-bg);
    --disabled-inner: var(--lf-disabled-bg);
    -webkit-appearance: none;
    -moz-appearance: none;
    height: 21px;
    outline: none;
    display: inline-block;
    vertical-align: top;
    position: relative;
    margin: 0;
    cursor: pointer;
    border: 1px solid var(--bc, var(--border));
    background: var(--b, var(--background));
    transition: background 0.3s, border-color 0.3s, box-shadow 0.2s;
  }
  input[type=checkbox]:after,
input[type=radio]:after {
    content: "";
    display: block;
    left: 0;
    top: 0;
    position: absolute;
    transition: transform var(--d-t, 0.3s) var(--d-t-e, ease), opacity var(--d-o, 0.2s);
  }
  input[type=checkbox]:checked,
input[type=radio]:checked {
    --b: var(--active);
    --bc: var(--active);
    --d-o: .3s;
    --d-t: .6s;
    --d-t-e: cubic-bezier(.2, .85, .32, 1.2);
  }
  input[type=checkbox]:disabled,
input[type=radio]:disabled {
    --b: var(--disabled);
    cursor: not-allowed;
    opacity: 0.9;
  }
  input[type=checkbox]:disabled:checked,
input[type=radio]:disabled:checked {
    --b: var(--disabled-inner);
    --bc: var(--border);
  }
  input[type=checkbox]:disabled + label,
input[type=radio]:disabled + label {
    cursor: not-allowed;
  }
  input[type=checkbox]:hover:not(:checked):not(:disabled),
input[type=radio]:hover:not(:checked):not(:disabled) {
    --bc: var(--border-hover);
  }
  input[type=checkbox]:focus,
input[type=radio]:focus {
    box-shadow: 0 0 0 var(--focus);
  }
  input[type=checkbox]:not(.switch),
input[type=radio]:not(.switch) {
    width: 21px;
  }
  input[type=checkbox]:not(.switch):after,
input[type=radio]:not(.switch):after {
    opacity: var(--o, 0);
  }
  input[type=checkbox]:not(.switch):checked,
input[type=radio]:not(.switch):checked {
    --o: 1;
  }
  input[type=checkbox] + label,
input[type=radio] + label {
    font-size: 14px;
    line-height: 21px;
    display: inline-block;
    vertical-align: top;
    cursor: pointer;
    margin-left: 4px;
  }

  input[type=checkbox]:not(.switch) {
    border-radius: 7px;
  }
  input[type=checkbox]:not(.switch):after {
    width: 5px;
    height: 9px;
    border: 2px solid var(--active-inner);
    border-top: 0;
    border-left: 0;
    left: 7px;
    top: 4px;
    transform: rotate(var(--r, 20deg));
  }
  input[type=checkbox]:not(.switch):checked {
    --r: 43deg;
  }
  input[type=checkbox].switch {
    width: 38px;
    border-radius: 11px;
  }
  input[type=checkbox].switch:after {
    left: 2px;
    top: 2px;
    border-radius: 50%;
    width: 15px;
    height: 15px;
    background: var(--ab, var(--border));
    transform: translateX(var(--x, 0));
  }
  input[type=checkbox].switch:checked {
    --ab: var(--active-inner);
    --x: 17px;
  }
  input[type=checkbox].switch:disabled:not(:checked):after {
    opacity: 0.6;
  }

  input[type=radio] {
    border-radius: 50%;
  }
  input[type=radio]:after {
    width: 19px;
    height: 19px;
    border-radius: 50%;
    background: var(--active-inner);
    opacity: 0;
    transform: scale(var(--s, 0.7));
  }
  input[type=radio]:checked {
    --s: .5;
  }
}
.txt-label{
    color: var(--lf-on-primary);
    padding-left: 5px;
    font-size: 200%;
    position: relative;
}
.toggle-btn{
    padding-left: 20px;
}
.ch2{
    padding-top: 8px;
}
/* Restrito às abas desta página: não recolorir menu lateral nem a aba ativa. */
#exTab2 #myTab.nav-tabs .nav-link:not(.active) {
  color:var(--lf-link,var(--bs-primary));
}
#exTab2 #myTab.nav-tabs .nav-link.active {
  background-color:var(--lf-primary,#3a57e8)!important;
  border-color:var(--lf-primary,#3a57e8)!important;
  color:var(--lf-on-primary,#ffffff)!important;
}
</style>

<style>
.lf-config-help { display:inline-block; vertical-align:middle; margin-inline-start:.45rem; max-width:min(100%,34rem); font-size:.9rem; font-weight:400; }
.lf-config-help summary { display:inline-flex; align-items:center; gap:.25rem; cursor:pointer; color:var(--lf-text,#26473a); font-weight:650; }
.lf-config-help summary:focus-visible { outline:3px solid var(--lf-focus,#267a50); outline-offset:3px; border-radius:4px; }
.lf-config-help p { margin:.55rem 0 0; padding:.8rem 1rem; color:var(--lf-text,#233b2d); background:var(--lf-surface,#f3f8f5); border:1px solid var(--lf-border,#c8dcd0); border-radius:.65rem; line-height:1.5; }
</style>
<?php
function configHelp($key, $label = null) {
    $text = __('admin_help.'.$key);
    if ($text === 'admin_help.'.$key) return '';
    $label = $label ?: __('messages.'.$key.'.title');
    if ($label === 'messages.'.$key.'.title') $label = $key;
    return '<details class="lf-config-help"><summary aria-label="'.e(__('admin_help.more').' — '.$label).'"><span aria-hidden="true">ⓘ</span> '.e(__('admin_help.more')).'</summary><p>'.e($text).'</p></details>';
}
?>

<?php 
function toggle($key){
	echo '
    <form id="'.$key.'-form" action="'.route('editConfig').'" enctype="multipart/form-data" method="post">
	<div class="form-group col-lg-8">
	<input value="toggle" name="type" style="display:none;" type="text" class="form-control form-control-lg" required>
	<input value="'.$key.'" name="entry" style="display:none;" type="text" class="form-control form-control-lg" required>
	<h5 style="margin-top:50px">'; echo __('messages.'.$key.'.title'); echo '</h5>'; echo configHelp($key); echo '
    <p class="text-muted">'; echo __('messages.'.$key.'.description'); echo '</p>
	<div class="input-group">
	<div class="mb-3 form-check form-switch toggle-btn"><input name="toggle" class="switch toggle-btn" type="checkbox" id="'.$key.'"'; if(EnvEditor::getKey($key) == 'false'){echo '/>';}else{echo 'checked>';} echo '<label for="'.$key.'" class="form-check-label">'.__('messages.Enable').'</label></div>
	</div></div>
    <input type="hidden" name="_token" value="'.csrf_token().'">
    <script type="text/javascript">
document.getElementById("'.$key.'-form").addEventListener("change", function() { 
    this.submit(); 
});
</script>
    </form>
	';
}
?>


<?php 
function toggle2($key){
	echo '
    <form id="'.$key.'-form" action="'.route('editConfig').'" enctype="multipart/form-data" method="post">
	<div class="form-group col-lg-8">
	<input value="toggle2" name="type" style="display:none;" type="text" class="form-control form-control-lg" required>
	<input value="'.$key.'" name="entry" style="display:none;" type="text" class="form-control form-control-lg" required>
	<h5 style="margin-top:50px">'; echo __('messages.'.$key.'.title'); echo '</h5>'; echo configHelp($key); echo '
    <p class="text-muted">'; echo __('messages.'.$key.'.description'); echo '</p>
	<div class="input-group">
	<div class="mb-3 form-check form-switch toggle-btn"><input name="toggle" class="switch toggle-btn" type="checkbox" id="'.$key.'"'; if(EnvEditor::getKey($key) == 'auth'){echo '/>';}else{echo 'checked>';} echo '<label for="'.$key.'" class="form-check-label">'.__('messages.Enable').'</label></div>
	</div></div>
    <input type="hidden" name="_token" value="'.csrf_token().'">
    <script type="text/javascript">
document.getElementById("'.$key.'-form").addEventListener("change", function() { 
    this.submit(); 
});
</script>
    </form>
	';
}
?>


<?php 
function text($key){
    $configValue = str_replace('"', "", EnvEditor::getKey($key));
	echo '
    <form id="'.$key.'-form" action="'.route('editConfig').'" enctype="multipart/form-data" method="post">
    <div class="form-group col-lg-8">
    <input value="text" name="type" style="display:none;" type="text" class="form-control form-control-lg" required>
    <input value="'.$key.'" name="entry" style="display:none;" type="text" class="form-control form-control-lg" required>
	<h5 style="margin-top:50px">'; echo __('messages.'.$key.'.title'); echo '</h5>'; echo configHelp($key); echo '
    <p class="text-muted">'; echo __('messages.'.$key.'.description'); echo '</p>
    <div class="input-group">
    <input type="text" class="form-control form-control-lg" style="border-radius:.25rem;max-width:600px" class="form-control" aria-label="'.e(__('messages.'.$key.'.title')).'" name="value" value="'.e($configValue).'" required>';  echo '
    <input type="hidden" name="_token" value="'.csrf_token().'">
	<button  type="submit" class="btn btn-primary">'.__('messages.Apply').'</button>
    </div></div>
    </form>
	';
}
?>


@if($section === 'application')
<a name="Application"><h2 class="ch2">{{__('messages.Application')}}</h2></a>

@if(!config('linkstack.single_user_mode'))
{{toggle('ALLOW_REGISTRATION')}}


{{toggle2('REGISTER_AUTH')}}


{{toggle('MANUAL_USER_VERIFICATION')}}
@endif

{{text('ADMIN_EMAIL')}}

{{-- start home url --}}
<?php $configValue2 = str_replace('"', "", EnvEditor::getKey('HOME_URL')); ?>
<form id="home-url-form" action="{{route('editConfig')}}" enctype="multipart/form-data" method="post">
<div class="form-group col-lg-8">
<input value="homeurl" name="type" style="display:none;" type="text" class="form-control form-control-lg" required>
<input value="HOME_URL" name="entry" style="display:none;" type="text" class="form-control form-control-lg" required>
<h5 style="margin-top:50px">{{__('messages.HOME_URL.title')}}</h5>{!! configHelp('HOME_URL') !!}
<p class="text-muted">{{__('messages.HOME_URL.description')}}</p>
<div class="input-group">

<select aria-label="Página inicial" style="max-width:600px" class="form-control" name="value">
@if($configValue2 != '')<option>{{$configValue2}}</option>@endif
@if($configValue2 != 'default')<option value="default">{{__('messages.default')}}</option>@endif
<?php $users = DB::table('users')->where('littlelink_name', '!=', '')->get();
foreach($users as $user){if($user->littlelink_name != $configValue2){echo '<option>' . $user->littlelink_name . '</option>';}} ?>
</select>

</div></div>
<input type="hidden" name="_token" value="{{csrf_token()}}">
<script type="text/javascript">document.getElementById("home-url-form").addEventListener("change", function() { this.submit(); });</script>
</form>
{{-- end home url --}}


{{toggle('FORCE_HTTPS')}}


{{text('APP_NAME')}}


{{toggle('HIDE_VERIFICATION_CHECKMARK')}}


{{toggle('ENABLE_REPORT_ICON')}}
@endif

@if($section === 'panel')
<a name="Panel-settings"><h2 class="ch2">{{__('messages.Panel settings')}}</h2></a>

{{toggle('NOTIFY_EVENTS')}}


{{toggle('NOTIFY_UPDATES')}}











{{toggle('ENABLE_ADMIN_BAR_USERS')}}
@endif

@if($section === 'appearance')
<h2 class="ch2">Aparência e personalização</h2>
<p class="text-muted">Controles de apresentação, edição visual e fundos.</p>
{{toggle('ENABLE_BUTTON_EDITOR')}}
{{toggle('USE_THEME_PREVIEW_IFRAME')}}
{{toggle('ALLOW_CUSTOM_BACKGROUNDS')}}
@endif

@if($section === 'security')
<a name="Security"><h2 class="ch2">{{__('messages.Security')}}</h2></a>


{{toggle('ALLOW_USER_HTML')}}


{{toggle('ALLOW_CUSTOM_CODE_IN_THEMES')}}


{{toggle('ENABLE_THEME_UPDATER')}}


{{toggle('ALLOW_USER_EXPORT')}}


{{toggle('ALLOW_USER_IMPORT')}}
@endif

@if($section === 'advanced')
<a name="Advanced"><h2 class="ch2">{{__('messages.Advanced')}}</h2></a>

{{-- start MAINTENANCE_MODE --}}
<form id="MAINTENANCE_MODE-form" action="{{route('editConfig')}}" enctype="multipart/form-data" method="post">
<div class="form-group col-lg-8">
<input value="maintenance" name="type" style="display:none;" type="text" class="form-control form-control-lg" required>
<input value="MAINTENANCE_MODE" name="entry" style="display:none;" type="text" class="form-control form-control-lg" required>
<h5 style="margin-top:50px">{{__('messages.MAINTENANCE_MODE.title')}}</h5>{!! configHelp('MAINTENANCE_MODE') !!}
<p class="text-muted">{{__('messages.MAINTENANCE_MODE.description')}}</p>
<div class="input-group">
<div class="mb-3 form-check form-switch toggle-btn"><input name="toggle" class="switch toggle-btn" type="checkbox" id="MAINTENANCE_MODE" <?php if(EnvEditor::getKey('MAINTENANCE_MODE') == 'true' or file_exists(base_path("storage/MAINTENANCE"))){echo 'checked>';}else{echo '/>';} ?><label for="MAINTENANCE_MODE" class="form-check-label">{{__('messages.Enable')}}</label></div>
</div></div>
<input type="hidden" name="_token" value="{{csrf_token()}}">
<script type="text/javascript">
document.getElementById("MAINTENANCE_MODE-form").addEventListener("change", function() { 
    this.submit(); 
});
</script>
</form>
{{-- end MAINTENANCE_MODE --}}

{{toggle('JOIN_BETA')}}

{{toggle('SKIP_UPDATE_BACKUP')}}


{{toggle('CUSTOM_META_TAGS')}}


@if(!config('linkstack.single_user_mode'))
{{toggle('ENABLE_SOCIAL_LOGIN')}}
@endif


{{toggle('FORCE_ROUTE_HTTPS')}}


{{-- start SMTP settings --}}
@endif

@if($section === 'smtp')
<a name="SMTP"><h2 class="ch2">{{__('messages.SMTP')}}</h2></a>
<form id="smtp-form" action="{{route('editConfig')}}" enctype="multipart/form-data" method="post">
<div class="form-group col-lg-8">
<input value="smtp" name="type" style="display:none;" type="text" class="form-control form-control-lg" required>
<input value="smtp" name="entry" style="display:none;" type="text" class="form-control form-control-lg" required>
<h5 style="margin-top:50px">{{__('messages.SMTP.title')}}</h5>
<p class="text-muted">{{__('messages.SMTP.description')}}<br>{{__('messages.SMTP.description.alt')}}</p>
{!! configHelp('SMTP_BUILT_IN', __('messages.SMTP.title')) !!}
<div class="input-group">
<div class="mb-3 form-check form-switch toggle-btn"><input name="toggle" class="switch toggle-btn" type="checkbox" id="toggle-smtp" <?php if(env('MAIL_MAILER') != 'built-in'){echo '/>';}else{echo 'checked>';} ?> <label for="toggle-smtp" class="form-check-label">{{__('messages.Enable')}}</label></div>
</div></div>
<input type="hidden" name="_token" value="{{csrf_token()}}">
<div style="max-width: 600px; padding-left: 20px;">
<div class="mb-3 form-check">
  <input type="checkbox" class="form-check-input" id="lf-local-mail" name="local_php" value="1" @checked(env('MAIL_MAILER') === 'local-php')>
  <label class="form-check-label" for="lf-local-mail">{{ __('local_mail.enable') }}</label>
  {!! configHelp('SMTP_LOCAL', __('local_mail.enable')) !!}
  <p class="text-muted">{{ __('local_mail.description') }}</p>
</div>
<label for="lf-local-domain" class="form-label">{{ __('local_mail.domain') }}</label>
{!! configHelp('SMTP_DOMAIN', __('local_mail.domain')) !!}
<input id="lf-local-domain" class="form-control" name="LOCAL_MAIL_DOMAIN" value="{{ old('LOCAL_MAIL_DOMAIN', env('LOCAL_MAIL_DOMAIN')) }}" autocomplete="off">
@error('LOCAL_MAIL_DOMAIN')<div class="text-danger" role="alert">{{ $message }}</div>@enderror
<label for="lf-local-limit" class="form-label mt-2">{{ __('local_mail.hourly_limit') }}</label>
{!! configHelp('SMTP_LIMIT', __('local_mail.hourly_limit')) !!}
<input id="lf-local-limit" type="number" min="1" max="10000" class="form-control" name="LOCAL_MAIL_HOURLY_LIMIT" value="{{ old('LOCAL_MAIL_HOURLY_LIMIT', env('LOCAL_MAIL_HOURLY_LIMIT', 60)) }}">
@error('LOCAL_MAIL_HOURLY_LIMIT')<div class="text-danger" role="alert">{{ $message }}</div>@enderror
<label for="lf-local-envelope" class="form-label mt-2">{{ __('local_mail.envelope') }}</label>
{!! configHelp('SMTP_ENVELOPE', __('local_mail.envelope')) !!}
<select id="lf-local-envelope" name="LOCAL_MAIL_ENVELOPE_MODE" class="form-control">
  <option value="from" @selected(old('LOCAL_MAIL_ENVELOPE_MODE', env('LOCAL_MAIL_ENVELOPE_MODE', 'from')) === 'from')>{{ __('local_mail.envelope_from') }}</option>
  <option value="provider" @selected(old('LOCAL_MAIL_ENVELOPE_MODE', env('LOCAL_MAIL_ENVELOPE_MODE', 'from')) === 'provider')>{{ __('local_mail.envelope_provider') }}</option>
</select>
@error('LOCAL_MAIL_ENVELOPE_MODE')<div class="text-danger" role="alert">{{ $message }}</div>@enderror
<br><h5>{{__('messages.Custom SMTP server:')}}</h5>
<label style="margin-top:15px">{{__('messages.Host')}}</label>{!! configHelp('SMTP_HOST', __('messages.Host')) !!}
<input type="text" class="form-control form-control-lg" class="form-control form-control-lg" name="MAIL_HOST" value="{{env('MAIL_HOST')}}" />
<label style="margin-top:15px">{{__('messages.Port')}}</label>{!! configHelp('SMTP_PORT', __('messages.Port')) !!}
<input type="text" class="form-control form-control-lg" class="form-control form-control-lg" name="MAIL_PORT" value="{{env('MAIL_PORT')}}" />
<label style="margin-top:15px">{{__('messages.Username')}}</label>{!! configHelp('SMTP_USER', __('messages.Username')) !!}
<input type="text" class="form-control form-control-lg" class="form-control form-control-lg" name="MAIL_USERNAME" value="{{env('MAIL_USERNAME')}}" />
<label style="margin-top:15px">{{__('messages.Password')}}</label>{!! configHelp('SMTP_PASSWORD', __('messages.Password')) !!}
<input type="password" class="form-control" name="MAIL_PASSWORD" value="{{env('MAIL_PASSWORD')}}" />
<label style="margin-top:15px">{{__('messages.Encryption type')}}</label>{!! configHelp('SMTP_ENCRYPTION', __('messages.Encryption type')) !!}
<input type="text" class="form-control form-control-lg" class="form-control form-control-lg" name="MAIL_ENCRYPTION" value="{{env('MAIL_ENCRYPTION')}}" />
<label style="margin-top:15px">{{__('messages.From address')}}</label>{!! configHelp('SMTP_FROM', __('messages.From address')) !!}
<input type="text" class="form-control form-control-lg" name="MAIL_FROM_ADDRESS" value="{{ old('MAIL_FROM_ADDRESS', env('MAIL_FROM_ADDRESS')) }}" />
@error('MAIL_FROM_ADDRESS')<div class="text-danger" role="alert">{{ $message }}</div>@enderror
<button type="submit" class="btn btn-primary mt-4">{{__('messages.Apply changes')}}</button>
</div>
</form>

<div class="form-group col-lg-8">
  <br><br><h5>{{__('messages.Test E-Mail setup:')}}</h5>
  @if (session('success'))
  <div class="alert alert-success">
      {{ session('success') }}
  </div>
@elseif (session('fail'))
  <div class="alert alert-danger">
      {{ session('fail') }}
  </div>
@endif
</div>
<form method="POST" action="{{ route('SendTestMail') }}" class="d-inline">@csrf<input type="text" name="lf_website" tabindex="-1" autocomplete="off" aria-hidden="true" style="display:none"><button type="submit" class="btn btn-gray">{{__('messages.Send Test E-Mail')}}</button></form>
{{-- end SMTP settings --}}


{{-- start footer settings --}}
@endif

@if($section === 'footer')
<a name="Footer"><h2 class="ch2">{{__('messages.Footer links')}}</h2></a>

{{toggle('DISPLAY_FOOTER')}}

{{toggle('DISPLAY_CREDIT')}}

{{toggle('DISPLAY_CREDIT_FOOTER')}}

{{toggle('DISPLAY_FOOTER_HOME')}}
{{text('TITLE_FOOTER_HOME')}}

@php
    $configValue = str_replace('"', "", EnvEditor::getKey('HOME_FOOTER_LINK'));
@endphp
    <form id="HOME_FOOTER_LINK-form" action="{{route('editConfig')}}" enctype="multipart/form-data" method="post">
    <div class="form-group col-lg-8">
    <input value="text" name="type" style="display:none;" type="text" class="form-control form-control-lg" required>
    <input value="HOME_FOOTER_LINK" name="entry" style="display:none;" type="text" class="form-control form-control-lg" required>
	<h5 style="margin-top:50px">@php echo __('messages.HOME_FOOTER_LINK.title'); @endphp</h5>{!! configHelp('HOME_FOOTER_LINK') !!}
    <p class="text-muted">@php echo __('messages.HOME_FOOTER_LINK.description'); @endphp</p>
    <div class="input-group">
    <input type="url" style="border-radius:.25rem;max-width:600px" class="form-control" aria-label="Link do rodapé" name="value" value="{{$configValue}}">
    <input type="hidden" name="_token" value="{{csrf_token()}}">
	<button  type="submit" class="btn btn-primary">{{__('messages.Apply')}}</button>
    </div></div>
    </form>

{{toggle('DISPLAY_FOOTER_TERMS')}}
{{text('TITLE_FOOTER_TERMS')}}

{{toggle('DISPLAY_FOOTER_PRIVACY')}}
{{text('TITLE_FOOTER_PRIVACY')}}

{{toggle('DISPLAY_FOOTER_CONTACT')}}
{{text('TITLE_FOOTER_CONTACT')}}
{{-- end footer settings --}}


{{-- start debug settings --}}
@endif

@if($section === 'debug')
<a name="Debug"><h2 class="ch2">{{__('messages.Debug')}}</h2></a>
<form id="debug-form" action="{{route('editConfig')}}" enctype="multipart/form-data" method="post">
<div class="form-group col-lg-8">
<input value="debug" name="type" style="display:none;" type="text" class="form-control form-control-lg" required>
<input value="debug" name="entry" style="display:none;" type="text" class="form-control form-control-lg" required>
<h5 style="margin-top:50px">{{__('messages.Debug.title')}}</h5>{!! configHelp('DEBUG') !!}
<p class="text-muted">{{__('messages.Debug.description')}}</p>
<div class="input-group">
<div class="mb-3 form-check form-switch toggle-btn"><input name="toggle" class="switch toggle-btn" type="checkbox" id="toggle-debug" <?php if(EnvEditor::getKey('APP_DEBUG') == 'false'){echo '/>';}else{echo 'checked>';} ?> <label for="toggle-debug" class="form-check-label">{{__('messages.Enable')}}</label></div>
</div></div>
<input type="hidden" name="_token" value="{{csrf_token()}}">
<script type="text/javascript">document.getElementById("debug-form").addEventListener("change", function() { this.submit(); });</script>
</form>
{{-- end debug settings --}}

{{-- start language --}}
@endif

@if($section === 'language')
<a name="Language"><h2 class="ch2">{{__('messages.Language')}}</h2></a>
<?php $configValue2 = str_replace('"', "", EnvEditor::getKey('LOCALE')); ?>
<form id="language-form" action="{{route('editConfig')}}" enctype="multipart/form-data" method="post">
    <div class="form-group col-lg-8">
        <input value="homeurl" name="type" style="display:none;" type="text" class="form-control form-control-lg" required>
        <input value="LOCALE" name="entry" style="display:none;" type="text" class="form-control form-control-lg" required>
        <h5 style="margin-top:50px">{{__('messages.LOCALE.title')}}</h5>{!! configHelp('LOCALE') !!}
        <p class="text-muted">{{__('messages.LOCALE.description')}}</p>
        <div class="input-group">
            <select aria-label="Idioma" style="max-width:600px" class="form-control" name="value">
                @if($configValue2 != '')
                    <option>{{$configValue2}}</option>
                @endif
                <?php
                try {
                    $langFolders = array_filter(glob(base_path('resources/lang') . '/*'), 'is_dir');
                } catch (\Exception $e) {
                    $langFolders = [];
                }

                foreach($langFolders as $folder) {
                    $folderName = basename($folder);
                    if ($folderName != $configValue2) {
                        echo '<option>' . $folderName . '</option>';
                    }
                }
                ?>
            </select>
        </div>
    </div>
    <input type="hidden" name="_token" value="{{csrf_token()}}">
    <script type="text/javascript">
        document.getElementById("language-form").addEventListener("change", function() {
            this.submit();
        });
    </script>
</form>
{{-- end language --}}
@endif
