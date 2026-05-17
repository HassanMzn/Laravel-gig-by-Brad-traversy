<x-layout>

@include('partials._hero')
@include('partials._search')

<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mx-4">

@unless(count($listings) == 0)

@foreach($listings as $listing)
  <x-listing-card :listing="$listing" />
@endforeach

@else
<p>No listings found</p>
@endunless

</div>
<div class="mt-6 p-4">
  {{$listings->links()}}
</div>
</x-layout>
