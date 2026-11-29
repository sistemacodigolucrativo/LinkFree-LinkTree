@extends('layouts.sidebar')

@section('content')

<div class="conatiner-fluid content-inner mt-n5 py-0">
  <div class="row">


      <div class="col-lg-12">
          <div class="card   rounded">
             <div class="card-body">
                <div class="row">
                    <div class="col-sm-12">

                      <section class="text-gray-400">
                        <h2 class="mb-4 card-header"><i class="bi bi-person"> {{__('messages.Edit User')}}</i></h2>
                          <div class="card-body p-0 p-md-3">

                        @foreach($user as $user)
                        <form action="{{ route('editUser', $user->id) }}" enctype="multipart/form-data" method="post">
                          @csrf
                              <div class="form-group col-lg-8">
                              <label for="field-name">{{__('messages.Name')}}</label>
                              @include('components.admin-context-help', ['helpKey' => 'USER_NAME', 'helpLabel' => __('messages.Name')])
                              <input type="text" class="form-control" id="field-name" name="name" value="{{ $user->name }}">
                            </div>
                            <div class="form-group col-lg-8">
                              <label for="field-email">{{__('messages.Email')}}</label>
                              @include('components.admin-context-help', ['helpKey' => 'USER_EMAIL', 'helpLabel' => __('messages.Email')])
                              <input type="email" class="form-control" id="field-email" name="email" value="{{ $user->email }}">
                            </div>
                            <div class="form-group col-lg-8">
                              <label for="field-password">{{__('messages.Password')}}</label>
                              @include('components.admin-context-help', ['helpKey' => 'USER_PASSWORD', 'helpLabel' => __('messages.Password')])
                              <input type="password" class="form-control" name="password" placeholder="Leave empty for no change" id="field-password">
                            </div>

                            <div class="form-group col-lg-8">
                              <label for="field-user-logo">{{__('messages.Logo')}}</label>
                              @include('components.admin-context-help', ['helpKey' => 'USER_MEDIA', 'helpLabel' => __('messages.Logo')])
                              <div class="mb-3">
                                <input type="file" class="form-control form-control-lg" id="field-user-logo" name="image">
                            </div>
                            </div>

                            <div class="form-group col-lg-8">
                              @if(file_exists(base_path(findAvatar($user->id))))
                              <img src="{{ url(findAvatar($user->id)) }}" alt="{{__('messages.Profile Picture')}}" class="bd-placeholder-img img-thumbnail" width="100" height="100" draggable="false">
                              @else
                              <img src="{{ asset('assets/linkstack/images/favicon.svg') }}" alt="{{__('messages.Profile Picture')}}" class="bd-placeholder-img img-thumbnail" width="100" height="100" draggable="false">
                              @endif
                              @if(file_exists(base_path(findAvatar($user->id))))<br><button type="submit" formaction="{{ route('admin.remove-account-media', [$user->id,'avatar']) }}" formnovalidate onclick="return confirm('Excluir imagem deste usuário?')" class="btn btn-link text-danger"><i class="bi bi-trash-fill"></i> {{__('messages.Delete')}}</button>@endif

                          </div><br>

                            <div class="form-group col-lg-8">
                              <label for="field-user-background">{{__('messages.Custom background')}}</label>
                              @include('components.admin-context-help', ['helpKey' => 'USER_MEDIA', 'helpLabel' => __('messages.Custom background')])
                              <div class="mb-3">
                                <input type="file" class="form-control form-control-lg" id="field-user-background" name="background">
                            </div>
                            </div>
                            <div class="form-group col-lg-8">
                                @if(!file_exists(base_path('assets/img/background-img/'.findBackground($user->id))))<p><i>{{__('messages.No image selected')}}</i></p>@endif
                                <img alt="{{__('messages.Custom background')}}" style="width:95%;max-width:400px;border-radius:5px;" src="@if(file_exists(base_path('assets/img/background-img/'.findBackground($user->id)))){{url('assets/img/background-img/'.findBackground($user->id))}}@else{{url('/assets/linkstack/images/themes/no-preview.png')}}@endif">
                                @if(file_exists(base_path('assets/img/background-img/'.findBackground($user->id))))<br><button type="submit" formaction="{{ route('admin.remove-account-media', [$user->id,'background']) }}" formnovalidate onclick="return confirm('Excluir fundo deste usuário?')" class="btn btn-link text-danger"><i class="bi bi-trash-fill"></i> {{__('messages.Delete')}}</button>@endif

                                <br>
                            </div><br>

                            <label for="theme-select">{{__('messages.Select theme')}}</label>
                            @include('components.admin-context-help', ['helpKey' => 'USER_THEME', 'helpLabel' => __('messages.Select theme')])
                              <div class="form-group col-lg-8">
                                  <select id="theme-select" style="margin-bottom: 40px;" class="form-control" name="theme" data-base-url="{{ url('') }}/@<?= Auth::user()->littlelink_name ?>">
                                      <?php
                                          if ($handle = opendir('themes')) {
                                              while (false !== ($entry = readdir($handle))) {
                                                  if ($entry != "." && $entry != "..") {
                                                      if(file_exists(base_path('themes') . '/' . $entry . '/readme.md')){
                                                          $text = file_get_contents(base_path('themes') . '/' . $entry . '/readme.md');
                                                          $pattern = '/Theme Name:.*/';
                                                          preg_match($pattern, $text, $matches, PREG_OFFSET_CAPTURE);
                                                          if(sizeof($matches) > 0) {
                                                              $themeName = substr($matches[0][0],12);
                                                          }
                                                      }
                                                      if($user->theme != $entry and isset($themeName)){
                                                          echo '<option value="'.$entry.'" data-image="'.url('themes/'.$entry.'/screenshot.png').'">'.$themeName.'</option>';
                                                      }
                                                  }
                                              }
                                          }

                                          if($user->theme != "default" and $user->theme != ""){
                                              if(file_exists(base_path('themes') . '/' . $user->theme . '/readme.md')){
                                                  $text = file_get_contents(base_path('themes') . '/' . $user->theme . '/readme.md');
                                                  $pattern = '/Theme Name:.*/';
                                                  preg_match($pattern, $text, $matches, PREG_OFFSET_CAPTURE);
                                                  $themeName = substr($matches[0][0],12);
                                              }
                                              echo '<option value="'.$user->theme.'" data-image="'.url('themes/'.$user->theme.'/screenshot.png').'" selected>'.$themeName.'</option>';
                                          }

                                          echo '<option value="default" data-image="'.url('themes/default/screenshot.png').'"';
                                          if($user->theme == "default" or $user->theme == ""){
                                              echo ' selected';
                                          }
                                          echo '>Default</option>';
                                      ?>
                                  </select>
                              </div>

                            <div class="form-group col-lg-8">
                              <label for="field-littlelink-name">{{__('messages.Page URL')}}</label>
                              @include('components.admin-context-help', ['helpKey' => 'USER_HANDLE', 'helpLabel' => __('messages.Page URL')])
                              <div class="input-group">
                            <div class="input-group-prepend">
                            <div class="input-group-text">{{ url('') }}/@</div>
                            </div>
                            <input type="text" class="form-control" id="field-littlelink-name" name="littlelink_name" value="{{ $user->littlelink_name }}">
                          </div>
                        </div>

                            <div class="form-group col-lg-8">
                              <label for="field-littlelink_description"> {{__('messages.Page description')}}</label>
                              @include('components.admin-context-help', ['helpKey' => 'USER_DESCRIPTION', 'helpLabel' => __('messages.Page description')])
                              <textarea class="form-control" name="littlelink_description" rows="3" id="field-littlelink_description">{{ $user->littlelink_description }}</textarea>
                            </div>
                            <div class="form-group col-lg-8">
                              <label for="field-role">{{__('messages.Role')}}</label>
                              @include('components.admin-context-help', ['helpKey' => 'USER_ROLE', 'helpLabel' => __('messages.Role')])
                              @if((int) $user->id === 1 || (int) $user->id === (int) Auth::id())
                                <input class="form-control" id="field-role" value="{{ $user->role }}" readonly>
                                <input type="hidden" name="role" value="{{ $user->role }}">
                              @else
                                <select class="form-control" name="role" id="field-role">
                                  <option value="user" @selected($user->role === 'user')>user</option>
                                  <option value="vip" @selected($user->role === 'vip')>vip</option>
                                  @if((int) Auth::id() === 1)
                                    <option value="admin" @selected($user->role === 'admin')>admin</option>
                                  @endif
                                </select>
                              @endif
                            </div>
                            @endforeach
                            <button type="submit" class="mt-3 ml-3 btn btn-primary">{{__('messages.Save')}}</button>
                          </form>

                            </div>
                  </section>

                    </div>
                </div>
             </div>
          </div>
       </div>


    </div>
  </div>

@endsection
