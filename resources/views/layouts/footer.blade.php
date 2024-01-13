<!-- Footer Start -->
<div class="flex-grow-1"></div>
<div class="app-footer">
    <div class="footer-bottom pt-3 d-flex flex-sm-row align-items-center justify-content-between">
        {{-- <span class="flex-grow-1"></span> --}}
        {{-- <div class="d-flex align-items-center justify-content-between"> --}}
            {{-- <img class="logo" src="{{asset('images/dinfoo logo.png')}}" alt=""> --}}
            <img class="logo" src="{{asset(settings('logo_image'))}}" alt="{{settings('logo_image')}}">
            <div>
                <p class="m-0">&copy; {{date('Y')}} Carrier</p>
                <p class="m-0">All rights reserved</p>
            </div>
        {{-- </div> --}}
    </div>
</div>
<!-- fotter end -->