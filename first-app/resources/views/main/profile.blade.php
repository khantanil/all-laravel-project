@php
$fruits = ['Apple', 'Banana', 'Cherry', 'Date', 'Elderberry'];
@endphp

@include('main.header', ['names'=> $fruits])


<h2>Profile  Page</h2>


@include('main.footer')

@includeIf('main.first')

