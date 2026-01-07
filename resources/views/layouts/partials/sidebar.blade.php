<!-- Left side column. contains the logo and sidebar -->
<aside class="side-bar tw-relative tw-h-full tw-bg-white tw-w-64 xl:tw-w-64 lg:tw-flex lg:tw-flex-col tw-shrink-0">

    <!-- sidebar: style can be found in sidebar.less -->

    {{-- <a href="{{route('home')}}" class="logo">
		<span class="logo-lg">{{ Session::get('business.name') }}</span>
	</a> --}}

    @php
        // Ambil business dari session (yang sudah di-refresh di middleware)
        $business = session('business');
        $business_logo = null;
        $business_name = 'Pake Sistem';
        
        // Jika business adalah object, ambil langsung
        if (is_object($business)) {
            $business_logo = $business->logo ?? null;
            $business_name = $business->name ?? 'Pake Sistem';
        } 
        // Jika business adalah array, ambil dari array
        elseif (is_array($business)) {
            $business_logo = $business['logo'] ?? null;
            $business_name = $business['name'] ?? 'Pake Sistem';
        }
        // Jika tidak ada di session, ambil dari database
        else {
            $business_id = session('user.business_id');
            if ($business_id) {
                $business_db = \App\Business::find($business_id);
                if ($business_db) {
                    $business_logo = $business_db->logo;
                    $business_name = $business_db->name ?? 'Pake Sistem';
                }
            }
        }
    @endphp
    <a href="{{route('home')}}"
        class="tw-flex tw-items-center tw-justify-center tw-w-full tw-border-r tw-h-15 tw-shrink-0 tw-border-primary-500/30 tw-cursor-pointer" 
        style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); text-decoration: none; display: flex; align-items: center; justify-content: center;"
        onclick="window.location.href='{{route('home')}}'; return false;">
        @if(!empty($business_logo))
            <img src="{{ asset( 'uploads/business_logos/' . $business_logo ) }}?v={{ time() }}" alt="{{ $business_name }}" style="max-height: 60px; display: block; margin: 0 auto; object-fit: contain;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
            <span style="display: none; color: white; font-weight: 700; font-size: 18px;">{{ $business_name }}</span>
        @else
            <!-- Fallback to business name if no business logo -->
            <span style="color: white; font-weight: 700; font-size: 18px;">{{ $business_name }}</span>
        @endif
    </a>

    <!-- Sidebar Menu -->
    {!! Menu::render('admin-sidebar-menu', 'adminltecustom') !!}

    <!-- /.sidebar-menu -->
    <!-- /.sidebar -->
</aside>
