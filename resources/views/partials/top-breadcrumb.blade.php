@php
    $icon = 'fa-tachometer-alt';
    $module = 'Dashboard';
    $page = null;

    if (request()->routeIs('*.beneficiaries.*')) {
        $icon = 'fa-users';
        $module = 'Beneficiaries';
        if (request()->routeIs('*.beneficiaries.create')) $page = 'Add';
        elseif (request()->routeIs('*.beneficiaries.edit')) $page = 'Edit';
        elseif (request()->routeIs('*.beneficiaries.show')) $page = 'Details';
    } elseif (request()->routeIs('*.inventory.*')) {
        $icon = 'fa-boxes';
        $module = 'Inventory';
        if (request()->routeIs('*.inventory.category.create')) $page = 'Add Category';
        elseif (request()->routeIs('*.inventory.category.edit')) $page = 'Edit Category';
        elseif (request()->routeIs('*.inventory.category.show')) $page = 'Items';
        elseif (request()->routeIs('*.inventory.subcategory.create')) $page = 'Add Subcategory';
        elseif (request()->routeIs('*.inventory.subcategory.edit')) $page = 'Edit Subcategory';
        elseif (request()->routeIs('*.inventory.item.create')) $page = 'Add Item';
        elseif (request()->routeIs('*.inventory.item.edit')) $page = 'Edit Item';
        elseif (request()->routeIs('*.inventory.disposal.history')) $page = 'Disposal History';
    } elseif (request()->routeIs('*.relief.*', '*.events.*')) {
        $icon = 'fa-hands-helping';
        $module = 'Relief Events';
        if (request()->routeIs('*.relief.create', '*.events.create')) $page = 'Create';
        elseif (request()->routeIs('*.relief.show')) $page = 'Details';
    } elseif (request()->routeIs('*.calamity.*', '*.calamities.*')) {
        $icon = 'fa-exclamation-triangle';
        $module = 'Calamity Assessment';
        if (request()->routeIs('*.calamity.create', '*.calamities.create')) $page = 'Create';
        elseif (request()->routeIs('*.calamity.show', '*.calamities.show')) $page = 'Details';
        elseif (request()->routeIs('*.calamity.report')) $page = 'Report';
    } elseif (request()->routeIs('*location-requests.*')) {
        $icon = 'fa-map-marker-alt';
        $module = 'Location Management';
        $page = request()->routeIs('*location-requests.create') ? 'New Request' : 'My Requests';
    } elseif (request()->routeIs('*.locations.*', 'staff.staff.locations.*')) {
        $icon = 'fa-map-marker-alt';
        $module = 'Location Request';
        if (request()->routeIs('*.locations.create')) $page = 'Create';
        elseif (request()->routeIs('*.locations.show')) $page = 'Details';
    } elseif (request()->routeIs('admin.staff.*')) {
        $icon = 'fa-user-tie';
        $module = 'Staff';
        if (request()->routeIs('admin.staff.create')) $page = 'Add';
        elseif (request()->routeIs('admin.staff.edit')) $page = 'Edit';
    } elseif (request()->routeIs('*.recommended.*')) {
        $icon = 'fa-star';
        $module = 'Recommended Beneficiaries';
        if (request()->routeIs('*.recommended.show')) $page = 'Details';
    } elseif (request()->routeIs('*.profile*')) {
        $icon = 'fa-user';
        $module = 'Profile';
    }
@endphp
<i class="fas {{ $icon }}"></i>
{{ $module }}@if($page) / {{ $page }}@endif
