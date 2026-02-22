{{-- Admin Dashboard Template --}}
{{-- This template now uses widgets from the database --}}
{{-- Admin cards and charts are now manageable through Dashboard Widgets configuration --}}

@if(auth()->user()->isAdmin())
    {{-- Admin cards and charts will be rendered through the widget system below --}}
    {{-- Widgets are configured in Admin Panel > Dashboard Widgets --}}
@endif

