<!-- BEGIN: Vendor JS-->
<script src="{{ asset('assets/vendors/js/vendors.min.js') }}"></script>
<script src="{{ asset('assets/vendors/js/forms/select/select2.full.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js"></script>

@include('includes.lazyload')
<!-- BEGIN Vendor JS-->

<!-- BEGIN: Page Vendor JS-->
<script src="{{ asset('assets/vendors/js/extensions/toastr.min.js') }}"></script>

<!-- END: Page Vendor JS-->

<!-- BEGIN: Theme JS-->
<script src="{{ asset('assets/js/core/app-menu.js') }}"></script>
<script src="{{ asset('assets/js/core/app.js') }}"></script>
<!-- END: Theme JS-->
<script src="{{ asset('assets/jquery.min.js') }}"></script>
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>

<script type="text/javascript">
    $(document).ready(function () {
        // $('#description').ckeditor();
        CKEDITOR.replace( 'description' );
    });
</script>
<!-- BEGIN: Page JS-->
<!-- END: Page JS-->
<script src="{{ asset('assets/js/scripts/perfect-scroll.js') }}"></script>
<script>
    $('.main-menu-content').perfectScrollbar();
    $('.first-sub').perfectScrollbar();
</script>

<script>
    $(window).on('load', function() {
        if (feather) {
            feather.replace({
                width: 14,
                height: 14
            });
        }

    })
</script>

<script>
    function bootstrapSelect(refresh = "") {
        $(".selectpicker").each(function(el) {
            var $this = $(this);
            if (!$this.parent().hasClass('bootstrap-select')) {
                var selected = $this.data('selected');
                if (typeof selected !== 'undefined') {
                    $this.val(selected);
                }
                $this.selectpicker({
                    size: 5,
                    noneSelectedText: '{{ trans('lang.nothing_selected') }}',
                    virtualScroll: false
                });
            }
            if (refresh === "refresh") {
                $this.selectpicker("refresh");
            }
            if (refresh === "destroy") {
                $this.selectpicker("destroy");
            }
        });
    }
</script>
@yield('vendor-script')
<!-- END: Page Vendor JS-->

<!-- BEGIN: Theme JS-->
{{-- <script src="{{asset('assets/js/core/app-menu.js')}}"></script> --}}
{{-- <script src="{{asset('assets/js/core/app.js')}}"></script> --}}
<!-- END: Theme JS-->
{{-- <script src="{{asset('assets/jquery.min.js')}}"></script> --}}
<!-- BEGIN: Page JS-->
{{-- <script src="{{asset('assets/js/scripts/pages/dashboard-ecommerce.js')}}"></script> --}}
<!-- END: Page JS-->
{{-- @include('includes.lazyload') --}}

{{-- <script> --}}
{{--    function bootstrapSelect(refresh = "") { --}}
{{--         $(".selectpicker").each(function (el) { --}}
{{--             var $this = $(this); --}}
{{--             if(!$this.parent().hasClass('bootstrap-select')){ --}}
{{--                 var selected = $this.data('selected'); --}}
{{--                 if( typeof selected !== 'undefined' ){ --}}
{{--                     $this.val(selected); --}}
{{--                 } --}}
{{--                 $this.selectpicker({ --}}
{{--                     size: 5, --}}
{{--                     noneSelectedText: '{{trans('lang.nothing_selected')}}', --}}
{{--                     virtualScroll: false --}}
{{--                 }); --}}
{{--             } --}}
{{--             if (refresh === "refresh") { --}}
{{--                 $this.selectpicker("refresh"); --}}
{{--             } --}}
{{--             if (refresh === "destroy") { --}}
{{--                 $this.selectpicker("destroy"); --}}
{{--             } --}}
{{--         }); --}}
{{--     } --}}
{{-- </script> --}}

{{-- @yield('vendor-script') --}}
<!-- END: Page Vendor JS-->

<!-- BEGIN: Theme JS-->
{{-- <script src="{{asset('assets/js/core/app-menu.js')}}"></script> --}}
{{-- <script src="{{asset('assets/js/core/app.js')}}"></script> --}}
<!-- END: Theme JS-->
{{-- <script src="{{asset('assets/jquery.min.js')}}"></script> --}}
<!-- BEGIN: Page JS-->
{{-- <script src="{{asset('assets/js/scripts/pages/dashboard-ecommerce.js')}}"></script> --}}
<!-- END: Page JS-->
{{-- @include('includes.lazyload') --}}

{{-- <script> --}}

{{--     $(window).on('load', function() { --}}
{{--         if (feather) { --}}
{{--             feather.replace({ --}}
{{--                 width: 14, --}}
{{--                 height: 14 --}}
{{--             }); --}}
{{--         } --}}
{{--     }); --}}

{{--    // $(document).on('submit', 'form', function(e){ --}}
{{--    //      console.log('submit'); --}}
{{--    //      e.preventDefault(); --}}


{{--    //      url = $(this).attr('action'); --}}
{{--    //                     $.ajax({ --}}

{{--    //                         url: url, --}}

{{--    //                         data: $(this).serialize(), --}}

{{--    //                         type:"POST", --}}

{{--    //                         dataType:"JSON", --}}

{{--    //                         success:function(data) --}}
{{--    //                         { --}}
{{--    //                           if(data.response == "error") --}}
{{--    //                           { --}}
{{--    //                               $("#error-modal").removeClass("hidden").addClass("display-flex"); --}}
{{--    //                               $("#error-modal .modal-body ul").html(data.error); --}}

{{--    //                           }else{ --}}

{{--    //                               $("#success-modal").removeClass("hidden").addClass("display-flex"); --}}
{{--    //                               $("#success-modal .modal-body p").text(data.message); --}}

{{--    //                               $('form#inquire_consultation')[0].reset(); --}}

{{--    //                           } --}}


{{--    //                         }, --}}

{{--    //                         error:function(error) --}}
{{--    //                         { --}}


{{--    //                         } --}}

{{--    //                     }); --}}


{{--    // }) --}}
{{-- </script> --}}
