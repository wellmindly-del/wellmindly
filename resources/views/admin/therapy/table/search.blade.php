{{-- views/admin/therapy/table/search.blade.php --}}
@if(isset($tabletype) && $tabletype == 'normal')
<form class="search-wrapper" action="#" method="GET">
    <svg class="search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
    </svg>
    <input type="text" 
           name="therapy" 
           id="therapy-search" 
           class="search-input"
           placeholder="Search for Therapist">
</form>
@endif