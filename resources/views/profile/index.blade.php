<x-fe-layout :bread-crumb="['data' => $content->uri->breadcrumb ?? [],'title' => $content->name]">
    
    <div class="container">

        @include('profile.partials.profile-menu')

    </div>

</x-fe-layout>
