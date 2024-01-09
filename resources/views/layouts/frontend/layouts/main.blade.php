@include('layouts.frontend.sections.headerLink')

<body class=" cms-index-index cms-home layout-stretched home_style1">

    <div id="pt_theme_wrapper" class="wrapper">
        <div class="page">
            
            @include('layouts.frontend.sections.header')             
          
            @yield('content') 
            @stack('scripts')
             
        </div>

        @include('layouts.frontend.sections.footer')           
         
        
    </div>
	@include('layouts.frontend.sections.footerScript')
</body>

</html>