<ul class="nav nav-pills" id="pills-tab" role="tablist">


    <li class="nav-item">
        <a class="nav-link active" id="pills-general-tab" data-toggle="pill" href="#pills-general"
           role="tab" aria-controls="pills-general"
           aria-selected="true">{{trans('settings.general')}}
            <div class="media"></div>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" id="pills-style-tab" data-toggle="pill" href="#pills-style"
           role="tab" aria-controls="pills-style"
           aria-selected="true">{{trans('settings.style')}}
            <div class="media"></div>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link " id="pills-mail-tab" data-toggle="pill" href="#pills-mail"
           role="tab" aria-controls="pills-mail"
           aria-selected="true">{{trans('settings.mail')}}
            <div class="media"></div>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" id="pills-Contact-tab" data-toggle="pill" href="#pills-Contact"
           role="tab" aria-controls="pills-Contact"
           aria-selected="false">{{trans('settings.Contact')}}</a>
    </li>

    <li class="nav-item">
        <a class="nav-link" id="pills-Social-tab" data-toggle="pill" href="#pills-Social" role="tab"
           aria-controls="pills-Social"
           aria-selected="false">{{trans('settings.Social')}}</a>
    </li>

    <li class="nav-item">
        <a class="nav-link" id="pills-mailchimp-tab" data-toggle="pill" href="#pills-mailchimp" role="tab"
           aria-controls="pills-mailchimp"
           aria-selected="false">{{trans('settings.mailchimp')}}</a>
    </li>

    <li class="nav-item">
        <a class="nav-link" id="pills-whatsapp-tab" data-toggle="pill" href="#pills-whatsapp" role="tab"
           aria-controls="pills-whatsapp"
           aria-selected="false">{{trans('settings.whatsapp')}}</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" id="pills-messenger-tab" data-toggle="pill" href="#pills-messenger" role="tab"
           aria-controls="pills-messenger"
           aria-selected="false">{{trans('settings.messenger')}}</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" id="pills-popup-tab" data-toggle="pill" href="#pills-popup" role="tab"
           aria-controls="pills-popup"
           aria-selected="false">{{trans('settings.popup')}}</a>
    </li>

    <li class="nav-item">
        <a class="nav-link" id="pills-modules-tab" data-toggle="pill" href="#pills-modules" role="tab"
           aria-controls="pills-modules"
           aria-selected="false">{{trans('settings.modules')}}</a>
    </li>


</ul>

<div class="tab-content" id="pills-tabContent">

    <div class="tab-pane fade active show" id="pills-general" role="tabpanel" aria-labelledby="pills-general-tab">
        <div class="mb-0 mt-5">
            @include('admin.settings.general')
        </div>
    </div>
    <div class="tab-pane fade" id="pills-style" role="tabpanel" aria-labelledby="pills-style-tab">
        <div class="mb-0 mt-5">
            @include('admin.settings.style')
        </div>
    </div>
    <div class="tab-pane fade" id="pills-mail" role="tabpanel" aria-labelledby="pills-mail-tab">
        <div class="mb-0 mt-5">
            @include('admin.settings.mail')
        </div>
    </div>
    <div class="tab-pane fade" id="pills-Contact" role="tabpanel" aria-labelledby="pills-Contact-tab">
        <div class="mb-0 mt-5">
            @include('admin.settings.contact')
        </div>
    </div>
    <div class="tab-pane fade" id="pills-Social" role="tabpanel" aria-labelledby="pills-Social-tab">
        <div class="mb-0 mt-5">
            @include('admin.settings.social')
        </div>
    </div>
    <div class="tab-pane fade" id="pills-mailchimp" role="tabpanel" aria-labelledby="pills-mailchimp-tab">
        <div class="mb-0 mt-5">
            @include('admin.settings.mailchimp')
        </div>
    </div>
    <div class="tab-pane fade" id="pills-whatsapp" role="tabpanel" aria-labelledby="pills-whatsapp-tab">
        <div class="mb-0 mt-5">
            @include('admin.settings.whatsapp')
        </div>
    </div>
    <div class="tab-pane fade" id="pills-messenger" role="tabpanel" aria-labelledby="pills-messenger-tab">
        <div class="mb-0 mt-5">
            @include('admin.settings.messenger')
        </div>
    </div>

    <div class="tab-pane fade" id="pills-popup" role="tabpanel" aria-labelledby="pills-popup-tab">
        <div class="mb-0 mt-5">
            @include('admin.settings.popup')
        </div>
    </div>

    <div class="tab-pane fade" id="pills-modules" role="tabpanel" aria-labelledby="pills-modules-tab">
        <div class="mb-0 mt-5">
            @include('admin.settings.modules')
        </div>
    </div>


</div>


@can('update_settings')
    <input name="type_page_setting" value="general" hidden>
    <!-- Submit Field -->
    <div class="btn-showcase mt-5">
        {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
        <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
    </div>
@endcan


@push('css')
@endpush
@push('vendor-scripts')

    <script src="{{asset('vendor/laravel-filemanager/js/stand-alone-button.js')}}"></script>


    <script>
        var route_prefix = "/admin/laravel-filemanager";
        $('#lfm').filemanager('image', {prefix: route_prefix});
        $('#lfm-icon').filemanager('image', {prefix: route_prefix});
    </script>

@endpush
