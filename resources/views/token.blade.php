<div>
    <!-- It is never too late to be what you might have been. - George Eliot -->
</div>
<div>
    <!-- Kasalanan bang mahulog sayo? - Jared Lim -->
</div>

<form method="POST" action="/token">
    @csrf

    <input type="hidden" name="_token" value="{{ csrf_token() }}" />
    Search term: <input type="text" name="term" value="" />
    <button type="submit">Go</button>
</form>